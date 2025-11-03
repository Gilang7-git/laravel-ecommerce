@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="min-h-screen bg-gray-800 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-lg p-8">
            <h1 class="text-gray-900 text-2xl font-bold mb-8">Checkout</h1>

            <div class="mb-8">
                <h2 class="text-gray-900 font-bold text-lg mb-4">Order Summary</h2>
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                    <div class="flex justify-between items-center py-3 border-b">
                        <div>
                            <p class="text-gray-900 font-medium">{{ $item->product->name }}</p>
                            <p class="text-gray-600 text-sm">{{ $item->product->color }} x {{ $item->quantity }}</p>
                        </div>
                        <span class="text-gray-900 font-bold">
                            ${{ number_format($item->product->price * $item->quantity, 2) }}
                        </span>
                    </div>
                    @endforeach
                    
                    <div class="flex justify-between items-center py-3 text-xl font-bold text-gray-900">
                        <span>Total</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('checkout.process') }}">
                @csrf
                <button type="submit" 
                        class="w-full bg-black text-white py-4 rounded font-medium text-lg hover:bg-gray-800 transition">
                    Place Order
                </button>
            </form>

            <a href="{{ route('cart.view') }}" 
               class="block text-center mt-4 text-blue-600 hover:underline">
                Back to Cart
            </a>
        </div>
    </div>
</div>
@endsection
