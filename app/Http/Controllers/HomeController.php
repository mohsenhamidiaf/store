<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::featured()
            ->inStock()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $newProducts = Product::active()
            ->inStock()
            ->with('category')
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::root()
            ->active()
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('featuredProducts', 'newProducts', 'categories'));
    }
}
