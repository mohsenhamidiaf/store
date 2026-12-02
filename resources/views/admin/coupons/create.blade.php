@extends('layouts.admin')

@section('title', 'کد تخفیف جدید')
@section('page_title', 'کدهای تخفیف / ایجاد')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/coupons/form.css') }}">
@endpush

@section('content')
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">افزودن کد تخفیف جدید</h1>
        </div>
    </div>

    <form action="{{ route('admin.coupons.store') }}" method="POST">
        @include('admin.coupons._form')
    </form>
@endsection
