@extends('layouts.admin')

@section('title', 'ویرایش دسته‌بندی')
@section('page_title', 'دسته‌بندی‌ها / ویرایش')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/categories/form.css') }}">
@endpush

@section('content')
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">ویرایش دسته‌بندی</h1>
            <p class="admin-page-subtitle">{{ $category->name }}</p>
        </div>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @method('PUT')
        @include('admin.categories._form')
    </form>
@endsection