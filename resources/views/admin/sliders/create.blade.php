{{-- create.blade.php --}}
@extends('layouts.admin')
@section('title', 'اسلاید جدید')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/sliders/form.css') }}">
@endpush

@section('content')
    <div class="admin-page-header"><h1 class="admin-page-title">افزودن اسلاید جدید</h1></div>
    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.sliders._form')
    </form>
@endsection
