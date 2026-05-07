<header class="bg-white shadow-sm">

<div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

<div class="text-2xl font-bold text-teal-600">
ZivaPrint
</div>

<nav class="hidden md:flex gap-8 text-sm">

<a href="/" class="hover:text-teal-600">Home</a>
<a href="/products" class="hover:text-teal-600">Categories</a>
<a href="{{ route('customize.index') }}" class="hover:text-teal-600">Customize Orders</a>
<a href="{{ route('bulk-orders.index') }}" class="hover:text-teal-600">Bulk Orders</a>
<a href="{{ route('corporate.index') }}" class="hover:text-teal-600">Corporate Orders</a>

</nav>

<div class="flex items-center gap-6">

<input
type="text"
placeholder="Search printing products..."
class="border rounded-lg px-3 py-2 text-sm w-64"
/>

<div class="text-xl">
🛒
</div>

</div>

</div>

</header>
