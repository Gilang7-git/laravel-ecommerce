<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('color', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();
        $cartCount = CartItem::where('user_id', auth()->id())->sum('quantity');

        return view('dashboard', compact('products', 'cartCount'));
    }
}