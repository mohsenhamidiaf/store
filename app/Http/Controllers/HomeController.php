<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        
        $sliders = Slider::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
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


        return view('home', compact('sliders', 'featuredProducts', 'newProducts', 'categories'));
    }
}
