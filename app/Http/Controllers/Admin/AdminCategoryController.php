<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    /**
     * نمایش دسته‌بندی‌ها
     */
    public function index()
    {
        $categories = Category::with('parent')
            ->withCount(['children', 'products'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * فرم ایجاد دسته‌بندی
     */
    public function create()
    {
        $parents = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('admin.categories.create', compact('parents'));
    }

    /**
     * ذخیره دسته‌بندی جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->whereNull('deleted_at'),
            ],

            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id')
                    ->whereNull('deleted_at'),
            ],

            'description' => 'nullable|string|max:5000',

            'sort_order' => 'nullable|integer|min:0|max:100000',
        ], [
            'name.required' => 'نام دسته‌بندی الزامی است.',
            'name.unique' => 'این نام دسته‌بندی قبلاً ثبت شده است.',
            'parent_id.exists' => 'دسته والد انتخاب‌شده معتبر نیست.',
        ]);

        $validated['slug'] = Str::slug($validated['name'])
            . '-' . Str::uuid();

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    /**
     * فرم ویرایش دسته‌بندی
     */
    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view(
            'admin.categories.edit',
            compact('category', 'parents')
        );
    }

    /**
     * به‌روزرسانی دسته‌بندی
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->ignore($category->id)
                    ->whereNull('deleted_at'),
            ],

            'parent_id' => [
                'nullable',
                Rule::notIn([$category->id]),
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id')
                    ->whereNull('deleted_at'),
            ],

            'description' => 'nullable|string|max:5000',

            'sort_order' => 'nullable|integer|min:0|max:100000',
        ], [
            'name.required' => 'نام دسته‌بندی الزامی است.',
            'name.unique' => 'این نام قبلاً ثبت شده است.',
            'parent_id.not_in' => 'یک دسته نمی‌تواند والد خودش باشد.',
            'parent_id.exists' => 'دسته والد انتخاب‌شده معتبر نیست.',
        ]);

        // دسته دارای زیردسته نمی‌تواند خودش زیردسته شود.
        if (
            $category->children()->exists()
            && !empty($validated['parent_id'])
        ) {
            return back()
                ->withErrors([
                    'parent_id' => 'این دسته دارای زیردسته است و نمی‌تواند زیرمجموعه دسته دیگری شود.',
                ])
                ->withInput();
        }

        // در صورت تغییر نام، Slug جدید تولید می‌شود.
        if ($category->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name'])
                . '-' . Str::uuid();
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف دسته‌بندی
     */
    public function destroy(Category $category)
    {
        DB::transaction(function () use ($category) {

            // زیردسته‌ها به دسته اصلی تبدیل می‌شوند.
            Category::where('parent_id', $category->id)
                ->update([
                    'parent_id' => null,
                ]);

            // محصولات از دسته حذف‌شده جدا می‌شوند.
            Product::withTrashed()
                ->where('category_id', $category->id)
                ->update([
                    'category_id' => null,
                ]);

            // حذف نرم دسته‌بندی
            $category->delete();
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'دسته‌بندی و ارتباطات آن با موفقیت مدیریت شد.');
    }
}
