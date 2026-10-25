@extends('layouts.admin')

@section('title', 'محصول جدید')
@section('page_title', 'محصولات / ایجاد')

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">افزودن محصول جدید</h1>
        <p class="admin-page-subtitle">اطلاعات محصول را با دقت وارد کنید</p>
    </div>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @include('admin.products._form')
</form>

@endsection