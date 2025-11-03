@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="min-h-screen bg-gray-800">
    <div class="fixed left-0 top-0 h-full w-20 bg-gray-900 flex flex-col items-center py-6 space-y-6">
        <div class="bg-teal-500 p-3 rounded">
            <i class="fas fa-shopping-bag text-white"></i>
        </div>
        
        <button class="text-gray-400 hover:text-white">
            <i class="fas fa-bars text-xl"></i>
        </button>
        
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white p-3">
            <i class="fas fa-home"></i>
        </a>
        
        <a href="{{ route('cart.view') }}" class="bg-white text-black p-3 rounded">
            <i class="fas fa-shopping-cart"></i>
        </a>

        <div class="flex-1"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white p-3 rounded hover:bg-red-600">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>

    <div class="ml-20 p-8">
        <div class="bg-gray-100 rounded-lg p-8 min-h-screen">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-gray-900 text-2xl font-bold">Shopping Cart</h1>
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
                    <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                </a>
            </div>

            @if($cartItems->isEmpty())
                <div class="text-center py-12">
                    <i class="fas fa-shopping-cart text-gray-400 text-6xl mb-4"></i>
                    <p class="text-gray-600 text-xl">Your cart is empty</p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-4">
                        @foreach($cartItems as $item)
                        <div class="bg-white rounded-lg p-6 flex items-center space-x-6">
                            <div class="w-32 h-32 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-4xl"></i>
                            </div>
                            
                            <div class="flex-1">
                                <h3 class="text-gray-900 font-bold text-lg">{{ $item->product->name }}</h3>
                                <p class="text-gray-600">{{ $item->product->color }}</p>
                                <p class="text-gray-900 font-bold text-xl mt-2">
                                    ${{ number_format($item->product->price, 2) }}
                                </p>
                            </div>

                            <div class="flex items-center space-x-4">
                                <form method="POST" action="{{ route('cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                           min="1" class="w-20 px-3 py-2 border border-gray-300 rounded text-center"
                                           onchange="this.form.submit()">
                                </form>

                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="bg-white rounded-lg p-6 h-fit">
                        <h2 class="text-gray-900 font-bold text-xl mb-4">Order Summary</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <div class="border-t pt-3 flex justify-between text-gray-900 font-bold text-xl">
                                <span>Total</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout') }}" 
                           class="block w-full bg-black text-white text-center py-3 rounded font-medium hover:bg-gray-800 transition">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection