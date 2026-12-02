@extends('layouts.admin')

@section('title', 'پیام‌های تماس با ما')
@section('page_title', 'پیام‌ها')

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">پیام‌های تماس با ما</h1>
        <p class="admin-page-subtitle">
            مشاهده و مدیریت پیام‌های دریافتی مشتریان
        </p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

{{-- آمار پیام‌ها --}}
<div class="admin-stats-grid"
     style="grid-template-columns: repeat(3, 1fr); margin-bottom: 20px;">

    <div class="admin-stat-card">
        <div class="admin-stat-icon blue">
            <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="admin-stat-info">
            <div class="admin-stat-value">
                {{ number_format($stats['total']) }}
            </div>
            <div class="admin-stat-label">تمام پیام‌ها</div>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-icon orange">
            <i class="fa-solid fa-envelope-open"></i>
        </div>
        <div class="admin-stat-info">
            <div class="admin-stat-value">
                {{ number_format($stats['unread']) }}
            </div>
            <div class="admin-stat-label">خوانده‌نشده</div>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-icon green">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="admin-stat-info">
            <div class="admin-stat-value">
                {{ number_format($stats['read']) }}
            </div>
            <div class="admin-stat-label">خوانده‌شده</div>
        </div>
    </div>

</div>

{{-- جستجو و فیلتر --}}
<form method="GET"
      action="{{ route('admin.messages.index') }}"
      class="admin-toolbar">

    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="جستجو بر اساس نام، ایمیل، شماره یا موضوع..."
        class="admin-input-search"
    >

    <select name="status" class="admin-select">
        <option value="all"
            {{ request('status', 'all') === 'all' ? 'selected' : '' }}>
            تمام پیام‌ها
        </option>

        <option value="unread"
            {{ request('status') === 'unread' ? 'selected' : '' }}>
            خوانده‌نشده
        </option>

        <option value="read"
            {{ request('status') === 'read' ? 'selected' : '' }}>
            خوانده‌شده
        </option>
    </select>

    <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-filter"></i>
        فیلتر
    </button>

    @if(request()->anyFilled(['q', 'status']))
        <a href="{{ route('admin.messages.index') }}"
           class="btn btn-ghost">
            پاک کردن
        </a>
    @endif

</form>

{{-- جدول پیام‌ها --}}
<div class="admin-widget">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>فرستنده</th>
                    <th>موضوع</th>
                    <th>اطلاعات تماس</th>
                    <th>تاریخ</th>
                    <th>وضعیت</th>
                    <th style="text-align: center;">عملیات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($messages as $message)
                    <tr>
                        <td>
                            <strong>{{ $message->name }}</strong>
                        </td>

                        <td>
                            {{ $message->subject ?: 'بدون موضوع' }}
                        </td>

                        <td>
                            <div>{{ $message->email }}</div>

                            @if($message->phone)
                                <small>{{ $message->phone }}</small>
                            @endif
                        </td>

                        <td>
                            {{ $message->created_at->format('Y/m/d') }}
                        </td>

                        <td>
                            @if($message->is_read)
                                <span class="order-status delivered">
                                    خوانده‌شده
                                </span>
                            @else
                                <span class="order-status pending">
                                    جدید
                                </span>
                            @endif
                        </td>

                        <td style="text-align: center;">
                            <a href="{{ route('admin.messages.show', $message) }}"
                               class="action-btn"
                               title="مشاهده پیام">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            <form
                                action="{{ route('admin.messages.destroy', $message) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('آیا از حذف این پیام مطمئن هستید؟')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="action-btn"
                                        title="حذف پیام">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            style="text-align: center; padding: 30px;">
                            هیچ پیامی یافت نشد.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding: 15px;">
        {{ $messages->links('partials.pagination') }}
    </div>
</div>

@endsection
