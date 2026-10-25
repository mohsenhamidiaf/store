{{-- edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'ویرایش اسلاید')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/sliders/form.css') }}">
@endpush

@section('content')
    <div class="admin-page-header"><h1 class="admin-page-title">ویرایش اسلاید</h1></div>
    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.sliders._form')
    </form>
@endsection
