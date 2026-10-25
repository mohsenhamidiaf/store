@extends('layouts.admin')

@section('title', 'مدیریت دسته‌بندی‌ها')
@section('page_title', 'دسته‌بندی‌ها')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/categories/index.css') }}">
@endpush 

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">لیست دسته‌بندی‌ها</h1>
            <p class="admin-page-subtitle">مدیریت دسته‌های اصلی و زیردسته‌ها</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> دسته‌بندی جدید
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="admin-widget">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>نام دسته</th>
                        <th>دسته والد</th>
                        <th>ترتیب</th>
                        <th>وضعیت</th>
                        <th style="width: 100px; text-align: center;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: var(--dark); display: flex; align-items: center; gap: 8px;">
                                    @if($category->parent_id)
                                        <i class="fa-solid fa-turn-up" style="color: var(--gray-400); font-size: 12px; transform: rotate(90deg);"></i>
                                    @endif
                                    {{ $category->name }}
                                </div>
                                <div style="font-size: 11px; color: var(--gray-500); font-family: monospace;">{{ $category->slug }}</div>
                            </td>
                            <td>
                                @if($category->parent)
                                    <span style="background: var(--gray-100); color: var(--gray-700); padding: 4px 8px; border-radius: 6px; font-size: 11px;">
                                        {{ $category->parent->name }}
                                    </span>
                                @else
                                    <span style="color: var(--gray-400); font-size: 12px;">دسته اصلی</span>
                                @endif
                            </td>
                            <td style="font-weight: 600;">{{ $category->sort_order }}</td>
                            <td>
                                @if($category->is_active)
                                    <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">فعال</span>
                                @else
                                    <span style="background: var(--gray-200); color: var(--gray-600); padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">غیرفعال</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="action-btn edit" title="ویرایش">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟ محصولات این دسته بدون دسته می‌شوند.');">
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
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--gray-500);">
                                هیچ دسته‌بندی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">
        {{ $categories->links('partials.pagination') }}
    </div>

@endsection
