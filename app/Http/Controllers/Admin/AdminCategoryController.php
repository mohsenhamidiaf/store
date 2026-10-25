<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        // گرفتن دسته‌بندی‌ها به همراه والدشان (برای نمایش در جدول)
        $categories = Category::with('parent')
            ->orderBy('sort_order')
            ->paginate(15);
            
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        // فقط دسته‌های اصلی (بدون والد) را برای انتخاب به عنوان والد می‌فرستیم
        $parents = Category::whereNull('parent_id')->orderBy('name')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100|unique:categories,name',
            'parent_id'  => 'nullable|exists:categories,id',
            'description'=> 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'نام دسته‌بندی الزامی است.',
            'name.unique'   => 'این نام دسته‌بندی قبلاً ثبت شده است.',
        ]);

        $validated['slug'] = Str::slug($request->name) . '-' . uniqid();
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->input('sort_order', 0);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    public function edit(Category $category)
    {
        // برای والد، همه دسته‌ها را می‌فرستیم اما خودِ دسته فعلی و زیردسته‌هایش را حذف می‌کنیم تا حلقه ایجاد نشود
        $parents = Category::where('id', '!=', $category->id)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();
            
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100|unique:categories,name,' . $category->id,
            'parent_id'  => 'nullable|exists:categories,id|not_in:' . $category->id,
            'description'=> 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ], [
            'parent_id.not_in' => 'یک دسته‌بندی نمی‌تواند والد خودش باشد.',
        ]);

        // اگر نام تغییر کرد، اسلاگ جدید بساز
        if ($category->name !== $request->name) {
            $validated['slug'] = Str::slug($request->name) . '-' . uniqid();
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->input('sort_order', 0);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Category $category)
    {
        // به دلیل تنظیمات دیتابیس (nullOnDelete)، محصولات این دسته بدون دسته می‌شوند
        // و زیردسته‌ها به دسته اصلی تبدیل می‌شوند.
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }
}