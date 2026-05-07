@extends('layouts.app')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10">

<div>

<img src="https://via.placeholder.com/600" class="rounded-xl">

</div>

<div>

<h1 class="text-2xl font-semibold mb-2">
Premium Matte Business Cards
</h1>

<p class="text-lg text-teal-600 mb-4">
₹24.99
</p>


<label class="block mb-2 font-medium">
Select Shape
</label>

<div class="flex gap-3 mb-6">

<button class="border px-4 py-2 rounded-lg">
Standard
</button>

<button class="border px-4 py-2 rounded-lg">
Rounded
</button>

</div>


<label class="block mb-2 font-medium">
Upload Design
</label>

<input type="file" class="border p-3 rounded-lg mb-6">


<button class="bg-teal-600 text-white px-6 py-3 rounded-lg">
Add to Cart
</button>

</div>

</section>

@endsection