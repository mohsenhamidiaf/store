@extends('layouts.auth')

@section('title', 'ثبت‌نام')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-card" x-data="registerForm()">

        <div class="auth-header">
            <div class="auth-logo">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 class="auth-title">ساخت حساب جدید</h1>
            <p class="auth-subtitle">در چند ثانیه ثبت‌نام کنید و خرید را شروع کنید</p>
        </div>

        <form class="auth-form" @submit.prevent="submit" novalidate>

            {{-- نام --}}
            <div class="auth-field">
                <label>نام و نام خانوادگی <span class="required">*</span></label>
                <div class="auth-input-wrap">
                    <input type="text"
                           x-model="form.name"
                           placeholder="مثلاً احمد رضایی"
                           autocomplete="name"
                           :class="{ 'has-error': errors.name }">
                    <i class="fa-solid fa-user field-icon"></i>
                </div>
                <template x-if="errors.name">
                    <span class="auth-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span x-text="errors.name"></span>
                    </span>
                </template>
            </div>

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

            {{-- شماره تماس --}}
            <div class="auth-field">
                <label>شماره تماس (اختیاری)</label>
                <div class="auth-input-wrap">
                    <input type="tel"
                           x-model="form.phone"
                           placeholder="۰۷۰۰۰۰۰۰۰۰"
                           autocomplete="tel">
                    <i class="fa-solid fa-phone field-icon"></i>
                </div>
            </div>

            {{-- رمز عبور --}}
            <div class="auth-field">
                <label>رمز عبور <span class="required">*</span></label>
                <div class="auth-input-wrap">
                    <input :type="showPass ? 'text' : 'password'"
                           x-model="form.password"
                           placeholder="حداقل ۶ کاراکتر"
                           autocomplete="new-password"
                           @input="checkStrength"
                           :class="{ 'has-error': errors.password }">
                    <i class="fa-solid fa-lock field-icon"></i>
                    <button type="button" class="pass-toggle" @click="showPass = !showPass">
                        <i :class="showPass ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                    </button>
                </div>

                {{-- نشانگر قدرت --}}
                <template x-if="form.password.length > 0">
                    <div class="pass-strength">
                        <div class="pass-strength-bar" :class="strength >= 1 ? strengthClass : ''"></div>
                        <div class="pass-strength-bar" :class="strength >= 2 ? strengthClass : ''"></div>
                        <div class="pass-strength-bar" :class="strength >= 3 ? strengthClass : ''"></div>
                    </div>
                </template>

                <template x-if="errors.password">
                    <span class="auth-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span x-text="errors.password"></span>
                    </span>
                </template>
            </div>

            {{-- تکرار رمز --}}
            <div class="auth-field">
                <label>تکرار رمز عبور <span class="required">*</span></label>
                <div class="auth-input-wrap">
                    <input :type="showPass ? 'text' : 'password'"
                           x-model="form.password_confirmation"
                           placeholder="رمز عبور را دوباره وارد کنید"
                           autocomplete="new-password"
                           :class="{ 'has-error': errors.password_confirmation }">
                    <i class="fa-solid fa-lock field-icon"></i>
                </div>
                <template x-if="errors.password_confirmation">
                    <span class="auth-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span x-text="errors.password_confirmation"></span>
                    </span>
                </template>
            </div>

            {{-- دکمه --}}
            <button type="submit" class="auth-submit" :disabled="loading">
                <template x-if="!loading">
                    <span style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-user-plus"></i>
                        ساخت حساب
                    </span>
                </template>
                <template x-if="loading">
                    <span style="display:inline-flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        در حال ثبت‌نام...
                    </span>
                </template>
            </button>
        </form>

        <div class="auth-switch">
            قبلاً حساب دارید؟
            <a href="{{ url('/login') }}">وارد شوید</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function registerForm() {
    return {
        loading: false,
        showPass: false,
        strength: 0,
        form: { name: '', email: '', phone: '', password: '', password_confirmation: '' },
        errors: {},

        get strengthClass() {
            return this.strength === 1 ? 'weak' : this.strength === 2 ? 'medium' : 'strong';
        },

        checkStrength() {
            const p = this.form.password;
            let s = 0;
            if (p.length >= 6) s++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
            if (/[0-9]/.test(p) && /[^A-Za-z0-9]/.test(p)) s++;
            this.strength = s;
        },

        async submit() {
            this.errors = {};
            if (this.form.name.trim().length < 3) this.errors.name = 'نام باید حداقل ۳ کاراکتر باشد';
            if (!this.form.email.trim()) this.errors.email = 'ایمیل الزامی است';
            else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) this.errors.email = 'فرمت ایمیل صحیح نیست';
            if (this.form.password.length < 6) this.errors.password = 'رمز عبور باید حداقل ۶ کاراکتر باشد';
            if (this.form.password !== this.form.password_confirmation)
                this.errors.password_confirmation = 'تکرار رمز مطابقت ندارد';
            if (Object.keys(this.errors).length) return;

            this.loading = true;
            try {
                const res = await fetch('{{ route('register.post') }}', {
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
                    setTimeout(() => { window.location.href = data.redirect; }, 800);
                } else if (res.status === 422 && data.errors) {
                    this.errors = Object.fromEntries(
                        Object.entries(data.errors).map(([k, v]) => [k, Array.isArray(v) ? v[0] : v])
                    );
                } else {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: data.message || 'خطا در ثبت‌نام', type: 'error' }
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