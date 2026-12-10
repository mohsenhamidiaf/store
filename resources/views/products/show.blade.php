@extends('layouts.app')

@php 
    $locale = app()->getLocale();
    $name = data_get($product->name, $locale)
        ?: data_get($product->name, 'fa')
        ?: data_get($product->name, 'en');
    
    $shortDescription = data_get($product->short_description, $locale)
        ?: data_get($product->short_description, 'fa')
        ?: data_get($product->short_description, 'en');

    $description = data_get($product->description, $locale)
        ?: data_get($product->description, 'fa')
        ?: data_get($product->description, 'en');

    $category = data_get($product->category->name, $locale)
        ?: data_get($product->category->name, 'fa')
        ?: data_get($product->category->name, 'en');
@endphp

@section('title', $name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products/show.css') }}">
@endpush

@section('content')
<div class="container product-detail-page">

    {{-- Breadcrumb --}}
    <nav class="product-breadcrumb" aria-label="مسیر صفحه">
        <a href="{{ url('/') }}">خانه</a>
        <i class="fa-solid fa-chevron-left fa-xs" aria-hidden="true"></i>

        <a href="{{ url('/products') }}">محصولات</a>

        @if($product->category)
            <i class="fa-solid fa-chevron-left fa-xs" aria-hidden="true"></i>

            <a href="{{ url('/products?' . http_build_query(['category' => $product->category->slug])) }}">
                {{ $category }}
            </a>
        @endif

        <i class="fa-solid fa-chevron-left fa-xs" aria-hidden="true"></i>
        <span aria-current="page">{{ $name }}</span>
    </nav>

    {{-- Product Detail --}}
    <div
        class="product-detail"
        x-data="{
            activeImg: @js($product->main_image ? asset('images/' . $product->main_image) 
            : ($product->images->first() ? asset('images/' . $product->images->first()->path) : '')),
            activeThumb: @js($product->main_image 
                ? asset('images/' . $product->main_image)
                : ($product->images->first() ? asset('images/' . $product->images->first()->path) : '')),
            qty: 1,
            max: {{ max(1, (int) $product->stock) }},

            setQty(value) {
                const number = Number.parseInt(value, 10);
                this.qty = Number.isFinite(number)
                    ? Math.min(this.max, Math.max(1, number))
                    : 1;
            },

            selectImage(url) {
                this.activeImg = url;
                this.activeThumb = url;
            }
        }"
    >

        {{-- Gallery --}}
        <div class="product-gallery">

            <div class="gallery-main">
                @if($product->main_image || $product->images->count())
                    <img
                        :src="activeImg"
                        alt="{{ $name }}"
                        fetchpriority="high"
                    >
                @else
                    <div class="gallery-placeholder">
                        <i class="fa-solid fa-image placeholder-icon" aria-hidden="true"></i>
                        <span>تصویری برای این محصول موجود نیست</span>
                    </div>
                @endif
            </div>

            @if($product->main_image || $product->images->count())
                <div class="gallery-thumbs" aria-label="تصاویر محصول">

                    @if($product->main_image)
                        <button
                            type="button"
                            class="gallery-thumb"
                            :class="{ 'active': activeThumb === @js(asset('images/' . $product->main_image)) }"
                            @click="selectImage(@js(asset('images/' . $product->main_image)))"
                            aria-label="نمایش تصویر اصلی"
                        >
                            <img
                                src="{{ asset('images/' . $product->main_image) }}"
                                alt="تصویر اصلی {{ $name }}"
                                loading="lazy"
                            >
                        </button>
                    @endif

                    @foreach($product->images as $img)
                        <button
                            type="button"
                            class="gallery-thumb"
                            :class="{ 'active': activeThumb === @js(asset('images/' . $img->path)) }"
                            @click="selectImage(@js(asset('images/' . $img->path)))"
                            aria-label="نمایش تصویر دیگر محصول"
                        >
                            <img
                                src="{{ asset('images/' . $img->path) }}"
                                alt="{{ $img->alt ?? $name }}"
                                loading="lazy"
                            >
                        </button>
                    @endforeach

                </div>
            @endif
        </div>

        {{-- Product Information --}}
        <div class="product-info">

            @if($product->category)
                <a
                    href="{{ url('/products?' . http_build_query(['category' => $product->category->slug])) }}"
                    class="product-category"
                >
                    {{ $category }}
                </a>
            @endif

            <h1>{{ $name }}</h1>

            @php
                $reviewsCount = $product->approved_reviews_count
                    ?? $product->approvedReviews->count();
            @endphp

            <div class="product-meta">
                <span>
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    {{ number_format($product->views) }} بازدید
                </span>

                @if($product->sku)
                    <span>
                        <i class="fa-solid fa-barcode" aria-hidden="true"></i>
                        کد محصول: {{ $product->sku }}
                    </span>
                @endif

                @if($reviewsCount > 0)
                    <span>
                        <i class="fa-solid fa-star review-star" aria-hidden="true"></i>
                        {{ number_format($reviewsCount) }} نظر
                    </span>
                @endif
            </div>

            {{-- Price and Stock --}}
            <div class="product-price-box">
                <div class="price">
                    @if($product->has_discount)
                        <span class="price-old">
                            {{ number_format($product->price) }} ؋
                        </span>

                        <span class="price-current price-sale">
                            {{ number_format($product->sale_price) }}
                            <span class="currency">؋</span>
                        </span>
                    @else
                        <span class="price-current">
                            {{ number_format($product->price) }}
                            <span class="currency">؋</span>
                        </span>
                    @endif
                </div>

                @if($product->is_in_stock)
                    <span class="stock-info stock-in">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        موجود
                        <span>({{ number_format($product->stock) }} عدد)</span>
                    </span>
                @else
                    <span class="stock-info stock-out">
                        <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
                        ناموجود
                    </span>
                @endif
            </div>

            @if($shortDescription)
                <p class="product-short-description">
                    {{ $shortDescription }}
                </p>
            @endif

            {{-- Quantity and Add to Cart --}}
            <div class="quantity-row">

                <div class="qty-control" aria-label="تعداد محصول">
                    <button
                        type="button"
                        class="qty-btn"
                        @click="setQty(qty - 1)"
                        :disabled="qty <= 1"
                        aria-label="کاهش تعداد"
                    >
                        <i class="fa-solid fa-minus fa-xs" aria-hidden="true"></i>
                    </button>

                    <input
                        type="number"
                        class="qty-value"
                        :value="qty"
                        @input="qty = $event.target.value"
                        @change="setQty($event.target.value)"
                        @blur="setQty($event.target.value)"
                        min="1"
                        :max="max"
                        inputmode="numeric"
                        aria-label="تعداد مورد نیاز"
                    >

                    <button
                        type="button"
                        class="qty-btn"
                        @click="setQty(qty + 1)"
                        :disabled="qty >= max"
                        aria-label="افزایش تعداد"
                    >
                        <i class="fa-solid fa-plus fa-xs" aria-hidden="true"></i>
                    </button>
                </div>

                <button
                    type="button"
                    class="add-to-cart-btn"
                    @if(!$product->is_in_stock) disabled @endif
                    @click="$store.cart.add({{ $product->id }}, qty)"
                >
                    <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
                    {{ $product->is_in_stock ? 'افزودن به سبد خرید' : 'ناموجود' }}
                </button>
            </div>

            {{-- Store Benefits --}}
            <ul class="product-features-list">
                <li>
                    <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                    <span>ارسال سریع</span>
                </li>
                <li>
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    <span>گارانتی اصالت کالا</span>
                </li>
                <li>
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                    <span>۷ روز بازگشت</span>
                </li>
                <li>
                    <i class="fa-solid fa-headset" aria-hidden="true"></i>
                    <span>پشتیبانی ۲۴/۷</span>
                </li>
            </ul>

        </div>
    </div>

    {{-- Product Description --}}
    @if($description)
        <section class="product-description">
            <h2>
                <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                توضیحات محصول
            </h2>

            <div class="product-description-content">
                {!! nl2br(e($description)) !!}
            </div>
        </section>
    @endif



    
{{-- Product Reviews --}}
<section class="product-reviews">

    <h2>
        <i class="fa-solid fa-comments"></i>
        نظرات مشتریان
    </h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($product->approvedReviews->count() > 0)

        <div class="reviews-list">
            @foreach($product->approvedReviews as $review)
                <article class="review-item">

                    <div class="review-header">
                        <strong>
                            {{ $review->user->name ?? 'کاربر' }}
                        </strong>

                        <span class="review-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star"
                                   style="color: {{ $i <= $review->rating ? '#f59e0b' : '#d1d5db' }}">
                                </i>
                            @endfor
                        </span>
                    </div>

                    @if($review->comment)
                        <p>{{ $review->comment }}</p>
                    @endif

                    <small>
                        {{ $review->created_at->format('Y/m/d') }}
                    </small>

                </article>
            @endforeach
        </div>

    @else
        <p>هنوز نظری برای این محصول ثبت نشده است.</p>
    @endif

    <div class="review-form-wrapper">

        <h3>ثبت نظر شما</h3>


        @auth
            <form
                action="{{ $userReview
                    ? route('profile.reviews.update', $product->slug)
                    : route('profile.reviews.store', $product->slug) }}"
                method="POST"
            >
                @csrf
            
                @if($userReview)
                    @method('PUT')
                @endif
            
                <label>امتیاز شما</label>
                <select name="rating" required>
                    @for($rating = 5; $rating >= 1; $rating--)
                        <option value="{{ $rating }}"
                            @selected(old('rating', $userReview->rating ?? 5) == $rating)>
                            {{ $rating }} ستاره
                        </option>
                    @endfor
                </select>
            
                <label>متن نظر</label>
                <textarea name="comment" rows="4">{{ old('comment', $userReview->comment ?? '') }}</textarea>
            
                <button type="submit">
                    {{ $userReview ? 'ویرایش نظر' : 'ثبت نظر' }}
                </button>
            </form>
        @else
            <p>
                برای ثبت نظر ابتدا
                <a href="{{ route('login') }}">وارد حساب کاربری</a>
                شوید.
            </p>
        @endauth
        

    </div>

</section>



    {{-- Related Products --}}
    @if($related->count() > 0)
        <section class="section related-products">
            <div class="section-head">
                <h2 class="section-title">محصولات مرتبط</h2>

                <a href="{{ url('/products') }}" class="section-link">
                    مشاهده همه
                    <i class="fa-solid fa-chevron-left fa-xs" aria-hidden="true"></i>
                </a>
            </div>

            <div class="product-grid">
                @foreach($related as $rel)
                    @include('partials.product-card', ['product' => $rel])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
