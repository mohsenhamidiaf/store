@extends('layouts.app')
@section('title', 'پنل کاربری')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="container">
    <nav style="display:flex; align-items:center; gap:8px; padding:20px 0 0; font-size:13px; color:var(--gray-500);">
        <a href="{{ url('/') }}" style="color:var(--gray-600);">خانه</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <span>پنل کاربری</span>
    </nav>

    <div class="profile-layout">
        @include('profile._sidebar')

        <div class="profile-content">
            <div class="panel-header">
                <h1 class="panel-title">سلام {{ auth()->user()->name }} 👋</h1>
                <p class="panel-subtitle">به پنل کاربری خود خوش آمدید</p>
            </div>

            {{-- آمار --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-box"></i></div>
                    <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
                    <div class="stat-label">کل سفارش‌ها</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="stat-value">{{ number_format($stats['pending_orders']) }}</div>
                    <div class="stat-label">در حال پیگیری</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <div class="stat-value">{{ number_format($stats['total_spent']) }} ؋</div>
                    <div class="stat-label">مجموع خرید</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="stat-value">{{ number_format($stats['addresses']) }}</div>
                    <div class="stat-label">آدرس‌ها</div>
                </div>
            </div>

            {{-- سفارش‌های اخیر --}}
            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title"><i class="fa-solid fa-clock-rotate-left"></i> سفارش‌های اخیر</h2>
                    <a href="{{ route('profile.orders') }}" class="section-link">مشاهده همه <i class="fa-solid fa-chevron-left fa-xs"></i></a>
                </div>

                @if($recentOrders->isEmpty())
                    <div class="empty-panel">
                        <i class="fa-solid fa-box-open"></i>
                        <h3>هنوز سفارشی ندارید</h3>
                        <p>اولین خرید خود را انجام دهید</p>
                        <a href="{{ url('/products') }}" class="btn btn-primary">
                            <i class="fa-solid fa-bag-shopping"></i> شروع خرید
                        </a>
                    </div>
                @else
                    @foreach($recentOrders as $order)
                        <a href="{{ route('profile.orders.show', $order->order_number) }}"
                           class="order-card" style="display:block; text-decoration:none; color:inherit;">
                            <div class="order-head">
                                <div>
                                    <div class="order-number">{{ $order->order_number }}</div>
                                    <div class="order-date">{{ $order->created_at->format('Y/m/d H:i') }}</div>
                                </div>
                                <span class="order-status {{ $order->status }}">
                                    <i class="fa-solid fa-circle" style="font-size:7px"></i>
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <div class="order-body">
                                <div class="order-total">
                                    {{ number_format($order->total) }} <span class="currency">؋</span>
                                </div>
                                <span style="font-size:12px; color:var(--primary);">
                                    جزئیات <i class="fa-solid fa-arrow-left fa-xs"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                @endif
            </div>

            {{-- اطلاعات حساب --}}
            <div class="panel-card" id="account" x-data="accountForm()">
                <div class="panel-card-header">
                    <h2 class="panel-card-title"><i class="fa-solid fa-user-pen"></i> اطلاعات حساب</h2>
                </div>

                <form @submit.prevent="saveInfo" novalidate>
                    <div class="form-grid">
                        <div class="form-field">
                            <label>نام و نام خانوادگی <span class="required">*</span></label>
                            <input type="text" x-model="form.name" :class="{ 'has-error': errors.name }">
                            <template x-if="errors.name">
                                <span class="auth-error" style="font-size:11.5px; color:var(--danger); display:flex; gap:4px;">
                                    <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.name"></span>
                                </span>
                            </template>
                        </div>
                        <div class="form-field">
                            <label>ایمیل <span class="required">*</span></label>
                            <input type="email" x-model="form.email" :class="{ 'has-error': errors.email }">
                            <template x-if="errors.email">
                                <span style="font-size:11.5px; color:var(--danger); display:flex; gap:4px;">
                                    <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.email"></span>
                                </span>
                            </template>
                        </div>
                        <div class="form-field">
                            <label>شماره تماس</label>
                            <input type="tel" x-model="form.phone" placeholder="۰۷۰۰۰۰۰۰۰۰">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-save" :disabled="saving">
                            <i class="fa-solid fa-check" x-show="!saving"></i>
                            <i class="fa-solid fa-spinner fa-spin" x-show="saving"></i>
                            <span x-text="saving ? 'در حال ذخیره...' : 'ذخیره تغییرات'"></span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- تغییر رمز --}}
            <div class="panel-card" x-data="passwordForm()">
                <div class="panel-card-header">
                    <h2 class="panel-card-title"><i class="fa-solid fa-key"></i> تغییر رمز عبور</h2>
                </div>

                <form @submit.prevent="savePassword" novalidate>
                    <div class="form-grid">
                        <div class="form-field full">
                            <label>رمز فعلی <span class="required">*</span></label>
                            <input type="password" x-model="form.current_password" :class="{ 'has-error': errors.current_password }">
                            <template x-if="errors.current_password">
                                <span style="font-size:11.5px; color:var(--danger); display:flex; gap:4px;">
                                    <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.current_password"></span>
                                </span>
                            </template>
                        </div>
                        <div class="form-field">
                            <label>رمز جدید <span class="required">*</span></label>
                            <input type="password" x-model="form.password" placeholder="حداقل ۶ کاراکتر" :class="{ 'has-error': errors.password }">
                            <template x-if="errors.password">
                                <span style="font-size:11.5px; color:var(--danger); display:flex; gap:4px;">
                                    <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.password"></span>
                                </span>
                            </template>
                        </div>
                        <div class="form-field">
                            <label>تکرار رمز جدید <span class="required">*</span></label>
                            <input type="password" x-model="form.password_confirmation" :class="{ 'has-error': errors.password_confirmation }">
                            <template x-if="errors.password_confirmation">
                                <span style="font-size:11.5px; color:var(--danger); display:flex; gap:4px;">
                                    <i class="fa-solid fa-circle-exclamation"></i><span x-text="errors.password_confirmation"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-save" :disabled="saving">
                            <i class="fa-solid fa-key" x-show="!saving"></i>
                            <i class="fa-solid fa-spinner fa-spin" x-show="saving"></i>
                            <span x-text="saving ? 'در حال ذخیره...' : 'تغییر رمز'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function accountForm() {
    return {
        saving: false,
        form: {
            name:  @js(auth()->user()->name),
            email: @js(auth()->user()->email),
            phone: @js(auth()->user()->phone ?? ''),
        },
        errors: {},
        async saveInfo() {
            this.errors = {};
            if (!this.form.name.trim()) this.errors.name = 'نام الزامی است';
            if (!this.form.email.trim()) this.errors.email = 'ایمیل الزامی است';

            this.saving = true;
            try {
                const res = await fetch('{{ route('profile.info') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.__CSRF__,
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                if (data.success) {
                    toast(data.message, 'success');
                } else if (data.errors) {
                    this.errors = Object.fromEntries(Object.entries(data.errors).map(([k, v]) => [k, v[0]]));
                } else {
                    toast(data.message || 'خطا', 'error');
                }
            } catch (e) {
                toast('خطا در ارتباط با سرور', 'error');
            } finally {
                this.saving = false;
            }
        }
    };
}

function passwordForm() {
    return {
        saving: false,
        form: { current_password: '', password: '', password_confirmation: '' },
        errors: {},
        async savePassword() {
            this.errors = {};
            if (!this.form.current_password) this.errors.current_password = 'رمز فعلی الزامی است';
            if (this.form.password.length < 6) this.errors.password = 'حداقل ۶ کاراکتر';
            if (this.form.password !== this.form.password_confirmation) this.errors.password_confirmation = 'تطابق ندارد';
            if (Object.keys(this.errors).length) return;

            this.saving = true;
            try {
                const res = await fetch('{{ route('profile.password') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.__CSRF__,
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                if (data.success) {
                    toast(data.message, 'success');
                    this.form = { current_password: '', password: '', password_confirmation: '' };
                } else if (data.errors) {
                    this.errors = Object.fromEntries(Object.entries(data.errors).map(([k, v]) => [k, v[0]]));
                } else {
                    toast(data.message || 'خطا', 'error');
                }
            } catch (e) {
                toast('خطا', 'error');
            } finally {
                this.saving = false;
            }
        }
    };
}

function toast(msg, type) {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message: msg, type: type } }));
}
</script>
@endpush