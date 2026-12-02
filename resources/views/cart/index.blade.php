@extends('layouts.app')

@section('title', 'سبد خرید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cart/cart.css') }}">
@endpush

@section('content')
<div class="container cart-page"
     x-data='cartPage(@json($itemsData), @json($couponData), @json($shippingCost))'>

    <nav class="cart-breadcrumb" aria-label="مسیر صفحه">
        <a href="{{ url('/') }}">خانه</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <span>سبد خرید</span>
    </nav>

    <template x-if="items.length === 0">
        <div class="cart-empty">
            <div class="cart-empty-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>

            <h2>سبد خرید شما خالی است</h2>
            <p>
                هنوز محصولی به سبد اضافه نکرده‌اید.
                <br>
                از فروشگاه ما دیدن کنید و محصولات مورد علاقه‌تان را انتخاب کنید.
            </p>

            <a href="{{ url('/products') }}" class="btn btn-primary btn-lg">
                <i class="fa-solid fa-bag-shopping"></i>
                شروع خرید
            </a>
        </div>
    </template>

    <div x-show="items.length > 0" x-cloak>
        <div class="cart-header">
            <h1 class="cart-title">
                <i class="fa-solid fa-cart-shopping"></i>
                سبد خرید
                <span class="cart-title-count" x-text="'(' + count + ' کالا)'"></span>
            </h1>

            <button
                type="button"
                class="cart-clear-btn"
                @click="clearCart"
                :disabled="clearing"
            >
                <i class="fa-solid fa-trash-can"></i>
                خالی کردن سبد
            </button>
        </div>

        <div class="cart-layout">
            <div class="cart-items">
                <template x-for="item in items" :key="item.id">
                    <div class="cart-item" :class="{ 'is-updating': updating[item.id] }">

                        <a :href="'{{ url('/products') }}/' + encodeURIComponent(item.slug)"
                           class="cart-item-image">
                            <template x-if="item.image">
                                <img :src="item.image" :alt="item.name" loading="lazy">
                            </template>

                            <template x-if="!item.image">
                                <i class="fa-solid fa-image placeholder"></i>
                            </template>
                        </a>

                        <div class="cart-item-info">
                            <template x-if="item.category">
                                <div class="cart-item-cat" x-text="item.category"></div>
                            </template>

                            <a :href="'{{ url('/products') }}/' + encodeURIComponent(item.slug)"
                               class="cart-item-name"
                               x-text="item.name"></a>

                            <div class="cart-item-price">
                                قیمت واحد:
                                <b>
                                    <span x-text="formatPrice(item.price)"></span>
                                    ؋
                                </b>
                            </div>
                        </div>

                        <div class="cart-item-side">
                            <div class="qty-control">
                                <button
                                    type="button"
                                    class="qty-btn"
                                    @click="updateQty(item, Number(item.qty) - 1)"
                                    :disabled="Number(item.qty) <= 1 || updating[item.id]"
                                    aria-label="کاهش تعداد"
                                >
                                    <i class="fa-solid fa-minus"></i>
                                </button>

                                <span class="qty-value" x-text="item.qty"></span>

                                <button
                                    type="button"
                                    class="qty-btn"
                                    @click="updateQty(item, Number(item.qty) + 1)"
                                    :disabled="Number(item.qty) >= Number(item.stock) || updating[item.id]"
                                    aria-label="افزایش تعداد"
                                >
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>

                            <div class="cart-item-line-total">
                                <span x-text="formatPrice(Number(item.price) * Number(item.qty))"></span>
                                <span class="currency">؋</span>
                            </div>

                            <button
                                type="button"
                                class="cart-item-remove"
                                @click="removeItem(item)"
                                :disabled="updating[item.id]"
                                aria-label="حذف محصول"
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <aside class="cart-summary">
                <h2 class="cart-summary-title">
                    <i class="fa-solid fa-receipt"></i>
                    خلاصه سفارش
                </h2>

                <div class="summary-row">
                    <span class="label">
                        جمع کالاها (<span x-text="count"></span> عدد)
                    </span>
                    <span class="value">
                        <span x-text="formatPrice(subtotal)"></span> ؋
                    </span>
                </div>

                <div class="summary-row">
                    <span class="label">هزینه ارسال</span>
                    <span class="value">
                        <template x-if="shippingCost > 0">
                            <span>
                                <span x-text="formatPrice(shippingCost)"></span> ؋
                            </span>
                        </template>

                        <template x-if="shippingCost <= 0">
                            <span style="color: var(--success);">رایگان</span>
                        </template>
                    </span>
                </div>

                <template x-if="coupon">
                    <div class="summary-row">
                        <span class="label">
                            تخفیف (<span x-text="coupon.code"></span>)
                        </span>
                        <span class="value discount">
                            − <span x-text="formatPrice(discount)"></span> ؋
                        </span>
                    </div>
                </template>

                <template x-if="!coupon">
                    <form class="coupon-form" @submit.prevent="applyCoupon">
                        <input
                            type="text"
                            class="coupon-input"
                            name="coupon"
                            placeholder="کد تخفیف دارید؟"
                            x-model="couponInput"
                            :disabled="couponLoading"
                        >

                        <button
                            type="submit"
                            class="coupon-btn"
                            :disabled="couponLoading || !couponInput.trim()"
                        >
                            <span x-show="!couponLoading">اعمال</span>
                            <span x-show="couponLoading" x-cloak>
                                <i class="fa-solid fa-spinner fa-spin"></i>
                            </span>
                        </button>
                    </form>
                </template>

                <template x-if="coupon">
                    <div class="coupon-applied">
                        <span>
                            <i class="fa-solid fa-tag"></i>
                            کد «<strong x-text="coupon.code"></strong>» اعمال شد
                        </span>

                        <button
                            type="button"
                            class="coupon-remove"
                            @click="removeCoupon"
                            aria-label="حذف کد تخفیف"
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </template>

                <div class="summary-row total">
                    <span class="label">مبلغ قابل پرداخت</span>
                    <span class="value">
                        <span x-text="formatPrice(total)"></span> ؋
                    </span>
                </div>

                <a href="{{ url('/checkout') }}" class="checkout-btn">
                    <i class="fa-solid fa-lock"></i>
                    ادامه و پرداخت
                </a>

                <a href="{{ url('/products') }}" class="continue-btn">
                    <i class="fa-solid fa-arrow-right"></i>
                    ادامه خرید
                </a>
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/cart/cart.js') }}"></script>
@endpush
