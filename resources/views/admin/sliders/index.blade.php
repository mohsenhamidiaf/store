@extends('layouts.admin')

@section('title', 'مدیریت اسلایدر')
@section('page_title', 'اسلایدر صفحه اصلی')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/sliders/index.css') }}">
@endpush

@section('content')
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">اسلایدهای صفحه اصلی</h1>
            <p class="admin-page-subtitle">بنرهای تبلیغاتی بالای صفحه سایت را مدیریت کنید</p>
        </div>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> اسلاید جدید
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif

    <div class="admin-widget">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>تصویر</th>
                        <th>عنوان</th>
                        <th>ترتیب</th>
                        <th>وضعیت</th>
                        <th style="width: 100px; text-align: center;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sliders as $slider)
                        <tr>
                            <td>
                                <img src="{{ asset('images/' . $slider->image) }}" style="width: 100px; height: 50px; object-fit: cover; border-radius: 6px;">
                            </td>
                            <td>
                                <div style="font-weight: 700;">{{ $slider->title ?? 'بدون عنوان' }}</div>
                                <div style="font-size: 11px; color: var(--gray-500);">{{ Str::limit($slider->subtitle, 40) }}</div>
                            </td>
                            <td style="font-weight: 600;">{{ $slider->sort_order }}</td>
                            <td>
                                @if($slider->is_active)
                                    <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">فعال</span>
                                @else
                                    <span style="background: var(--gray-200); color: var(--gray-600); padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">غیرفعال</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="action-btn edit"><i class="fa-solid fa-pen"></i></a>
                                    <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('حذف شود؟');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center; padding: 40px;">هیچ اسلایدی ثبت نشده است.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
