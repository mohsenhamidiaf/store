@extends('layouts.auth')

@section('title', 'ورود به حساب')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-card" x-data="loginForm()">

        <div class="auth-header">
            <div class="auth-logo">
                <i class="fa-solid fa-user-lock"></i>
            </div>
            <h1 class="auth-title">ورود به حساب</h1>
            <p class="auth-subtitle">برای ادامه، اطلاعات حساب خود را وارد کنید</p>
        </div>

        <form class="auth-form" @submit.prevent="submit" novalidate>

            {{-- ایمیل --}}
            <div class="auth-field">
                <label>ایمیل <span class="required">*</span></label>
                <div class="auth-input-wrap">
                    <input type="email"
                           x-model="form.email"
                           placeholder="you@example.com"
                           autocomplete="email"
                           :class="{ 'has-error': errors.email }">
                    <i class="fa-solid fa-envelope field-icon"></i>
                </div>
                <template x-if="errors.email">
                    <span class="auth-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span x-text="errors.email"></span>
                    </span>
                </template>
            </div>

            {{-- رمز عبور --}}
            <div class="auth-field">
                <label>رمز عبور <span class="required">*</span></label>
                <div class="auth-input-wrap">
                    <input :type="showPass ? 'text' : 'password'"
                           x-model="form.password"
                           placeholder="••••••••"
                           autocomplete="current-password"
                           :class="{ 'has-error': errors.password }">
                    <i class="fa-solid fa-lock field-icon"></i>
                    <button type="button" class="pass-toggle" @click="showPass = !showPass" :aria-label="showPass ? 'پنهان' : 'نمایش'">
                        <i :class="showPass ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                    </button>
                </div>
                <template x-if="errors.password">
                    <span class="auth-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span x-text="errors.password"></span>
                    </span>
                </template>
            </div>

            {{-- یادآوری --}}
            <div class="auth-options">
                <label class="auth-checkbox">
                    <input type="checkbox" x-model="form.remember">
                    <span class="auth-checkbox-box"><i class="fa-solid fa-check"></i></span>
                    مرا به خاطر بسپار
                </label>
                <a href="{{ url('/forgot-password') }}" class="auth-link">فراموشی رمز؟</a>
            </div>

            {{-- دکمه --}}
            <button type="submit" class="auth-submit" :disabled="loading">
                <template x-if="!loading">
                    <span style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        ورود به حساب
                    </span>
                </template>
                <template x-if="loading">
                    <span style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        در حال ورود...
                    </span>
                </template>
            </button>
        </form>

        <div class="auth-switch">
            حساب ندارید؟
            <a href="{{ url('/register') }}">ثبت‌نام کنید</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function loginForm() {
    return {
        loading: false,
        showPass: false,
        form: { email: '', password: '', remember: false },
        errors: {},

        async submit() {
            this.errors = {};
            if (!this.form.email.trim()) this.errors.email = 'ایمیل الزامی است';
            if (!this.form.password) this.errors.password = 'رمز عبور الزامی است';
            if (Object.keys(this.errors).length) return;

            this.loading = true;
            try {
                const res = await fetch('{{ route('login.post') }}', {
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
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: data.message, type: 'success' }
                    }));
                    setTimeout(() => { window.location.href = data.redirect; }, 600);
                } else if (res.status === 422 && data.errors) {
                    // خطاهای اعتبارسنجی لاراول
                    this.errors = Object.fromEntries(
                        Object.entries(data.errors).map(([k, v]) => [k, Array.isArray(v) ? v[0] : v])
                    );
                } else {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: data.message || 'خطا در ورود', type: 'error' }
                    }));
                }
            } catch (e) {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'خطا در ارتباط با سرور', type: 'error' }
                }));
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
