<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing Settings — ZivaPrint Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0f4f8; }
        .input-field {
            width: 100%; padding: 0.45rem 0.75rem;
            border: 1.5px solid #e5e7eb; border-radius: 8px;
            font-size: 0.875rem; font-weight: 500; color: #111827;
            transition: border-color .15s, box-shadow .15s;
            background: white;
        }
        .input-field:focus {
            outline: none; border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20,184,166,.12);
        }
        .badge-purple { background:#f3e8ff; color:#7c3aed; }
        .badge-orange { background:#fff7ed; color:#c2410c; }
        .badge-blue   { background:#eff6ff; color:#1d4ed8; }
        .badge-teal   { background:#f0fdfa; color:#0f766e; }
        .badge-gray   { background:#f9fafb; color:#374151; }
        .badge-green  { background:#f0fdf4; color:#15803d; }
        .group-card { background:white; border-radius:16px; box-shadow:0 1px 4px rgba(0,0,0,.06); overflow:hidden; margin-bottom:1.5rem; }
        .group-header { display:flex; align-items:center; gap:.75rem; padding:1.1rem 1.5rem; border-bottom:1px solid #f3f4f6; }
        .group-body { padding: 1.25rem 1.5rem; }
        .row { display:grid; grid-template-columns: 1fr 1fr; gap:1rem; padding:.5rem 0; border-bottom:1px solid #f9fafb; }
        .row:last-child { border-bottom:none; }
        .label-cell { display:flex; flex-direction:column; justify-content:center; }
        .label-main { font-size:.83rem; font-weight:600; color:#111827; }
        .label-desc { font-size:.76rem; color:#9ca3af; margin-top:2px; }
        .input-cell { display:flex; align-items:center; gap:.5rem; }
        .unit-tag { font-size:.78rem; font-weight:600; color:#6b7280; min-width:60px; }
        @media(max-width:640px){ .row{grid-template-columns:1fr;} }
    </style>
</head>
<body>

{{-- ── TOP NAV ── --}}
<header style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%); padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:50; box-shadow:0 2px 12px rgba(0,0,0,.3);">
    <div style="display:flex; align-items:center; gap:1rem;">
        <a href="{{ route('home') }}" style="color:#94a3b8; text-decoration:none; font-size:.8rem; display:flex; align-items:center; gap:.35rem;">
            <svg xmlns="http://www.w3.org/2000/svg" style="height:14px;width:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Back to Site
        </a>
        <span style="color:#334155; font-size:.85rem;">|</span>
        <div style="display:flex; align-items:center; gap:.6rem;">
            <div style="height:32px;width:32px;background:linear-gradient(135deg,#14b8a6,#0891b2);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" style="height:17px;width:17px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p style="color:white;font-size:.88rem;font-weight:700;line-height:1.1;">Pricing Settings</p>
                <p style="color:#94a3b8;font-size:.72rem;">ZivaPrint Admin Panel</p>
            </div>
        </div>
    </div>
    <div style="display:flex; align-items:center; gap:.75rem;">
        <span style="background:#1e3a4a;color:#34d399;font-size:.7rem;font-weight:700;padding:.3rem .7rem;border-radius:6px;border:1px solid #065f46;">
            ⚡ Engine Active
        </span>
        <span style="color:#94a3b8;font-size:.8rem;">{{ auth()->user()->name }}</span>
    </div>
</header>

{{-- ── PAGE ── --}}
<div style="max-width:960px; margin:0 auto; padding:2rem 1.25rem;">

    {{-- Page Title --}}
    <div style="margin-bottom:1.75rem;">
        <h1 style="font-size:1.6rem;font-weight:800;color:#111827;margin:0 0 .3rem;">Pricing Engine Configuration</h1>
        <p style="color:#6b7280;font-size:.875rem;margin:0;">These values drive the live pricing formula. Changes take effect immediately on next calculation.</p>
    </div>

    {{-- Success / Error --}}
    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;">
        <svg xmlns="http://www.w3.org/2000/svg" style="height:20px;width:20px;color:#16a34a;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span style="color:#15803d;font-size:.875rem;font-weight:500;">{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;">
        <p style="color:#dc2626;font-size:.875rem;font-weight:600;margin:0 0 .5rem;">Please fix these errors:</p>
        @foreach($errors->all() as $error)
            <p style="color:#b91c1c;font-size:.82rem;margin:.15rem 0;">• {{ $error }}</p>
        @endforeach
    </div>
    @endif

    {{-- Live Calculator Demo --}}
    <div style="background:linear-gradient(135deg,#0f172a,#1e3a5f);border-radius:16px;padding:1.5rem;margin-bottom:2rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
        <div>
            <p style="color:#94a3b8;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .3rem;">Quick Engine Test</p>
            <p style="color:white;font-size:.9rem;font-weight:500;margin:0;">Test the pricing engine with any product after saving settings.</p>
        </div>
        <a href="/api/price-table?product_id=2" target="_blank"
           style="background:#14b8a6;color:white;text-decoration:none;padding:.65rem 1.25rem;border-radius:10px;font-size:.82rem;font-weight:700;white-space:nowrap;display:flex;align-items:center;gap:.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" style="height:15px;width:15px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Test API Live
        </a>
    </div>

    {{-- Settings Form --}}
    <form method="POST" action="{{ route('admin.pricing-settings.update') }}" id="settingsForm">
        @csrf

        @php
            $colorMap = [
                'purple' => ['bg'=>'#7c3aed','light'=>'#f3e8ff','text'=>'#7c3aed'],
                'orange' => ['bg'=>'#ea580c','light'=>'#fff7ed','text'=>'#c2410c'],
                'blue'   => ['bg'=>'#2563eb','light'=>'#eff6ff','text'=>'#1d4ed8'],
                'teal'   => ['bg'=>'#0d9488','light'=>'#f0fdfa','text'=>'#0f766e'],
                'gray'   => ['bg'=>'#6b7280','light'=>'#f9fafb','text'=>'#374151'],
                'green'  => ['bg'=>'#16a34a','light'=>'#f0fdf4','text'=>'#15803d'],
            ];
        @endphp

        @foreach($categoryMeta as $catKey => $meta)
            @if(isset($groups[$catKey]))
                @php $color = $colorMap[$meta['color']]; @endphp
                <div class="group-card">
                    <div class="group-header">
                        <div style="height:36px;width:36px;border-radius:10px;background:{{ $color['bg'] }};display:flex;align-items:center;justify-content:center;font-size:1rem;">
                            {{ $meta['icon'] }}
                        </div>
                        <div>
                            <h2 style="font-size:.95rem;font-weight:700;color:#111827;margin:0;">{{ $meta['label'] }}</h2>
                            <p style="font-size:.75rem;color:#9ca3af;margin:0;">{{ $groups[$catKey]->count() }} settings</p>
                        </div>
                        <div style="margin-left:auto;">
                            <span style="background:{{ $color['light'] }};color:{{ $color['text'] }};font-size:.7rem;font-weight:700;padding:.25rem .65rem;border-radius:6px;text-transform:uppercase;letter-spacing:.04em;">
                                {{ strtoupper($catKey) }}
                            </span>
                        </div>
                    </div>
                    <div class="group-body">
                        @foreach($groups[$catKey] as $setting)
                        <div class="row">
                            <div class="label-cell">
                                <span class="label-main">{{ $setting->label }}</span>
                                @if($setting->description)
                                    <span class="label-desc">{{ $setting->description }}</span>
                                @endif
                            </div>
                            <div class="input-cell">
                                <input
                                    type="number"
                                    class="input-field"
                                    id="setting_{{ $setting->key }}"
                                    name="settings[{{ $setting->key }}]"
                                    value="{{ $setting->value }}"
                                    step="0.01"
                                    min="0"
                                    required
                                >
                                @if($setting->unit)
                                    <span class="unit-tag">{{ $setting->unit }}</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Sticky Save Bar --}}
        <div style="position:sticky;bottom:1.5rem;z-index:40;display:flex;gap:1rem;justify-content:flex-end;background:rgba(240,244,248,.92);backdrop-filter:blur(12px);padding:1rem 1.25rem;border-radius:14px;box-shadow:0 4px 24px rgba(0,0,0,.12);border:1px solid rgba(255,255,255,.8);">
            <a href="{{ route('home') }}"
               style="padding:.7rem 1.5rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;font-weight:600;color:#6b7280;text-decoration:none;display:flex;align-items:center;gap:.5rem;">
                Cancel
            </a>

            {{-- Reset Button --}}
            <form method="POST" action="{{ route('admin.pricing-settings.reset') }}" style="display:inline;" onsubmit="return confirm('Reset ALL settings to Excel defaults? This cannot be undone.');">
                @csrf
                <button type="submit"
                    style="padding:.7rem 1.5rem;border:1.5px solid #fca5a5;border-radius:10px;font-size:.875rem;font-weight:600;color:#dc2626;background:white;cursor:pointer;display:flex;align-items:center;gap:.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="height:15px;width:15px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Reset to Defaults
                </button>
            </form>

            <button type="submit" form="settingsForm" id="saveBtn"
                style="padding:.7rem 2rem;background:linear-gradient(135deg,#14b8a6,#0891b2);color:white;border:none;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:.5rem;box-shadow:0 4px 12px rgba(20,184,166,.35);">
                <svg xmlns="http://www.w3.org/2000/svg" style="height:16px;width:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span id="saveBtnText">Save All Settings</span>
            </button>
        </div>
    </form>

</div>

<script>
document.getElementById('settingsForm').addEventListener('submit', function() {
    const btn = document.getElementById('saveBtn');
    const txt = document.getElementById('saveBtnText');
    btn.disabled = true;
    btn.style.opacity = '.7';
    txt.textContent = 'Saving…';
});

// Highlight changed fields
document.querySelectorAll('.input-field').forEach(input => {
    const original = input.value;
    input.addEventListener('input', function() {
        if (this.value !== original) {
            this.style.borderColor = '#f59e0b';
            this.style.background = '#fffbeb';
        } else {
            this.style.borderColor = '#e5e7eb';
            this.style.background = 'white';
        }
    });
});
</script>

</body>
</html>
