@extends('layouts.admin')

@section('title', 'مدیریت کاربران')
@section('page_title', 'کاربران')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/users/index.css') }}">
@endpush

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">لیست کاربران</h1>
            <p class="admin-page-subtitle">مدیریت مشتریان و ادمین‌های سیستم</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    {{-- فیلتر و جستجو --}}
    <form class="admin-toolbar" method="GET" action="{{ route('admin.users.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی نام، ایمیل یا شماره تماس..." class="admin-input-search">
        
        <select name="role" class="admin-select">
            <option value="">همه نقش‌ها</option>
            <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>مشتری</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>مدیر (ادمین)</option>
        </select>

        <select name="status" class="admin-select">
            <option value="">همه وضعیت‌ها</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غیرفعال</option>
        </select>

        <button type="submit" class="btn btn-primary">فیلتر</button>
        @if(request()->anyFilled(['q', 'role', 'status']))
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost" title="پاک کردن"><i class="fa-solid fa-rotate-left"></i></a>
        @endif
    </form>

    <div class="admin-widget">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>نام کاربر</th>
                        <th>ایمیل / تماس</th>
                        <th>نقش</th>
                        <th>تاریخ عضویت</th>
                        <th>وضعیت</th>
                        <th style="width: 100px; text-align: center;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--dark);">{{ $user->name }}</div>
                                        @if($user->id === auth()->id())
                                            <span style="font-size: 10px; color: var(--primary);">(خود شما)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--dark);">{{ $user->email }}</div>
                                <div style="font-size: 11px; color: var(--gray-500); direction: ltr; text-align: right;">{{ $user->phone ?? '---' }}</div>
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span style="background: #f3e8ff; color: #7e22ce; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                        <i class="fa-solid fa-shield-halved" style="font-size: 10px;"></i> مدیر
                                    </span>
                                @else
                                    <span style="background: var(--gray-100); color: var(--gray-600); padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                                        <i class="fa-solid fa-user" style="font-size: 10px;"></i> مشتری
                                    </span>
                                @endif
                            </td>
                            <td style="font-size: 12.5px;">{{ $user->created_at->format('Y/m/d') }}</td>
                            <td>
                                @if($user->is_active)
                                    <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">فعال</span>
                                @else
                                    <span style="background: #fee2e2; color: #b91c1c; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">غیرفعال</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 6px; justify-content: center;">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="action-btn edit" title="ویرایش کاربر">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این کاربر اطمینان دارید؟ این عمل قابل بازگشت نیست.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete" title="حذف کاربر">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: var(--gray-500);">
                                <i class="fa-solid fa-users-slash" style="font-size: 32px; margin-bottom: 12px; opacity: 0.5;"></i>
                                <br>هیچ کاربری یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">
        {{ $users->links('partials.pagination') }}
    </div>

@endsection
