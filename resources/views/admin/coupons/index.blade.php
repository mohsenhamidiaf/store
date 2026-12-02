@extends('layouts.admin')

@section('title', 'مدیریت کدهای تخفیف')
@section('page_title', 'کدهای تخفیف')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/coupons/index.css') }}">
@endpush

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">کدهای تخفیف</h1>
            <p class="admin-page-subtitle">مدیریت کوپن‌ها و تخفیف‌های فروشگاه</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> کد تخفیف جدید
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    {{-- فیلتر و جستجو --}}
    <form class="admin-toolbar" method="GET" action="{{ route('admin.coupons.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی کد تخفیف..." class="admin-input-search">
        
        <select name="status" class="admin-select">
            <option value="">همه وضعیت‌ها</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>منقضی شده</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غیرفعال</option>
        </select>

        <button type="submit" class="btn btn-primary">فیلتر</button>
        @if(request()->anyFilled(['q', 'status']))
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-ghost" title="پاک کردن"><i class="fa-solid fa-rotate-left"></i></a>
        @endif
    </form>

    <div class="admin-widget">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>کد تخفیف</th>
                        <th>مقدار</th>
                        <th>حداقل خرید</th>
                        <th>استفاده (ثبت / مجاز)</th>
                        <th>تاریخ انقضا</th>
                        <th>وضعیت</th>
                        <th style="width: 100px; text-align: center;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td>
                                <span style="font-family: monospace; font-weight: 800; font-size: 14px; background: var(--gray-100); padding: 4px 10px; border-radius: 6px; border: 1px dashed var(--gray-300);">
                                    {{ $coupon->code }}
                                </span>
                            </td>
                            <td>
                                <span style="font-weight: 700; color: var(--primary);">
                                    {{ $coupon->type === 'percent' ? $coupon->value . '٪' : number_format($coupon->value) . ' ؋' }}
                                </span>
                            </td>
                            <td style="font-size: 13px;">
                                {{ $coupon->min_order_amount ? number_format($coupon->min_order_amount) . ' ؋' : 'بدون محدودیت' }}
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 13px;">{{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}</div>
                            </td>
                            <td>
                                @if($coupon->expires_at)
                                    <div style="font-size: 12px; {{ $coupon->expires_at < now() ? 'color: var(--danger); font-weight: 700;' : '' }}">
                                        {{ $coupon->expires_at->format('Y/m/d H:i') }}
                                    </div>
                                @else
                                    <span style="font-size: 12px; color: var(--gray-500);">بدون انقضا</span>
                                @endif
                            </td>
                            <td>
                                @if(!$coupon->is_active)
                                    <span style="background: var(--gray-200); color: var(--gray-600); padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">غیرفعال</span>
                                @elseif($coupon->expires_at && $coupon->expires_at < now())
                                    <span style="background: #fee2e2; color: #b91c1c; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">منقضی شده</span>
                                @elseif($coupon->max_uses && $coupon->used_count >= $coupon->max_uses)
                                    <span style="background: #fef3c7; color: #b45309; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">اتمام ظرفیت</span>
                                @else
                                    <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">فعال</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="action-btn edit" title="ویرایش">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این کد تخفیف اطمینان دارید؟');">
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
                                هیچ کد تخفیفی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">
        {{ $coupons->links('partials.pagination') }}
    </div>

@endsection
