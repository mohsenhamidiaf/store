@extends('layouts.admin')

@section('title', 'مدیریت محصولات')
@section('page_title', 'محصولات')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/product/index.css') }}">
@endpush

@section('content')

    {{-- هدر صفحه --}}
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">لیست محصولات</h1>
            <p class="admin-page-subtitle">مدیریت، ویرایش و افزودن محصولات جدید</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> محصول جدید
        </a>
    </div>

    {{-- پیام موفقیت --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    {{-- فیلتر و جستجو --}}
    <form class="admin-toolbar" method="GET" action="{{ route('admin.products.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی نام یا کد محصول..." class="admin-input-search">
        
        <select name="category_id" class="admin-select">
            <option value="">همه دسته‌ها</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="status" class="admin-select">
            <option value="">همه وضعیت‌ها</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غیرفعال</option>
            <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>ناموجود</option>
        </select>

        <button type="submit" class="btn btn-primary">فیلتر</button>
        @if(request()->anyFilled(['q', 'category_id', 'status']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost" title="پاک کردن فیلترها">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        @endif
    </form>

    {{-- جدول محصولات --}}
    <div class="admin-widget">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">عکس</th>
                        <th>نام محصول</th>
                        <th>دسته‌بندی</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>وضعیت</th>
                        <th style="width: 100px; text-align: center;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->main_image)
                                    {{-- مسیر جدید عکس‌ها --}}
                                    <img src="{{ asset('images/' . $product->main_image) }}" class="admin-table-img" alt="{{ $product->name }}">
                                @else
                                    <div class="admin-table-img" style="display: flex; align-items: center; justify-content: center; color: var(--gray-400);">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--dark);">{{ Str::limit($product->name, 40) }}</div>
                                <div style="font-size: 11px; color: var(--gray-500); font-family: monospace;">{{ $product->sku ?? 'بدون کد' }}</div>
                            </td>
                            <td>{{ $product->category ? $product->category->name : '---' }}</td>
                            <td>
                                @if($product->sale_price)
                                    <div style="text-decoration: line-through; font-size: 11px; color: var(--gray-400);">{{ number_format($product->price) }}</div>
                                    <div style="font-weight: 700; color: var(--danger);">{{ number_format($product->sale_price) }} ؋</div>
                                @else
                                    <div style="font-weight: 700;">{{ number_format($product->price) }} ؋</div>
                                @endif
                            </td>
                            <td>
                                @if($product->stock > 0)
                                    <span style="font-weight: 600; color: var(--success);">{{ $product->stock }} عدد</span>
                                @else
                                    <span class="stock-badge low">ناموجود</span>
                                @endif
                            </td>
                            <td>
                                @if($product->is_active)
                                    <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">فعال</span>
                                @else
                                    <span style="background: var(--gray-200); color: var(--gray-600); padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">غیرفعال</span>
                                @endif
                                @if($product->is_featured)
                                    <span style="background: #fef3c7; color: #b45309; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; margin-right: 4px;">ویژه</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="action-btn edit" title="ویرایش">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این محصول اطمینان دارید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete" title="حذف">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: var(--gray-500);">
                                <i class="fa-solid fa-box-open" style="font-size: 32px; margin-bottom: 12px; opacity: 0.5;"></i>
                                <br>هیچ محصولی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- صفحه‌بندی --}}
    <div style="margin-top: 20px;">
        {{ $products->links('partials.pagination') }}
    </div>

@endsection
