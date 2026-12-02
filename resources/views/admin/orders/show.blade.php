@extends('layouts.admin')

@section('title', 'جزئیات سفارش ' . $order->order_number)
@section('page_title', 'سفارش‌ها / جزئیات')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/orders/show.css') }}">
@endpush

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title" style="font-family: monospace; letter-spacing: 1px;">{{ $order->order_number }}</h1>
            <p class="admin-page-subtitle">ثبت شده در {{ $order->created_at->format('Y/m/d ساعت H:i') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost">
            <i class="fa-solid fa-arrow-right"></i> بازگشت به لیست
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="admin-form-grid">
        
        {{-- ستون سمت راست: اقلام سفارش --}}
        <div>
            <div class="admin-form-card">
                <h2 class="admin-form-card-title"><i class="fa-solid fa-box"></i> اقلام سفارش</h2>
                
                <div class="admin-table-wrap">
                    <table class="admin-table" style="border: 1px solid var(--gray-200);">
                        <thead>
                            <tr>
                                <th style="width: 50px;">عکس</th>
                                <th>نام محصول</th>
                                <th>قیمت واحد</th>
                                <th>تعداد</th>
                                <th>جمع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        @if($item->product && $item->product->main_image)
                                            <img src="{{ asset('images/' . $item->product->main_image) }}" style="width: 40px; height: 40px; border-radius: 6px; object-fit: cover;">
                                        @else
                                            <div style="width: 40px; height: 40px; border-radius: 6px; background: var(--gray-100); display: flex; align-items: center; justify-content: center; color: var(--gray-400);"><i class="fa-solid fa-image"></i></div>
                                        @endif
                                    </td>
                                    <td style="font-weight: 600;">{{ $item->product_name }}</td>
                                    <td>{{ number_format($item->price) }} ؋</td>
                                    <td><span style="background: var(--gray-100); padding: 2px 8px; border-radius: 4px; font-weight: 700;">{{ $item->quantity }}</span></td>
                                    <td style="font-weight: 700; color: var(--dark);">{{ number_format($item->total) }} ؋</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 20px; background: var(--gray-100); padding: 16px; border-radius: 10px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                        <span style="color: var(--gray-600);">جمع کالاها:</span>
                        <span style="font-weight: 600;">{{ number_format($order->subtotal) }} ؋</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">
                        <span style="color: var(--gray-600);">هزینه ارسال:</span>
                        <span style="font-weight: 600;">{{ $order->shipping_cost > 0 ? number_format($order->shipping_cost) . ' ؋' : 'رایگان' }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; color: var(--success);">
                            <span>تخفیف ({{ $order->coupon ? $order->coupon->code : '' }}):</span>
                            <span style="font-weight: 600;">− {{ number_format($order->discount) }} ؋</span>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; border-top: 1px dashed var(--gray-300); padding-top: 12px; margin-top: 8px; font-size: 15px;">
                        <span style="font-weight: 700; color: var(--dark);">مبلغ نهایی:</span>
                        <span style="font-weight: 800; color: var(--primary);">{{ number_format($order->total) }} ؋</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ستون سمت چپ: اطلاعات و تغییر وضعیت --}}
        <div>
            {{-- تغییر وضعیت --}}
            <div class="admin-form-card">
                <h2 class="admin-form-card-title"><i class="fa-solid fa-rotate"></i> وضعیت سفارش</h2>
                
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    <div class="form-field" style="margin-bottom: 16px;">
                        <select name="status" style="font-weight: 700; padding: 12px;">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>در انتظار پرداخت</option>
                            <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>تحویل شده</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                            <option value="refunded" {{ $order->status === 'refunded' ? 'selected' : '' }}>برگشت داده شده</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fa-solid fa-check"></i> ذخیره وضعیت جدید
                    </button>
                </form>
            </div>

            {{-- اطلاعات مشتری --}}
            <div class="admin-form-card">
                <h2 class="admin-form-card-title"><i class="fa-solid fa-user"></i> اطلاعات گیرنده</h2>
                
                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px;">
                    <div>
                        <div style="color: var(--gray-500); font-size: 11px; margin-bottom: 2px;">نام گیرنده</div>
                        <div style="font-weight: 700;">{{ $order->receiver_name }}</div>
                    </div>
                    <div>
                        <div style="color: var(--gray-500); font-size: 11px; margin-bottom: 2px;">شماره تماس</div>
                        <div style="font-weight: 700; direction: ltr; text-align: right;">{{ $order->receiver_phone }}</div>
                    </div>
                    <div>
                        <div style="color: var(--gray-500); font-size: 11px; margin-bottom: 2px;">آدرس</div>
                        <div style="line-height: 1.6; color: var(--gray-700);">{{ $order->shipping_address }}</div>
                    </div>
                    @if($order->note)
                        <div>
                            <div style="color: var(--gray-500); font-size: 11px; margin-bottom: 2px;">توضیحات مشتری</div>
                            <div style="background: var(--gray-100); padding: 8px; border-radius: 6px; font-size: 12px; color: var(--gray-700);">{{ $order->note }}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- اطلاعات پرداخت --}}
            <div class="admin-form-card">
                <h2 class="admin-form-card-title"><i class="fa-solid fa-credit-card"></i> اطلاعات پرداخت</h2>
                
                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--gray-500);">روش پرداخت:</span>
                        <span style="font-weight: 700;">{{ $order->payment_method === 'online' ? 'آنلاین' : 'در محل' }}</span>
                    </div>

                    
                    @if($order->payment_gateway)
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--gray-500);">درگاه پرداخت:</span>
                            <span style="font-weight: 700;">
                                {{ $order->payment_gateway === 'hesabpay' ? 'HesabPay' : $order->payment_gateway }}
                            </span>
                        </div>
                    @endif
                    
                    @if($order->payment_session_id)
                        <div>
                            <div style="color: var(--gray-500); margin-bottom: 4px;">شناسه نشست پرداخت:</div>
                            <div style="font-family: monospace; direction: ltr; text-align: left; word-break: break-all;">
                                {{ $order->payment_session_id }}
                            </div>
                        </div>
                    @endif
                    
                    @if($order->payment_expires_at)
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--gray-500);">زمان انقضای پرداخت:</span>
                            <span style="font-weight: 700;">
                                {{ $order->payment_expires_at->format('Y/m/d H:i') }}
                            </span>
                        </div>
                    @endif
                    
                    @if($order->payment_transaction_id)
                        <div>
                            <div style="color: var(--gray-500); margin-bottom: 4px;">شناسه تراکنش:</div>
                            <div style="font-family: monospace; direction: ltr; text-align: left; word-break: break-all;">
                                {{ $order->payment_transaction_id }}
                            </div>
                        </div>
                    @endif
                    

                    @if($order->paid_at)
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--gray-500);">تاریخ پرداخت:</span>
                            <span style="font-weight: 700;">{{ $order->paid_at->format('Y/m/d H:i') }}</span>
                        </div>
                    @endif
                    @if($order->user)
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--gray-100); padding-top: 12px; margin-top: 4px;">
                            <span style="color: var(--gray-500);">کاربر ثبت‌نامی:</span>
                            <span style="font-weight: 700; color: var(--primary);">{{ $order->user->name }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection