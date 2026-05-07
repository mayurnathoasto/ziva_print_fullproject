
@extends('layouts.app')

@section('content')

<!-- HERO -->

<section class="bg-gradient-to-r from-gray-100 to-blue-50 py-20">

<div class="max-w-7xl mx-auto text-center px-6">

<h1 class="text-4xl font-bold mb-4">
Premium Printing for
<span class="text-teal-600">Your Business</span>
</h1>

<p class="text-gray-500 mb-8">
High-quality marketing materials delivered to your doorstep
</p>

<button class="bg-teal-600 text-white px-6 py-3 rounded-lg">
Get Started
</button>

</div>

</section>


<!-- CATEGORIES -->

<section class="max-w-7xl mx-auto py-16 px-6">

<h2 class="text-xl font-semibold mb-8">
Explore all categories
</h2>

<div class="grid grid-cols-2 md:grid-cols-6 gap-6">

@for ($i=0; $i<6; $i++)

<div class="bg-white shadow rounded-xl p-6 text-center">

<div class="text-3xl mb-2">📦</div>

<p class="text-sm">Visiting Cards</p>

</div>

@endfor

</div>

</section>


<!-- POPULAR PRODUCTS -->

<section class="max-w-7xl mx-auto py-10 px-6">

<h2 class="text-xl font-semibold mb-8">
Most Popular Products
</h2>

<div class="grid md:grid-cols-4 gap-6">

@for ($i=0; $i<8; $i++)

<div class="bg-white shadow rounded-xl overflow-hidden">

<img
src="https://via.placeholder.com/400"
class="w-full h-40 object-cover"
/>

<div class="p-4">

<h3 class="font-medium">
Matte Business Cards
</h3>

<p class="text-sm text-gray-500 mb-3">
Starting ₹250
</p>

<button class="border rounded-lg px-3 py-2 text-sm">
Customize
</button>

</div>

</div>

@endfor

</div>

</section>


<!-- OFFER BANNERS -->

<section class="max-w-7xl mx-auto py-10 px-6 grid md:grid-cols-2 gap-6">

<div class="bg-purple-100 p-8 rounded-xl">

<h3 class="text-lg font-semibold">
Eco-Friendly Packaging
</h3>

<p class="text-sm text-gray-600 mt-2">
Sustainable solutions for brands.
</p>

</div>

<div class="bg-yellow-100 p-8 rounded-xl">

<h3 class="text-lg font-semibold">
Bulk Order Discount
</h3>

<p class="text-sm text-gray-600 mt-2">
Save on large orders. 
</p>

</div>

</section>

@endsection