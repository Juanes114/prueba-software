<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ShopController extends Controller
{
    /**
     * Muestra una lista de todos los productos.
     */
    public function index()
    {
        $products = Product::all();
        return view('layouts.shop', compact('products'));
    }
    public function cart()
    {
        $cartItems = []; // Replace with actual logic to fetch cart items
        
        return view('layouts.Shop.cart', compact('cartItems'));
    }
    public function home()
    {
        return view('layouts.shop', compact('products'));
    }

    public function chackout()
    {
        // Lógica para la página de checkout...
        return view('layouts.Shop.chackout');
    }
}