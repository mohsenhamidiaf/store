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
                           @input="phoneChanged"
                           placeholder="۰۷۰۰۰۰۰۰۰۰"
                           autocomplete="tel"
                           :class="{ 'has-error': errors.phone }">
                    <i class="fa-solid fa-phone field-icon"></i>
                </div>

                <div style="margin-top: 10px;">
                    <button type="button"
                            class="auth-submit"
                            style="width:100%;"
                            @click="sendOtp"
                            :disabled="sendingOtp || !form.phone.trim() || phoneVerified">
                        <span x-show="!sendingOtp && !phoneVerified">
                            <i class="fa-solid fa-paper-plane"></i>
                            ارسال کد تأیید
                        </span>

                        <span x-show="sendingOtp">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                            در حال درخواست...
                        </span>

                        <span x-show="phoneVerified">
                            <i class="fa-solid fa-check-circle"></i>
                            شماره تأیید شد
                        </span>
                    </button>
                </div>

                <template x-if="errors.phone">
                    <span class="auth-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span x-text="errors.phone"></span>
                    </span>
                </template>

                {{-- کد تأیید --}}
                <div x-show="otpSent && !phoneVerified"
                     x-cloak
                     style="margin-top: 14px;">

                    <label>کد تأیید شش‌رقمی</label>

                    <div class="auth-input-wrap">
                        <input type="text"
                               x-model="otp"
                               inputmode="numeric"
                               autocomplete="one-time-code"
                               maxlength="6"
                               placeholder="کد تأیید را وارد کنید"
                               :class="{ 'has-error': errors.otp }">
                        <i class="fa-solid fa-shield-halved field-icon"></i>
                    </div>

                    <button type="button"
                            class="auth-submit"
                            style="width:100%; margin-top:10px;"
                            @click="verifyOtp"
                            :disabled="verifyingOtp || otp.length !== 6">
                        <span x-show="!verifyingOtp">
                            <i class="fa-solid fa-check"></i>
                            تأیید شماره
                        </span>

                        <span x-show="verifyingOtp">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                            در حال بررسی...
                        </span>
                    </button>

                    <template x-if="errors.otp">
                        <span class="auth-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span x-text="errors.otp"></span>
                        </span>
                    </template>
                </div>

                <p x-show="phoneVerified"
                   x-cloak
                   style="color:#059669; margin-top:10px;">
                    <i class="fa-solid fa-circle-check"></i>
                    شماره تلفن شما تأیید شده است.
                </p>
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

                    <button type="button"
                            class="pass-toggle"
                            @click="showPass = !showPass">
                        <i :class="showPass ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                    </button>
                </div>

                <template x-if="form.password.length > 0">
                    <div class="pass-strength">
                        <div class="pass-strength-bar"
                             :class="strength >= 1 ? strengthClass : ''"></div>
                        <div class="pass-strength-bar"
                             :class="strength >= 2 ? strengthClass : ''"></div>
                        <div class="pass-strength-bar"
                             :class="strength >= 3 ? strengthClass : ''"></div>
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

            {{-- ساخت حساب --}}
            <button type="submit"
                    class="auth-submit"
                    :disabled="loading || sendingOtp || verifyingOtp">

                <span x-show="!loading">
                    <i class="fa-solid fa-user-plus"></i>
                    ساخت حساب
                </span>

                <span x-show="loading">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    در حال ثبت‌نام...
                </span>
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
        sendingOtp: false,
        verifyingOtp: false,
        showPass: false,
        strength: 0,
        otp: '',
        otpSent: false,
        phoneVerified: false,
        verifiedPhone: '',
        form: {
            name: '',
            email: '',
            phone: '',
            password: '',
            password_confirmation: ''
        },
        errors: {},

        get strengthClass() {
            return this.strength === 1
                ? 'weak'
                : this.strength === 2
                    ? 'medium'
                    : 'strong';
        },

        toast(message, type = 'error') {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: { message, type }
            }));
        },

        phoneChanged() {
            this.phoneVerified = false;
            this.verifiedPhone = '';
            this.otpSent = false;
            this.otp = '';

            delete this.errors.phone;
            delete this.errors.otp;
        },

        checkStrength() {
            const p = this.form.password;
            let s = 0;

            if (p.length >= 6) s++;
            if (/[A-Z]/.test(p) && /[a-z]/.test(p)) s++;
            if (/[0-9]/.test(p) && /[^A-Za-z0-9]/.test(p)) s++;

            this.strength = s;
        },

        async request(url, body) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.__CSRF__
                },
                body: JSON.stringify(body)
            });

            const data = await response.json();

            return { response, data };
        },

        async sendOtp() {
            this.errors.phone = null;
            this.errors.otp = null;

            const phone = this.form.phone.trim();

            if (!phone) {
                this.errors.phone = 'ابتدا شماره تلفن را وارد کنید.';
                return;
            }

            this.sendingOtp = true;

            try {
                const { response, data } = await this.request(
                    '{{ route('otp.send') }}',
                    { phone }
                );

                if (!response.ok || !data.success) {
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([key, value]) => {
                            this.errors[key] = Array.isArray(value) ? value[0] : value;
                        });
                    }

                    this.toast(data.message || 'درخواست کد انجام نشد.');
                    return;
                }

                this.otpSent = true;
                this.phoneVerified = false;
                this.verifiedPhone = '';

                // کد آزمایشی فقط در محیط محلی برگردانده می‌شود.
                if (data.debug_otp) {
                    this.toast(
                        'کد آزمایشی شما: ' + data.debug_otp,
                        'success'
                    );
                } else {
                    this.toast(data.message, 'success');
                }
            } catch (error) {
                this.toast('خطا در ارتباط با سرور.');
            } finally {
                this.sendingOtp = false;
            }
        },

        async verifyOtp() {
            this.errors.otp = null;

            if (this.form.phone.trim() === '') {
                this.errors.phone = 'شماره تلفن را وارد کنید.';
                return;
            }

            this.verifyingOtp = true;

            try {
                const { response, data } = await this.request(
                    '{{ route('otp.verify') }}',
                    {
                        phone: this.form.phone.trim(),
                        otp: this.otp.trim()
                    }
                );

                if (!response.ok || !data.success) {
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([key, value]) => {
                            this.errors[key] = Array.isArray(value) ? value[0] : value;
                        });
                    }

                    this.toast(data.message || 'تأیید شماره انجام نشد.');
                    return;
                }

                this.phoneVerified = true;
                this.verifiedPhone = data.verified_phone;

                this.toast(data.message, 'success');
            } catch (error) {
                this.toast('خطا در ارتباط با سرور.');
            } finally {
                this.verifyingOtp = false;
            }
        },

        async submit() {
            this.errors = {};

            if (this.form.name.trim().length < 3) {
                this.errors.name = 'نام باید حداقل ۳ کاراکتر باشد';
            }

            if (!this.form.email.trim()) {
                this.errors.email = 'ایمیل الزامی است';
            } else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) {
                this.errors.email = 'فرمت ایمیل صحیح نیست';
            }

            if (this.form.phone.trim() !== '') {
                if (
                    !this.phoneVerified ||
                    this.verifiedPhone !== this.form.phone.trim()
                ) {
                    this.errors.phone = 'ابتدا شماره تلفن خود را تأیید کنید.';
                }
            }

            if (this.form.password.length < 6) {
                this.errors.password = 'رمز عبور باید حداقل ۶ کاراکتر باشد';
            }

            if (this.form.password !== this.form.password_confirmation) {
                this.errors.password_confirmation =
                    'تکرار رمز عبور مطابقت ندارد';
            }

            if (Object.keys(this.errors).some(key => this.errors[key])) {
                return;
            }

            this.loading = true;

            try {
                const { response, data } = await this.request(
                    '{{ route('register.post') }}',
                    this.form
                );

                if (response.ok && data.success) {
                    this.toast(data.message, 'success');

                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 800);

                    return;
                }

                if (data.errors) {
                    Object.entries(data.errors).forEach(([key, value]) => {
                        this.errors[key] = Array.isArray(value)
                            ? value[0]
                            : value;
                    });
                }

                this.toast(data.message || 'ثبت‌نام انجام نشد.');
            } catch (error) {
                this.toast('خطا در ارتباط با سرور.');
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
