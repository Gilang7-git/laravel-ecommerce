<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems = CartItem::with('product')
                             ->where('user_id', auth()->id())
                             ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Your cart is empty');
        }

        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        return view('checkout', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        $cartItems = CartItem::with('product')
                             ->where('user_id', auth()->id())
                             ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Your cart is empty');
        }

        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);
            }

            CartItem::where('user_id', auth()->id())->delete();

            DB::commit();

            return redirect()->route('orders.success', $order)->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process order. Please try again.');
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('orderItems.product');

        return view('order-success', compact('order'));
    }

    public function index()
    {
        $orders = Order::with('orderItems.product')
                       ->where('user_id', auth()->id())
                       ->latest()
                       ->get();

        return view('orders', compact('orders'));
    }
}