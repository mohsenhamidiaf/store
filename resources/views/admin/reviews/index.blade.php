@extends('layouts.admin')

@section('title', 'مدیریت نظرات')
@section('page_title', 'نظرات محصولات')

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">مدیریت نظرات محصولات</h1>
            <p class="admin-page-subtitle">
                بررسی، تأیید و حذف نظرات مشتریان
            </p>
        </div>
    </div>

    {{-- پیام‌ها --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- آمار نظرات --}}
    <div class="admin-stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 20px;">

        <div class="admin-stat-card">
            <div class="admin-stat-icon blue">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">
                    {{ number_format($stats['total']) }}
                </div>
                <div class="admin-stat-label">تمام نظرات</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">
                    {{ number_format($stats['approved']) }}
                </div>
                <div class="admin-stat-label">تأیید شده</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon orange">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">
                    {{ number_format($stats['pending']) }}
                </div>
                <div class="admin-stat-label">در انتظار تأیید</div>
            </div>
        </div>

    </div>

    {{-- جستجو و فیلتر --}}
    <form method="GET"
          action="{{ route('admin.reviews.index') }}"
          class="admin-toolbar">

        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="جستجوی متن نظر، نام مشتری یا محصول..."
            class="admin-input-search"
        >

        <select name="status" class="admin-select">
            <option value="">تمام وضعیت‌ها</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                تأیید شده
            </option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                در انتظار تأیید
            </option>
        </select>

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-filter"></i>
            فیلتر
        </button>

        @if(request()->anyFilled(['q', 'status']))
            <a href="{{ route('admin.reviews.index') }}"
               class="btn btn-ghost">
                <i class="fa-solid fa-rotate-left"></i>
                پاک کردن
            </a>
        @endif

    </form>

    {{-- جدول نظرات --}}
    <div class="admin-widget">
        <div class="admin-table-wrap">

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>مشتری</th>
                        <th>محصول</th>
                        <th>امتیاز</th>
                        <th>متن نظر</th>
                        <th>وضعیت</th>
                        <th>تاریخ</th>
                        <th style="text-align: center;">عملیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reviews as $review)

                        <tr>
                            <td>
                                <div style="font-weight: 700;">
                                    {{ $review->user?->name ?? 'کاربر حذف‌شده' }}
                                </div>
                            </td>

                            <td>
                                {{ $review->product?->name ?? 'محصول حذف‌شده' }}
                            </td>

                            <td>
                                <span style="color: #f59e0b; white-space: nowrap;">
                                    {{ number_format($review->rating) }}
                                    <i class="fa-solid fa-star"></i>
                                </span>
                            </td>

                            <td style="max-width: 250px;">
                                <div style="white-space: normal; line-height: 1.8;">
                                    {{ $review->comment }}
                                </div>
                            </td>

                            <td>
                                @if($review->is_approved)
                                    <span class="order-status delivered">
                                        تأیید شده
                                    </span>
                                @else
                                    <span class="order-status pending">
                                        در انتظار تأیید
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div style="font-size: 12px;">
                                    {{ $review->created_at?->format('Y/m/d') }}
                                </div>
                            </td>

                            <td>
                                <div style="display: flex; justify-content: center; gap: 6px;">

                                    <form
                                        method="POST"
                                        action="{{ route('admin.reviews.status', $review->id) }}"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="action-btn {{ $review->is_approved ? 'edit' : 'view' }}"
                                            title="{{ $review->is_approved ? 'لغو تأیید' : 'تأیید نظر' }}"
                                        >
                                            <i class="fa-solid {{ $review->is_approved ? 'fa-rotate-left' : 'fa-check' }}"></i>
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.reviews.destroy', $review->id) }}"
                                        onsubmit="return confirm('آیا از حذف این نظر مطمئن هستید؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="حذف نظر"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                style="text-align: center; padding: 40px; color: var(--gray-500);">

                                <i class="fa-solid fa-comments"
                                   style="font-size: 32px; margin-bottom: 12px; opacity: 0.5;"></i>

                                <br>
                                هیچ نظری یافت نشد.

                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- صفحه‌بندی --}}
    <div style="margin-top: 20px;">
        {{ $reviews->links('partials.pagination') }}
    </div>

@endsection
