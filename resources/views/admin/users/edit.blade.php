@extends('layouts.admin')

@section('title', 'ویرایش کاربر')
@section('page_title', 'کاربران / ویرایش')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/users/edit.css') }}">
@endpush

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">ویرایش کاربر</h1>
            <p class="admin-page-subtitle">{{ $user->name }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">
            <i class="fa-solid fa-arrow-right"></i> بازگشت
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-error" style="margin-bottom: 20px;">
            <ul style="margin: 0; padding-right: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-form-grid">
            
            {{-- ستون اصلی --}}
            <div>
                <div class="admin-form-card">
                    <h2 class="admin-form-card-title"><i class="fa-solid fa-user-pen"></i> اطلاعات کاربر</h2>
                    
                    <div class="form-field" style="margin-bottom: 16px;">
                        <label>نام و نام خانوادگی <span class="required">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-field" style="margin-bottom: 16px;">
                        <label>ایمیل <span class="required">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="direction: ltr; text-align: right;">
                    </div>

                    <div class="form-field">
                        <label>شماره تماس</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="۰۷۰۰۰۰۰۰۰۰" style="direction: ltr; text-align: right;">
                    </div>
                </div>
            </div>

            {{-- ستون کناری --}}
            <div>
                <div class="admin-form-card">
                    <h2 class="admin-form-card-title"><i class="fa-solid fa-shield-halved"></i> نقش و دسترسی</h2>
                    
                    <div class="form-field" style="margin-bottom: 16px;">
                        <label>نقش کاربر</label>
                        <select name="role" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                            <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>مشتری</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مدیر (دسترسی کامل)</option>
                        </select>
                        @if($user->id === auth()->id())
                            <span style="font-size: 11px; color: var(--danger); margin-top: 4px;">شما نمی‌توانید نقش خودتان را تغییر دهید.</span>
                            <input type="hidden" name="role" value="{{ $user->role }}">
                        @endif
                    </div>

                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; font-weight: 600;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                        حساب کاربری فعال باشد
                    </label>
                    <span style="font-size: 11px; color: var(--gray-500); display: block; margin-top: 4px; margin-right: 28px;">اگر غیرفعال شود، کاربر نمی‌تواند وارد سایت شود.</span>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 14px;">
                <i class="fa-solid fa-check"></i> ذخیره تغییرات
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost" style="padding: 12px 24px; font-size: 14px;">
                انصراف
            </a>
        </div>
    </form>

@endsection
