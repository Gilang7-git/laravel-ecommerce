@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gray-800">
    <!-- Sidebar -->
    <div class="fixed left-0 top-0 h-full w-20 bg-gray-900 flex flex-col items-center py-6 space-y-6">
        <div class="bg-teal-500 p-3 rounded">
            <i class="fas fa-shopping-bag text-white"></i>
        </div>
        
        <button class="text-gray-400 hover:text-white">
            <i class="fas fa-bars text-xl"></i>
        </button>
        
        <a href="{{ route('dashboard') }}" class="bg-white text-black p-3 rounded">
            <i class="fas fa-home"></i>
        </a>
        
        <a href="{{ route('cart.view') }}" class="text-gray-400 hover:text-white p-3">
            <i class="fas fa-camera"></i>
        </a>

        <div class="flex-1"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white p-3 rounded hover:bg-red-600">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="ml-20 p-8">
        <div class="bg-gray-100 rounded-lg p-8 min-h-screen">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-gray-900 text-sm">Dashboard</h1>
                
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <form method="GET" action="{{ route('dashboard') }}" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Jacket, Shoes, Bag, Hydropack"
                               class="bg-white text-gray-900 px-4 py-2 pr-10 rounded border border-gray-300 w-80 focus:outline-none focus:border-blue-500">
                        <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>

                    <!-- Bag Section -->
                    <div class="flex items-center space-x-4">
                        <h2 class="text-gray-900 font-bold text-lg">Bag</h2>
                        <a href="{{ route('cart.view') }}" 
                           class="bg-black text-white px-4 py-2 rounded flex items-center space-x-2 hover:bg-gray-800">
                            <i class="fas fa-camera"></i>
                            <span>View Bag</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="h-64 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($product->image)
                            @if(str_starts_with($product->image, 'http'))
                                <!-- URL gambar dari internet -->
                                <img src="{{ $product->image }}" 
                                     alt="{{ $product->name }}"
                                     class="h-full w-full object-cover">
                            @elseif(file_exists(public_path('images/'.$product->image)))
                                <!-- File lokal -->
                                <img src="{{ asset('images/'.$product->image) }}" 
                                     alt="{{ $product->name }}"
                                     class="h-full w-full object-cover">
                            @else
                                <!-- Placeholder -->
                                <i class="fas fa-image text-gray-400 text-6xl"></i>
                            @endif
                        @else
                            <i class="fas fa-image text-gray-400 text-6xl"></i>
                        @endif
                    </div>
                    
                    <div class="p-4">
                        <h3 class="text-gray-900 font-bold text-lg mb-1">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ $product->color }}</p>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-900 font-bold text-xl">${{ number_format($product->price, 2) }}</span>
                            <button onclick="addToCart({{ $product->id }})" 
                                    class="bg-black text-white w-10 h-10 rounded flex items-center justify-center hover:bg-gray-800 transition">
                                <i class="fas fa-shopping-bag"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-4 text-center py-12 text-gray-500">
                    No products found
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function addToCart(productId) {
    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection