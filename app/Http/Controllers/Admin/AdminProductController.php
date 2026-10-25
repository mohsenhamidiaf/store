<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    /**
     * نمایش لیست محصولات
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        // جستجو بر اساس نام یا کد محصول
        if ($q = $request->input('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        // فیلتر بر اساس دسته‌بندی
        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            }
            if ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
            if ($request->status === 'out_of_stock') {
                $query->where('stock', 0);
            }
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * نمایش فرم ایجاد محصول جدید
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * ذخیره محصول جدید در دیتابیس
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        // پیدا کردن نام (slug) دسته‌بندی برای ساخت پوشه عکس
        $categoryFolder = 'uncategorized';
        if ($request->filled('category_id')) {
            $category = Category::find($request->category_id);
            $categoryFolder = $category ? ($category->slug ?? 'uncategorized') : 'uncategorized';
        }

        // آپلود عکس اصلی در دیسک images و پوشه دسته‌بندی
        if ($request->hasFile('main_image')) {
            $validated['main_image'] = $request->file('main_image')->store('products/' . $categoryFolder, 'images');
        }

        // ساخت Slug خودکار برای محصول
        $validated['slug'] = Str::slug($request->name) . '-' . uniqid();
        
        // تبدیل چک‌باکس‌ها به boolean
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        Product::create($validated);

        if($request->hasFile('gallery')) {
            foreach($request->file('gallery') as $index => $file) {
                $path = $file->store('products/' . $categoryFolder . '/gallery', 'images');
                $product->images()->create([
                    'path'      => $path,
                    'alt'       => $product->name,
                    'sort_order'=> $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'محصول با موفقیت ایجاد شد.');
    }

    /**
     * نمایش فرم ویرایش محصول
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * به‌روزرسانی محصول در دیتابیس
     */
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product->id);

        // پیدا کردن نام (slug) دسته‌بندی جدید
        $categoryFolder = 'uncategorized';
        if ($request->filled('category_id')) {
            $category = Category::find($request->category_id);
            $categoryFolder = $category ? ($category->slug ?? 'uncategorized') : 'uncategorized';
        }

        // مدیریت عکس جدید
        if ($request->hasFile('main_image')) {
            // حذف عکس قبلی از دیسک images (اگر وجود داشته باشد)
            if ($product->main_image && Storage::disk('images')->exists($product->main_image)) {
                Storage::disk('images')->delete($product->main_image);
            }
            // ذخیره عکس جدید در پوشه دسته‌بندی جدید
            $validated['main_image'] = $request->file('main_image')->store('products/' . $categoryFolder, 'images');
        }

        // اگر نام محصول تغییر کرده بود، Slug جدید بساز
        if ($product->name !== $request->name) {
            $validated['slug'] = Str::slug($request->name) . '-' . uniqid();
        }

        // تبدیل چک‌باکس‌ها به boolean
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        $product->update($validated);

        if($request->has('delete_images')) {
            $imagesToDelete = $product->images()->whereIn('id', $request->delete_images)->get();
            foreach($imagesToDelete as $img) {
                if(Storage::disk('images')->exists($img->path)){
                    Storage::disk('images')->delete($img->path);
                }
                $img->delete();
            }
        }
        if($request->hasFile('gallery')) {
            $lastSort = $product->images()->max('sort_order') ?? 0;
            foreach($request->file('gallery') as $index => $file) {
                $path = $file->store('products/' . $categoryFolder . '/gallery', 'images');
                $product->images()->create([
                    'path'      => $path,
                    'alt'       => $product->name,
                    'sort_order'=> $lastSort + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'محصول با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف محصول از دیتابیس و دیسک
     */
    public function destroy(Product $product)
    {
        // حذف عکس از دیسک images
        if ($product->main_image && Storage::disk('images')->exists($product->main_image)) {
            Storage::disk('images')->delete($product->main_image);
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'محصول با موفقیت حذف شد.');
    }

    /**
     * اعتبارسنجی مشترک برای ایجاد و ویرایش محصول
     */
    private function validateProduct(Request $request, $id = null): array
    {
        return $request->validate([
            'name'              => 'required|string|max:255',
            'category_id'       => 'nullable|exists:categories,id',
            // کد محصول باید یکتا باشد اما در حالت ویرایش، آیدی خودش را نادیده بگیرد
            'sku'               => 'nullable|string|max:50|unique:products,sku,' . $id,
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0|lt:price',
            'stock'             => 'required|integer|min:0',
            'main_image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072', // حداکثر 2MB
            'gallery'           => 'nullable|array',
            'gallery.*'         => 'image|mimes:jpeg,png,jpg,webp|max:3072'
        ], [
            'name.required'       => 'نام محصول الزامی است.',
            'price.required'      => 'قیمت محصول الزامی است.',
            'sale_price.lt'       => 'قیمت با تخفیف باید کمتر از قیمت اصلی باشد.',
            'stock.required'      => 'موجودی محصول الزامی است.',
            'main_image.image'    => 'فایل انتخاب شده باید عکس باشد.',
            'main_image.mimes'    => 'فرمت عکس باید JPG، PNG یا WEBP باشد.',
            'main_image.max'      => 'حجم عکس نباید بیشتر از ۲ مگابایت باشد.',
        ]);
    }
}