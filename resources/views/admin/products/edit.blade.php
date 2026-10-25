@extends('layouts.admin')

@section('title', 'ویرایش محصول')
@section('page_title', 'محصولات / ویرایش')

@section('content')

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">ویرایش محصول</h1>
        <p class="admin-page-subtitle">{{ $product->name }}</p>
    </div>
</div>

<form action="{{ route('admin.products.update', $product_id) }}" method="POST" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.products._form')
</form>

@endsection