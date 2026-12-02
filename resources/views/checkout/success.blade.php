@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center">

        <h2>نتیجه سفارش</h2>

        <div class="alert alert-info mt-4">
            {{ $paymentMessage ?? 'سفارش شما ثبت شد.' }}
        </div>

        <p>
            شماره سفارش:
            <strong>{{ $order->order_number }}</strong>
        </p>

        <p>
            مبلغ سفارش:
            <strong>{{ number_format($order->total) }}</strong>
        </p>

        <p>
            وضعیت پرداخت:
            <strong>
                @if($order->status === 'paid')
                    پرداخت موفق
                @elseif($order->status === 'cancelled')
                    لغو شده
                @else
                    در انتظار تأیید
                @endif
            </strong>
        </p>

        <a href="{{ route('home') }}" class="btn btn-primary mt-3">
            بازگشت به صفحه اصلی
        </a>

    </div>
</div>
@endsection