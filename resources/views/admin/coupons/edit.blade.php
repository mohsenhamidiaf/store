@extends('layouts.admin')

@section('title', 'ویرایش کد تخفیف')
@section('page_title', 'کدهای تخفیف / ویرایش')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/coupons/form.css') }}">
@endpush

@section('content')
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">ویرایش کد تخفیف</h1>
            <p class="admin-page-subtitle">{{ $coupon->code }}</p>
        </div>
    </div>

    <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
        @method('PUT')
        @include('admin.coupons._form')
    </form>
@endsection
