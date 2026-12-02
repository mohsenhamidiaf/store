@extends('layouts.admin')

@section('title', 'مدیریت سفارش‌ها')
@section('page_title', 'سفارش‌ها')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/orders/index.css') }}">
@endpush

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">لیست سفارش‌ها</h1>
            <p class="admin-page-subtitle">مدیریت و پیگیری سفارشات مشتریان</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    {{-- کارت‌های آمار کوچک --}}
    <div class="admin-stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 20px;">
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="admin-stat-card" style="text-decoration:none; padding:12px; align-items:center;">
            <div class="admin-stat-icon orange" style="width:36px; height:36px; font-size:16px;"><i class="fa-solid fa-clock"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value" style="font-size:18px;">{{ number_format($stats['pending']) }}</div>
                <div class="admin-stat-label" style="font-size:11px;">در انتظار</div>
            </div>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="admin-stat-card" style="text-decoration:none; padding:12px; align-items:center;">
            <div class="admin-stat-icon blue" style="width:36px; height:36px; font-size:16px;"><i class="fa-solid fa-box-open"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value" style="font-size:18px;">{{ number_format($stats['processing']) }}</div>
                <div class="admin-stat-label" style="font-size:11px;">در حال پردازش</div>
            </div>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="admin-stat-card" style="text-decoration:none; padding:12px; align-items:center;">
            <div class="admin-stat-icon purple" style="width:36px; height:36px; font-size:16px;"><i class="fa-solid fa-truck-fast"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value" style="font-size:18px;">{{ number_format($stats['shipped']) }}</div>
                <div class="admin-stat-label" style="font-size:11px;">ارسال شده</div>
            </div>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="admin-stat-card" style="text-decoration:none; padding:12px; align-items:center;">
            <div class="admin-stat-icon green" style="width:36px; height:36px; font-size:16px;"><i class="fa-solid fa-circle-check"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value" style="font-size:18px;">{{ number_format($stats['delivered']) }}</div>
                <div class="admin-stat-label" style="font-size:11px;">تحویل شده</div>
            </div>
        </a>
    </div>

    {{-- فیلتر و جستجو --}}
    <form class="admin-toolbar" method="GET" action="{{ route('admin.orders.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی شماره سفارش، نام یا شماره تماس..." class="admin-input-search">
        
        <select name="status" class="admin-select">
            <option value="">همه وضعیت‌ها</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>در انتظار پرداخت</option>
            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>پرداخت شده</option>
            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>در حال پردازش</option>
            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>ارسال شده</option>
            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>تحویل شده</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>لغو شده</option>
        </select>

        <button type="submit" class="btn btn-primary">فیلتر</button>
        @if(request()->anyFilled(['q', 'status', 'payment_review']))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost" title="پاک کردن"><i class="fa-solid fa-rotate-left"></i></a>
        @endif
    </form>

    <div style="margin:15px 0;">
        <a href="{{ route('admin.orders.index', array_merge(request()->query(),['payment_review' => '1'])) }}"
            class="btn btn-warning">
            <i class="fa-solid fa-triangle-exclamation"></i>نیازمند پرداخت
            <span>({{ number_format($needsReviewCount) }})</span>
        </a>
    </div>

    <div class="admin-widget">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>شماره سفارش</th>
                        <th>مشتری</th>
                        <th>مبلغ کل</th>
                        <th>تاریخ ثبت</th>
                        <th>وضعیت</th>
                        <th style="width: 100px; text-align: center;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td style="font-family: monospace; font-weight: 700; font-size: 13px;">{{ $order->order_number }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--dark);">{{ $order->receiver_name }}</div>
                                <div style="font-size: 11px; color: var(--gray-500); direction: ltr; text-align: right;">{{ $order->receiver_phone }}</div>
                            </td>
                            <td style="font-weight: 700; color: var(--primary);">{{ number_format($order->total) }} ؋</td>
                            <td>
                                <div style="font-size: 12px;">{{ $order->created_at->format('Y/m/d') }}</div>
                                <div style="font-size: 11px; color: var(--gray-500);">{{ $order->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <span class="order-status {{ $order->status }}">
                                    {{ $order->status_label }}
                                </span>
                                @if($order->status === 'pending' 
                                && $order->payment_gateway === 'hesabpay'
                                && $order->payment_expires_at
                                && $order->payment_expires_at->isPast())
                                <div style="margin-top: 6px;">
                                    <span style="display: inline-block;
                                                background: #fff3cd;
                                                color: #856404;
                                                padding: 4px 8px;
                                                border-radius: 5px;
                                                font-size: 11px;">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        نیازمند بررسی پرداخت
                                    </span>   
                                </div>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; justify-content: center;">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="action-btn edit" title="مشاهده جزئیات">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: var(--gray-500);">
                                <i class="fa-solid fa-box-open" style="font-size: 32px; margin-bottom: 12px; opacity: 0.5;"></i>
                                <br>هیچ سفارشی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">
        {{ $orders->links('partials.pagination') }}
    </div>

@endsection
