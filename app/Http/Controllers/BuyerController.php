<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(12);
        return view('buyer.products', compact('products'));
    }

    public function show(Product $product)
    {
        return view('buyer.show', compact('product'));
    }
}