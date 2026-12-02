@extends('layouts.admin')

@section('title', 'دسته‌بندی جدید')
@section('page_title', 'دسته‌بندی‌ها / ایجاد')

@section('content')
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">افزودن دسته‌بندی جدید</h1>
        </div>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @include('admin.categories._form')
    </form>
@endsection
