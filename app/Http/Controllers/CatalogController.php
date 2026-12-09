<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->latest()->get();

        $cartCount = Auth::check()
            ? Cart::where('user_id', Auth::id())->sum('quantity')
            : 0;

        return view('catalog.index', compact('products', 'cartCount'));
    }
}