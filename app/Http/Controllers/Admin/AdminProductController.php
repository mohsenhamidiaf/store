<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class AdminProductController extends Controller
{
    /**
     * نمایش لیست محصولات
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($q = trim($request->input('q', ''))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'out_of_stock') {
                $query->where('stock', 0);
            }
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    /**
     * فرم ایجاد محصول
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * ذخیره محصول جدید
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $categoryFolder = $this->getCategoryFolder(
            $validated['category_id'] ?? null
        );

        $uploadedPaths = [];

        try {
            if ($request->hasFile('main_image')) {
                $validated['main_image'] = $this->storeImage(
                    $request->file('main_image'),
                    'products/' . $categoryFolder
                );

                $uploadedPaths[] = $validated['main_image'];
            }

            $galleryFiles = $request->file('gallery', []);

            $galleryPaths = [];

            foreach ($galleryFiles as $file) {
                $path = $this->storeImage(
                    $file,
                    'products/' . $categoryFolder . '/gallery'
                );

                $galleryPaths[] = $path;
                $uploadedPaths[] = $path;
            }

            $productData = $validated;

            unset($productData['gallery'], $productData['delete_images']);

            $productData['name'] = trim($productData['name']);
            $productData['slug'] = Str::slug($productData['name'])
                . '-' . Str::uuid();

            $productData['is_active'] = $request->boolean('is_active');
            $productData['is_featured'] = $request->boolean('is_featured');

            DB::transaction(function () use (
                $productData,
                $galleryPaths,
                $request
            ) {
                $product = Product::create($productData);

                foreach ($galleryPaths as $index => $path) {
                    $product->images()->create([
                        'path' => $path,
                        'alt' => $product->name,
                        'sort_order' => $index,
                    ]);
                }
            });

        } catch (Throwable $e) {
            $this->deleteStoredFiles($uploadedPaths);

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'general' => 'ذخیره محصول انجام نشد. لطفاً دوباره تلاش کنید.',
                ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت ایجاد شد.');
    }

    /**
     * فرم ویرایش محصول
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        $product->load('images');

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    /**
     * به‌روزرسانی محصول
     */
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);

        $categoryFolder = $this->getCategoryFolder(
            $validated['category_id'] ?? null
        );

        $newPaths = [];
        $oldPaths = [];

        try {
            $oldMainImage = $product->main_image;

            if ($request->hasFile('main_image')) {
                $validated['main_image'] = $this->storeImage(
                    $request->file('main_image'),
                    'products/' . $categoryFolder
                );

                $newPaths[] = $validated['main_image'];

                if ($oldMainImage) {
                    $oldPaths[] = $oldMainImage;
                }
            }

            $galleryFiles = $request->file('gallery', []);
            $newGalleryPaths = [];

            foreach ($galleryFiles as $file) {
                $path = $this->storeImage(
                    $file,
                    'products/' . $categoryFolder . '/gallery'
                );

                $newGalleryPaths[] = $path;
                $newPaths[] = $path;
            }

            $productData = $validated;

            unset($productData['gallery'], $productData['delete_images']);

            $productData['name'] = trim($productData['name']);

            if ($product->name !== $productData['name']) {
                $productData['slug'] = Str::slug($productData['name'])
                    . '-' . Str::uuid();
            }

            $productData['is_active'] = $request->boolean('is_active');
            $productData['is_featured'] = $request->boolean('is_featured');

            $deleteIds = $validated['delete_images'] ?? [];

            DB::transaction(function () use (
                $product,
                $productData,
                $newGalleryPaths,
                $deleteIds,
                &$oldPaths
            ) {
                $lockedProduct = Product::whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $lastSort = (int) (
                    $lockedProduct->images()->max('sort_order') ?? -1
                );

                $imagesToDelete = $lockedProduct->images()
                    ->whereIn('id', $deleteIds)
                    ->get();

                foreach ($imagesToDelete as $image) {
                    $oldPaths[] = $image->path;
                    $image->delete();
                }

                $lockedProduct->update($productData);

                foreach ($newGalleryPaths as $index => $path) {
                    $lockedProduct->images()->create([
                        'path' => $path,
                        'alt' => $lockedProduct->name,
                        'sort_order' => $lastSort + $index + 1,
                    ]);
                }
            });

        } catch (Throwable $e) {
            $this->deleteStoredFiles($newPaths);

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'general' => 'به‌روزرسانی محصول انجام نشد. لطفاً دوباره تلاش کنید.',
                ]);
        }

        // فایل‌های قدیمی فقط بعد از موفقیت تراکنش حذف می‌شوند.
        $this->deleteStoredFiles($oldPaths);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف نرم محصول
     */
    public function destroy(Product $product)
    {
        // تصاویر را حذف نمی‌کنیم؛ چون محصول Soft Delete می‌شود.
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت حذف شد.');
    }

    /**
     * اعتبارسنجی اطلاعات محصول
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        $rules = [
            'name' => 'required|string|max:255',

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'sku' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('products', 'sku')
                    ->ignore($product?->id),
            ],

            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',

            'price' => 'required|numeric|min:0',

            'sale_price' => 'nullable|numeric|min:0|lt:price',

            'stock' => 'required|integer|min:0',

            'main_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:3072',
            ],

            'gallery' => 'nullable|array|max:20',

            'gallery.*' => [
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:3072',
            ],

            'delete_images' => 'nullable|array',

            'delete_images.*' => [
                'integer',
                Rule::exists('product_images', 'id')
                    ->where('product_id', $product?->id ?? 0),
            ],
        ];

        return $request->validate($rules, [
            'name.required' => 'نام محصول الزامی است.',
            'price.required' => 'قیمت محصول الزامی است.',
            'sale_price.lt' => 'قیمت با تخفیف باید کمتر از قیمت اصلی باشد.',
            'stock.required' => 'موجودی محصول الزامی است.',

            'main_image.image' => 'فایل انتخاب‌شده باید عکس باشد.',
            'main_image.mimes' => 'فرمت عکس باید JPG، PNG یا WEBP باشد.',
            'main_image.max' => 'حجم عکس نباید بیشتر از ۳ مگابایت باشد.',

            'gallery.max' => 'حداکثر ۲۰ عکس را می‌توانید هم‌زمان انتخاب کنید.',
            'gallery.*.image' => 'تمام فایل‌های گالری باید عکس باشند.',
            'gallery.*.max' => 'حجم هر عکس گالری نباید بیشتر از ۳ مگابایت باشد.',

            'delete_images.*.exists' => 'یکی از تصاویر انتخاب‌شده معتبر نیست.',
        ]);
    }

    /**
     * تعیین پوشه دسته‌بندی
     */
    private function getCategoryFolder($categoryId): string
    {
        if (!$categoryId) {
            return 'uncategorized';
        }

        $category = Category::find($categoryId);

        return $category && $category->slug
            ? $category->slug
            : 'uncategorized';
    }

    /**
     * ذخیره تصویر و اطمینان از موفقیت آن
     */
    private function storeImage($file, string $directory): string
    {
        $path = $file->store($directory, 'images');

        if (!$path) {
            throw new RuntimeException('Image upload failed.');
        }

        return $path;
    }

    /**
     * حذف فایل‌های ذخیره‌شده
     */
    private function deleteStoredFiles(array $paths): void
    {
        foreach (array_unique(array_filter($paths)) as $path) {
            try {
                Storage::disk('images')->delete($path);
            } catch (Throwable $e) {
                report($e);
            }
        }
    }
}
