@extends('layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="min-h-screen bg-gray-800 flex items-center justify-center">
    <div class="bg-white rounded-lg p-12 max-w-2xl text-center">
        <div class="text-green-500 text-6xl mb-6">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="text-gray-900 text-3xl font-bold mb-4">Order Successful!</h1>
        <p class="text-gray-600 mb-2">Order #{{ $order->id }}</p>
        <p class="text-gray-600 mb-8">Thank you for your purchase!</p>

        <div class="text-left mb-8">
            <h2 class="text-gray-900 font-bold text-xl mb-4">Order Details</h2>
            <div class="space-y-3">
                @foreach($order->orderItems as $item)
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-700">
                        {{ $item->product->name }} ({{ $item->product->color }}) x {{ $item->quantity }}
                    </span>
                    <span class="text-gray-900 font-medium">
                        ${{ number_format($item->price * $item->quantity, 2) }}
                    </span>
                </div>
                @endforeach
                
                <div class="flex justify-between py-3 text-lg font-bold">
                    <span>Total</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <a href="{{ route('dashboard') }}" 
               class="block w-full bg-black text-white py-3 rounded font-medium hover:bg-gray-800 transition">
                Continue Shopping
            </a>
            <a href="{{ route('orders.index') }}" 
               class="block w-full bg-white border-2 border-black text-black py-3 rounded font-medium hover:bg-gray-50 transition">
                View All Orders
            </a>
        </div>
    </div>
</div>
@endsection