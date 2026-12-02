<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        // اسلایدرهای فعال
        $sliders = Slider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // محصولات ویژه و موجود
        $featuredProducts = Product::featured()
            ->inStock()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        // جدیدترین محصولات فعال و موجود
        $newProducts = Product::active()
            ->inStock()
            ->with('category')
            ->latest()
            ->take(4)
            ->get();

        // دسته‌بندی‌های اصلی و فعال به همراه زیر‌دسته‌های فعال
        $categories = Category::root()
            ->active()
            ->with([
                'children' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                }
            ])
            ->orderBy('sort_order')
            ->get();

        return view('home', compact(
            'sliders',
            'featuredProducts',
            'newProducts',
            'categories'
        ));
    }
}
