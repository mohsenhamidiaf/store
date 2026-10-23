@extends('layouts.app')

@section('title', 'تسویه حساب')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout/index.css') }}">
@endpush

@section('content')
<div class="container checkout-page" x-data="checkoutPage()">

    {{-- Breadcrumb --}}
    <nav style="display:flex; align-items:center; gap:8px; padding:20px 0 0; font-size:13px; color:var(--gray-500); flex-wrap:wrap;">
        <a href="{{ url('/') }}" style="color:var(--gray-600);">خانه</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <a href="{{ url('/cart') }}" style="color:var(--gray-600);">سبد خرید</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <span>تسویه حساب</span>
    </nav>

    {{-- Steps --}}
    <div class="checkout-steps">
        <div class="step-item done">
            <span class="step-num"><i class="fa-solid fa-check"></i></span>
            سبد خرید
        </div>
        <div class="step-divider"></div>
        <div class="step-item active">
            <span class="step-num">۲</span>
            اطلاعات و پرداخت
        </div>
        <div class="step-divider"></div>
        <div class="step-item">
            <span class="step-num">۳</span>
            تکمیل سفارش
        </div>
    </div>

    <form @submit.prevent="submitOrder" novalidate>
        <div class="checkout-layout">

            {{-- ================== فرم‌ها ================== --}}
            <div>

                {{-- اطلاعات گیرنده --}}
                <div class="checkout-card">
                    <h2 class="checkout-card-title">
                        <i class="fa-solid fa-user"></i>
                        اطلاعات گیرنده
                    </h2>

                    <div class="form-grid">
                        <div class="form-field">
                            <label>نام و نام خانوادگی <span class="required">*</span></label>
                            <input type="text"
                                   x-model="form.receiver_name"
                                   placeholder="مثلاً احمد رضایی"
                                   :class="{ 'has-error': errors.receiver_name }">
                            <template x-if="errors.receiver_name">
                                <span class="error"><i class="fa-solid fa-circle-exclamation"></i> <span x-text="errors.receiver_name"></span></span>
                            </template>
                        </div>

                        <div class="form-field">
                            <label>شماره تماس <span class="required">*</span></label>
                            <input type="tel"
                                   x-model="form.receiver_phone"
                                   placeholder="۰۷۰۰۰۰۰۰۰۰"
                                   :class="{ 'has-error': errors.receiver_phone }">
                            <template x-if="errors.receiver_phone">
                                <span class="error"><i class="fa-solid fa-circle-exclamation"></i> <span x-text="errors.receiver_phone"></span></span>
                            </template>
                        </div>

                        <div class="form-field">
                            <label>ولایت <span class="required">*</span></label>
                            <select x-model="form.province" :class="{ 'has-error': errors.province }">
                                <option value="">انتخاب کنید</option>
                                <option value="کابل">کابل</option>
                                <option value="هرات">هرات</option>
                                <option value="بلخ">بلخ</option>
                                <option value="قندهار">قندهار</option>
                                <option value="ننگرهار">ننگرهار</option>
                                <option value="کندز">کندز</option>
                                <option value="تخار">تخار</option>
                                <option value="بغلان">بغلان</option>
                                <option value="غزنی">غزنی</option>
                                <option value="بادغیس">بادغیس</option>
                                <option value="بامیان">بامیان</option>
                                <option value="پروان">پروان</option>
                                <option value="پکتیا">پکتیا</option>
                                <option value="پکتیکا">پکتیکا</option>
                                <option value="سمنگان">سمنگان</option>
                                <option value="سرپل">سرپل</option>
                                <option value="فراه">فراه</option>
                                <option value="فاریاب">فاریاب</option>
                                <option value="لغمان">لغمان</option>
                                <option value="لوگر">لوگر</option>
                                <option value="میدان وردک">میدان وردک</option>
                                <option value="نیمروز">نیمروز</option>
                                <option value="نورستان">نورستان</option>
                                <option value="هلمند">هلمند</option>
                                <option value="جوزجان">جوزجان</option>
                                <option value="ارزگان">ارزگان</option>
                                <option value="زابل">زابل</option>
                                <option value="کنر">کنر</option>
                                <option value="کاپیسا">کاپیسا</option>
                                <option value="خوست">خوست</option>
                                <option value="دایکندی">دایکندی</option>
                                <option value="بدخشان">بدخشان</option>
                                <option value="غور">غور</option>
                                <option value="پنجشیر">پنجشیر</option>
                            </select>
                            <template x-if="errors.province">
                                <span class="error"><i class="fa-solid fa-circle-exclamation"></i> <span x-text="errors.province"></span></span>
                            </template>
                        </div>

                        <div class="form-field">
                            <label>شهر / ولسوالی <span class="required">*</span></label>
                            <input type="text"
                                   x-model="form.city"
                                   placeholder="مثلاً ناحیه ۴"
                                   :class="{ 'has-error': errors.city }">
                            <template x-if="errors.city">
                                <span class="error"><i class="fa-solid fa-circle-exclamation"></i> <span x-text="errors.city"></span></span>
                            </template>
                        </div>

                        <div class="form-field full">
                            <label>آدرس دقیق <span class="required">*</span></label>
                            <textarea x-model="form.address"
                                      placeholder="خیابان، کوچه، شماره خانه، نشانی دقیق..."
                                      :class="{ 'has-error': errors.address }"></textarea>
                            <template x-if="errors.address">
                                <span class="error"><i class="fa-solid fa-circle-exclamation"></i> <span x-text="errors.address"></span></span>
                            </template>
                        </div>

                        <div class="form-field full">
                            <label>توضیحات (اختیاری)</label>
                            <textarea x-model="form.note"
                                      placeholder="توضیحی برای سفارش، مثلاً زمان مناسب تحویل..."
                                      style="min-height: 70px;"></textarea>
                        </div>
                    </div>
                </div>

                {{-- روش پرداخت --}}
                <div class="checkout-card">
                    <h2 class="checkout-card-title">
                        <i class="fa-solid fa-credit-card"></i>
                        روش پرداخت
                    </h2>

                    <div class="payment-options">
                        <label class="payment-option" :class="{ selected: form.payment_method === 'online' }">
                            <input type="radio" name="payment_method" value="online" x-model="form.payment_method">
                            <span class="payment-radio"></span>
                            <span class="payment-icon"><i class="fa-solid fa-credit-card"></i></span>
                            <div class="payment-text">
                                <div class="payment-title">پرداخت آنلاین</div>
                                <div class="payment-desc">پرداخت با کارت بانکی از طریق درگاه امن</div>
                            </div>
                        </label>

                        <label class="payment-option" :class="{ selected: form.payment_method === 'cod' }">
                            <input type="radio" name="payment_method" value="cod" x-model="form.payment_method">
                            <span class="payment-radio"></span>
                            <span class="payment-icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                            <div class="payment-text">
                                <div class="payment-title">پرداخت در محل</div>
                                <div class="payment-desc">پرداخت نقدی هنگام تحویل سفارش</div>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            {{-- ================== خلاصه سفارش ================== --}}
            <aside class="order-summary">
                <div class="checkout-card">
                    <h2 class="checkout-card-title">
                        <i class="fa-solid fa-receipt"></i>
                        خلاصه سفارش
                    </h2>

                    {{-- اقلام --}}
                    <div class="summary-items">
                        @foreach($items as $item)
                            <div class="summary-item">
                                <div class="summary-item-img">
                                    @if($item['product']->main_image)
                                        <img src="{{ asset('storage/' . $item['product']->main_image) }}" alt="">
                                    @else
                                        <i class="fa-solid fa-image"></i>
                                    @endif
                                </div>
                                <div class="summary-item-info">
                                    <div class="summary-item-name">{{ $item['product']->name }}</div>
                                    <div class="summary-item-qty">{{ $item['qty'] }} × {{ number_format($item['price']) }} ؋</div>
                                </div>
                                <div class="summary-item-price">{{ number_format($item['line_total']) }} ؋</div>
                            </div>
                        @endforeach
                    </div>

                    {{-- جمع --}}
                    <div class="summary-row">
                        <span class="label">جمع کالاها</span>
                        <span class="value">{{ number_format($subtotal) }} ؋</span>
                    </div>

                    <div class="summary-row">
                        <span class="label">هزینه ارسال</span>
                        <span class="value">
                            @if($shippingCost > 0)
                                {{ number_format($shippingCost) }} ؋
                            @else
                                <span style="color: var(--success);">رایگان</span>
                            @endif
                        </span>
                    </div>

                    @if($discount > 0 && $couponData)
                        <div class="summary-row">
                            <span class="label">تخفیف ({{ $couponData['code'] }})</span>
                            <span class="value discount">− {{ number_format($discount) }} ؋</span>
                        </div>
                    @endif

                    <div class="summary-row total">
                        <span class="label">مبلغ قابل پرداخت</span>
                        <span class="value">{{ number_format($total) }} ؋</span>
                    </div>

                    <button type="submit" class="submit-order-btn" :disabled="loading">
                        <template x-if="!loading">
                            <span style="display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-shield-halved"></i>
                                ثبت نهایی سفارش
                            </span>
                        </template>
                        <template x-if="loading">
                            <span style="display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-spinner fa-spin"></i>
                                در حال ثبت...
                            </span>
                        </template>
                    </button>

                    <a href="{{ url('/cart') }}" style="display:flex; align-items:center; justify-content:center; gap:6px; margin-top:10px; font-size:13px; color:var(--gray-600); padding:10px;">
                        <i class="fa-solid fa-arrow-right"></i>
                        بازگشت به سبد خرید
                    </a>
                </div>
            </aside>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function checkoutPage() {
    return {
        loading: false,
        form: {
            receiver_name:  @js($defaultAddress->receiver_name ?? (auth()->user()->name ?? '')),
            receiver_phone: @js($defaultAddress->receiver_phone ?? (auth()->user()->phone ?? '')),
            province:       @js($defaultAddress->province ?? ''),
            city:           @js($defaultAddress->city ?? ''),
            address:        @js($defaultAddress->address ?? ''),
            note:           '',
            payment_method: 'online',
        },
        errors: {},

        validate() {
            this.errors = {};
            if (!this.form.receiver_name.trim()) this.errors.receiver_name = 'نام گیرنده الزامی است';
            if (!this.form.receiver_phone.trim()) {
                this.errors.receiver_phone = 'شماره تماس الزامی است';
            } else if (!/^[0-9+\-\s]{7,15}$/.test(this.form.receiver_phone)) {
                this.errors.receiver_phone = 'شماره تماس نامعتبر است';
            }
            if (!this.form.province) this.errors.province = 'ولایت را انتخاب کنید';
            if (!this.form.city.trim()) this.errors.city = 'شهر / ولسوالی الزامی است';
            if (this.form.address.trim().length < 10) this.errors.address = 'آدرس باید حداقل ۱۰ کاراکتر باشد';

            return Object.keys(this.errors).length === 0;
        },

        async submitOrder() {
            if (!this.validate()) {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'لطفاً خطاهای فرم را برطرف کنید', type: 'error' }
                }));
                // اسکرول به اولین خطا
                const firstError = document.querySelector('.has-error');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            this.loading = true;
            try {
                const res = await fetch('{{ route('checkout.store') }}', {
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
                    Alpine.store('cart').count = 0;
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: data.message, type: 'success' }
                    }));
                    setTimeout(() => { window.location.href = data.redirect; }, 800);
                } else {
                    if (data.errors) this.errors = Object.fromEntries(
                        Object.entries(data.errors).map(([k, v]) => [k, Array.isArray(v) ? v[0] : v])
                    );
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: data.message || 'خطا در ثبت سفارش', type: 'error' }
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