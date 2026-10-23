@extends('layouts.app')
@section('title', 'سفارش‌های من')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="container">
    <nav style="display:flex; align-items:center; gap:8px; padding:20px 0 0; font-size:13px; color:var(--gray-500);">
        <a href="{{ route('profile.index') }}" style="color:var(--gray-600);">پنل کاربری</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <span>سفارش‌های من</span>
    </nav>

    <div class="profile-layout">
        @include('profile._sidebar')

        <div class="profile-content">
            <div class="panel-header">
                <h1 class="panel-title">سفارش‌های من</h1>
                <p class="panel-subtitle">مجموع {{ $orders->total() }} سفارش</p>
            </div>

            {{-- فیلتر --}}
            <div class="orders-filter">
                @php $statuses = ['' => 'همه', 'pending' => 'در انتظار پرداخت', 'processing' => 'در حال پردازش', 'shipped' => 'ارسال شده', 'delivered' => 'تحویل شده', 'cancelled' => 'لغو شده']; @endphp
                @foreach($statuses as $value => $label)
                    <a href="{{ route('profile.orders', $value ? ['status' => $value] : []) }}"
                       class="filter-chip {{ request('status', '') === $value ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @if($orders->isEmpty())
                <div class="empty-panel">
                    <i class="fa-solid fa-box-open"></i>
                    <h3>سفارشی یافت نشد</h3>
                    <p>هنوز سفارشی با این وضعیت ندارید</p>
                    <a href="{{ url('/products') }}" class="btn btn-primary">
                        <i class="fa-solid fa-bag-shopping"></i> شروع خرید
                    </a>
                </div>
            @else
                @foreach($orders as $order)
                    <a href="{{ route('profile.orders.show', $order->order_number) }}"
                       class="order-card" style="display:block; text-decoration:none; color:inherit;">
                        <div class="order-head">
                            <div>
                                <div class="order-number">{{ $order->order_number }}</div>
                                <div class="order-date">{{ $order->created_at->format('Y/m/d H:i') }}</div>
                            </div>
                            <span class="order-status {{ $order->status }}">
                                <i class="fa-solid fa-circle" style="font-size:7px"></i>
                                {{ $order->status_label }}
                            </span>
                        </div>

                        <div class="order-body">
                            <div class="order-items-preview">
                                @foreach($order->items->take(4) as $item)
                                    <div class="order-item-thumb">
                                        @if($item->product && $item->product->main_image)
                                            <img src="{{ asset('storage/' . $item->product->main_image) }}" alt="">
                                        @else
                                            <i class="fa-solid fa-image"></i>
                                        @endif
                                    </div>
                                @endforeach
                                @if($order->items->count() > 4)
                                    <div class="order-more">+{{ $order->items->count() - 4 }}</div>
                                @endif
                            </div>
                            <div class="order-total">
                                {{ number_format($order->total) }} <span class="currency">؋</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                <div style="margin-top: 20px;">
                    {{ $orders->links('partials.pagination') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection