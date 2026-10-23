@extends('layouts.app')
@section('title', 'سفارش ' . $order->order_number)

@push('head')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="container">
    <nav style="display:flex; align-items:center; gap:8px; padding:20px 0 0; font-size:13px; color:var(--gray-500); flex-wrap:wrap;">
        <a href="{{ route('profile.index') }}" style="color:var(--gray-600);">پنل کاربری</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <a href="{{ route('profile.orders') }}" style="color:var(--gray-600);">سفارش‌های من</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <span>{{ $order->order_number }}</span>
    </nav>

    <div class="profile-layout">
        @include('profile._sidebar')

        <div class="profile-content">
            <div class="panel-header" style="display:flex; justify-content:space-between; align-items:start; flex-wrap:wrap; gap:12px;">
                <div>
                    <h1 class="panel-title">{{ $order->order_number }}</h1>
                    <p class="panel-subtitle">{{ $order->created_at->format('Y/m/d — H:i') }}</p>
                </div>
                <span class="order-status {{ $order->status }}">
                    <i class="fa-solid fa-circle" style="font-size:7px"></i>
                    {{ $order->status_label }}
                </span>
            </div>

            {{-- اقلام --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title"><i class="fa-solid fa-box"></i> اقلام سفارش</h2>
                    <span style="font-size:12.5px; color:var(--gray-500);">{{ $order->items->count() }} محصول</span>
                </div>
                <div class="detail-list">
                    @foreach($order->items as $item)
                        <div class="detail-item">
                            <div class="detail-item-img">
                                @if($item->product && $item->product->main_image)
                                    <img src="{{ asset('storage/' . $item->product->main_image) }}" alt="">
                                @else
                                    <i class="fa-solid fa-image"></i>
                                @endif
                            </div>
                            <div class="detail-item-info">
                                <div class="detail-item-name">{{ $item->product_name }}</div>
                                <div class="detail-item-meta">{{ $item->quantity }} × {{ number_format($item->price) }} ؋</div>
                            </div>
                            <div class="detail-item-price">{{ number_format($item->total) }} ؋</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- اطلاعات گیرنده --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title"><i class="fa-solid fa-location-dot"></i> اطلاعات گیرنده</h2>
                </div>
                <div class="detail-rows">
                    <div class="detail-row">
                        <span class="label">نام گیرنده</span>
                        <span class="value">{{ $order->receiver_name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">شماره تماس</span>
                        <span class="value" style="direction:ltr">{{ $order->receiver_phone }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">آدرس</span>
                        <span class="value" style="text-align:left; font-weight:500; font-size:12.5px;">{{ $order->shipping_address }}</span>
                    </div>
                    @if($order->note)
                        <div class="detail-row">
                            <span class="label">توضیحات</span>
                            <span class="value" style="font-weight:500; font-size:12.5px;">{{ $order->note }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- خلاصه مالی --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title"><i class="fa-solid fa-receipt"></i> خلاصه مالی</h2>
                </div>
                <div class="detail-rows">
                    <div class="detail-row">
                        <span class="label">جمع کالاها</span>
                        <span class="value">{{ number_format($order->subtotal) }} ؋</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">هزینه ارسال</span>
                        <span class="value">
                            @if($order->shipping_cost > 0)
                                {{ number_format($order->shipping_cost) }} ؋
                            @else
                                <span style="color:var(--success)">رایگان</span>
                            @endif
                        </span>
                    </div>
                    @if($order->discount > 0)
                        <div class="detail-row">
                            <span class="label">تخفیف {{ $order->coupon ? '(' . $order->coupon->code . ')' : '' }}</span>
                            <span class="value" style="color:var(--success)">− {{ number_format($order->discount) }} ؋</span>
                        </div>
                    @endif
                    <div class="detail-row">
                        <span class="label">روش پرداخت</span>
                        <span class="value">{{ $order->payment_method === 'online' ? 'پرداخت آنلاین' : 'پرداخت در محل' }}</span>
                    </div>
                    @if($order->paid_at)
                        <div class="detail-row">
                            <span class="label">تاریخ پرداخت</span>
                            <span class="value">{{ $order->paid_at->format('Y/m/d H:i') }}</span>
                        </div>
                    @endif
                    <div class="detail-row total">
                        <span class="label">مبلغ نهایی</span>
                        <span class="value">{{ number_format($order->total) }} ؋</span>
                    </div>
                </div>
            </div>

            <a href="{{ route('profile.orders') }}" class="btn btn-ghost" style="width:100%;">
                <i class="fa-solid fa-arrow-right"></i> بازگشت به لیست سفارش‌ها
            </a>
        </div>
    </div>
</div>
@endsection