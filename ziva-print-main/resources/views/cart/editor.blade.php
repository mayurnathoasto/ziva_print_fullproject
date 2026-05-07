@extends('layouts.app')

@section('content')
<!-- Include Fabric.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>

<div class="max-w-7xl mx-auto px-4 py-8 lg:py-12 relative">
    <div class="flex items-center justify-between border-b-2 border-gray-100 pb-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Design Online</h1>
            <p class="text-gray-500 font-medium mt-1">{{ $item->product_name_snapshot }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('cart.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition">Cancel</a>
            <button id="save-design-btn" class="px-5 py-2.5 bg-[#5eb4a1] text-white font-bold rounded-lg hover:bg-[#4a9f8c] transition flex items-center gap-2">
                <span>Save Design & Process</span>
                <div id="save-spinner" class="hidden animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full"></div>
            </button>
        </div>
    </div>

    <!-- Designer Layout -->
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar Tools -->
        <div class="w-full lg:w-64 flex-shrink-0 bg-white border border-gray-100 rounded-xl shadow-sm p-5 space-y-6">
            <div>
                <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Add Elements</h3>
                <div class="grid grid-cols-2 gap-2">
                    <button id="add-text" class="py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">Add Text</button>
                    <button id="add-rect" class="py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">Add Rectangle</button>
                    <button id="add-circle" class="py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">Add Circle</button>
                    <div class="relative py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-100 transition text-center cursor-pointer">
                        <span>Upload Image</span>
                        <input type="file" id="upload-image" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <div id="properties-panel" class="hidden">
                <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Properties</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Color</label>
                        <input type="color" id="element-color" class="w-full h-8 cursor-pointer rounded border border-gray-200">
                    </div>
                    <div id="text-properties" class="hidden space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Edit Text</label>
                            <input type="text" id="text-content" class="w-full px-3 py-1.5 border border-gray-200 rounded text-sm focus:outline-none focus:border-[#5eb4a1]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Font Size</label>
                            <input type="number" id="text-size" class="w-full px-3 py-1.5 border border-gray-200 rounded text-sm focus:outline-none focus:border-[#5eb4a1]" min="10" max="200">
                        </div>
                    </div>
                    <button id="delete-element" class="w-full py-2 bg-red-50 text-red-600 border border-red-100 rounded-lg text-sm font-bold hover:bg-red-100 transition mt-2">Delete Selected</button>
                </div>
            </div>
            <div id="no-selection" class="text-sm text-gray-400 italic text-center py-4">
                Select an element to edit properties
            </div>
        </div>

        <!-- Canvas Area -->
        <div class="flex-1 bg-gray-50 border border-gray-200 rounded-xl shadow-inner flex items-center justify-center p-8 overflow-hidden min-h-[500px]">
            <div class="bg-white shadow-md border border-gray-100">
                <canvas id="design-canvas"></canvas>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Fabric.js Canvas
        const canvas = new fabric.Canvas('design-canvas', {
            width: 600, // You can adjust this or make it dynamic based on product size
            height: 400,
            backgroundColor: '#ffffff'
        });

        // Add some instruction text by default
        const initialText = new fabric.IText('Your Design Here', {
            left: 200,
            top: 150,
            fontFamily: 'Arial',
            fill: '#333333',
            fontSize: 30
        });
        canvas.add(initialText);

        // UI Elements
        const propsPanel = document.getElementById('properties-panel');
        const noSelection = document.getElementById('no-selection');
        const colorInput = document.getElementById('element-color');
        const textProps = document.getElementById('text-properties');
        const textContent = document.getElementById('text-content');
        const textSize = document.getElementById('text-size');

        // Selection Handlers
        canvas.on('selection:created', handleSelection);
        canvas.on('selection:updated', handleSelection);
        canvas.on('selection:cleared', function() {
            propsPanel.classList.add('hidden');
            noSelection.classList.remove('hidden');
        });

        function handleSelection(e) {
            const activeObj = e.selected[0];
            if (!activeObj) return;

            propsPanel.classList.remove('hidden');
            noSelection.classList.add('hidden');

            // Set color
            colorInput.value = activeObj.fill || '#000000';

            if (activeObj.type === 'i-text' || activeObj.type === 'text') {
                textProps.classList.remove('hidden');
                textContent.value = activeObj.text;
                textSize.value = activeObj.fontSize;
            } else {
                textProps.classList.add('hidden');
            }
        }

        // Add Elements
        document.getElementById('add-text').onclick = () => {
            const text = new fabric.IText('New Text', { left: 50, top: 50, fontFamily: 'Arial', fill: '#000000' });
            canvas.add(text);
            canvas.setActiveObject(text);
        };

        document.getElementById('add-rect').onclick = () => {
            const rect = new fabric.Rect({ left: 50, top: 50, width: 100, height: 100, fill: '#cccccc' });
            canvas.add(rect);
            canvas.setActiveObject(rect);
        };

        document.getElementById('add-circle').onclick = () => {
            const circle = new fabric.Circle({ left: 50, top: 50, radius: 50, fill: '#cccccc' });
            canvas.add(circle);
            canvas.setActiveObject(circle);
        };

        document.getElementById('upload-image').onchange = (e) => {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (f) => {
                const data = f.target.result;
                fabric.Image.fromURL(data, (img) => {
                    img.set({ left: 50, top: 50 });
                    img.scaleToWidth(150);
                    canvas.add(img);
                    canvas.setActiveObject(img);
                });
            };
            reader.readAsDataURL(file);
        };

        // Update Properties
        colorInput.oninput = (e) => {
            const obj = canvas.getActiveObject();
            if (obj) {
                obj.set('fill', e.target.value);
                canvas.renderAll();
            }
        };

        textContent.oninput = (e) => {
            const obj = canvas.getActiveObject();
            if (obj && (obj.type === 'i-text' || obj.type === 'text')) {
                obj.set('text', e.target.value);
                canvas.renderAll();
            }
        };

        textSize.oninput = (e) => {
            const obj = canvas.getActiveObject();
            if (obj && (obj.type === 'i-text' || obj.type === 'text')) {
                obj.set('fontSize', parseInt(e.target.value, 10));
                canvas.renderAll();
            }
        };

        document.getElementById('delete-element').onclick = () => {
            const obj = canvas.getActiveObject();
            if (obj) {
                canvas.remove(obj);
                canvas.discardActiveObject();
                propsPanel.classList.add('hidden');
                noSelection.classList.remove('hidden');
            }
        };

        // Save Design & Send to Laravel API
        const saveBtn = document.getElementById('save-design-btn');
        const spinner = document.getElementById('save-spinner');

        saveBtn.onclick = async () => {
            // Discard active object so selection border isn't rendered
            canvas.discardActiveObject();
            canvas.renderAll();

            // Prepare JSON. Wait! We need it in the format the Node.js API expects.
            // Our Laravel Controller passes this directly to 'fabricDocument'
            const canvasJson = canvas.toJSON();

            // The Render Engine prefers to see 'width' and 'height' at the root if it's a fabric document
            // Fabric's toJSON doesn't usually include them unless we explicitly add them or just wrap them.
            const payload = {
                version: canvasJson.version,
                objects: canvasJson.objects,
                background: canvasJson.background,
                width: canvas.getWidth(),
                height: canvas.getHeight()
            };

            const jsonString = JSON.stringify(payload);

            saveBtn.disabled = true;
            spinner.classList.remove('hidden');

            try {
                const response = await fetch("{{ route('cart.online.design', $item->id) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        design_json_data: jsonString
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    alert('Design processed and saved successfully! The print file has been uploaded to Cloudinary.');
                    window.location.href = "{{ route('cart.index') }}";
                } else {
                    alert('Error: ' + (data.message || 'Failed to process design.'));
                    saveBtn.disabled = false;
                    spinner.classList.add('hidden');
                }
            } catch (err) {
                console.error(err);
                alert('A network error occurred. Please check console for details.');
                saveBtn.disabled = false;
                spinner.classList.add('hidden');
            }
        };
    });
</script>
@endsection
