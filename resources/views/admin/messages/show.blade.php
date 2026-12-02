@extends('layouts.admin')

@section('title', 'مشاهده پیام')
@section('page_title', 'جزئیات پیام')

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">جزئیات پیام</h1>
        <p class="admin-page-subtitle">
            پیام ارسال‌شده توسط {{ $message->name }}
        </p>
    </div>

    <a href="{{ route('admin.messages.index') }}"
       class="btn btn-ghost">
        <i class="fa-solid fa-arrow-right"></i>
        بازگشت به پیام‌ها
    </a>
</div>

<div class="admin-widget" style="padding: 24px;">

    <div style="display: flex; justify-content: space-between; gap: 15px; flex-wrap: wrap; margin-bottom: 20px;">

        <div>
            <h3>{{ $message->subject ?: 'بدون موضوع' }}</h3>
            <p style="color: var(--text-muted);">
                تاریخ ارسال:
                {{ $message->created_at->format('Y/m/d H:i') }}
            </p>
        </div>

        @if($message->is_read)
            <span class="order-status delivered">
                خوانده‌شده
            </span>
        @else
            <span class="order-status pending">
                خوانده‌نشده
            </span>
        @endif

    </div>

    <hr>

    <div style="margin: 20px 0;">
        <strong>نام فرستنده:</strong>
        <p>{{ $message->name }}</p>
    </div>

    <div style="margin: 20px 0;">
        <strong>ایمیل:</strong>
        <p>
            <a href="mailto:{{ $message->email }}">
                {{ $message->email }}
            </a>
        </p>
    </div>

    @if($message->phone)
        <div style="margin: 20px 0;">
            <strong>شماره تماس:</strong>
            <p>
                <a href="tel:{{ $message->phone }}">
                    {{ $message->phone }}
                </a>
            </p>
        </div>
    @endif

    <hr>

    <div style="margin-top: 20px;">
        <strong>متن پیام:</strong>

        <div style="
            margin-top: 12px;
            padding: 18px;
            background: var(--bg-secondary);
            border-radius: 10px;
            line-height: 2;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        ">{{ $message->message }}</div>
    </div>

    <div style="margin-top: 25px;">
        <a href="mailto:{{ $message->email }}?subject={{ urlencode('پاسخ به پیام شما') }}"
           class="btn btn-primary">
            <i class="fa-solid fa-reply"></i>
            پاسخ از طریق ایمیل
        </a>
    </div>

</div>

@endsection
