<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        // جستجوی محصولات
        $search = trim((string) $request->input('q', ''));

        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                foreach (['fa', 'en'] as $locale) {
                    $w->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.\"{$locale}\"')) LIKE ? ",
                        ["%{$search}%"])
                        ->orWhereRaw(
                            "JSON_UNQUOTE(JSON_EXTRACT(short_description, '$.\"{$locale}\"')) LIKE ? ",
                            ["%{$search}%"]);
                }
            });
        }

        // فیلتر دسته‌بندی همراه با زیردسته‌های فعال
        if ($catSlug = $request->input('category')) {

            $category = Category::active()
                ->where('slug', $catSlug)
                ->first();

            if ($category) {
                $categoryIds = collect([$category->id])
                    ->merge(
                        $category->children()
                            ->where('is_active', true)
                            ->pluck('id')
                    );

                $query->whereIn('category_id', $categoryIds);
            }
        }

        // محصولات ویژه
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // محصولات موجود
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // حداقل قیمت نهایی
        if (
            $request->filled('min_price') &&
            is_numeric($request->input('min_price'))
        ) {
            $minPrice = max(0, (int) $request->input('min_price'));

            $query->whereRaw(
                'COALESCE(sale_price, price) >= ?',
                [$minPrice]
            );
        }

        // حداکثر قیمت نهایی
        if (
            $request->filled('max_price') &&
            is_numeric($request->input('max_price'))
        ) {
            $maxPrice = max(0, (int) $request->input('max_price'));

            $query->whereRaw(
                'COALESCE(sale_price, price) <= ?',
                [$maxPrice]
            );
        }

        // مرتب‌سازی محصولات
        switch ($request->input('sort', 'newest')) {

            case 'price_asc':
                $query->orderByRaw(
                    'COALESCE(sale_price, price) ASC'
                );
                break;

            case 'price_desc':
                $query->orderByRaw(
                    'COALESCE(sale_price, price) DESC'
                );
                break;

            case 'popular':
                $query->orderByDesc('views');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query
            ->paginate(12)
            ->withQueryString();

        // دسته‌بندی‌های اصلی فعال و زیردسته‌های فعال
        $categories = Category::root()
            ->active()
            ->with([
                'children' => function ($q) {
                    $q->where('is_active', true)
                        ->orderBy('sort_order');
                }
            ])
            ->orderBy('sort_order')
            ->get();

        return view(
            'products.index',
            compact('products', 'categories')
        );
    }

    
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with(['category', 'images', 'approvedReviews.user'])
            ->firstOrFail();
                
        $product->increment('views');
                
        $userReview = auth()->check()
            ? $product->reviews()
                ->where('user_id', auth()->id())
                ->first()
            : null;
                
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                    ->orWhere('is_featured', true);
            })
            ->inRandomOrder()
            ->take(4)
            ->get();
                
        return view('products.show', compact(
            'product',
            'related',
            'userReview'
        ));
    }
                

}
