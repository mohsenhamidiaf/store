@extends('layouts.app')

@section('title', ($settings->site_name ?? 'فروشگاه من') . ' | ' . __('home.online_shopping'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
<div class="container">

    {{-- ============ Hero ============ --}}
   
    {{-- ============ اسلایدر (Hero) ============ --}}
    @if($sliders->count() > 0)
    <section class="hero-slider-container" x-data="{ activeSlide: 0, total: {{ $sliders->count() }} }" 
             x-init="setInterval(() => { activeSlide = (activeSlide + 1) % total }, 5000)">
        
        @foreach($sliders as $index => $slider)
        @php
        $locale = app()->getLocale();
        $title  = data_get($slider->title, $locale)
            ?: data_get($slider->title, 'fa')
            ?: data_get($slider->title, 'en');

        $subtitle = data_get($slider->subtitle, $locale)
            ?: data_get($slider->subtitle, 'fa')
            ?: data_get($slider->subtitle, 'en');

        $buttonText = data_get($slider->button_text, $locale)
            ?: data_get($slider->button_text, 'fa')
            ?: data_get($slider->button_text, 'en');
        @endphp

            <div class="hero-slide" 
                 x-show="activeSlide === {{ $index }}" 
                 x-transition:enter="fade-enter" 
                 x-transition:enter-start="fade-enter-start" 
                 x-transition:enter-end="fade-enter-end" 
                 x-transition:leave="fade-leave" 
                 x-transition:leave-start="fade-leave-start" 
                 x-transition:leave-end="fade-leave-end"
                 style="background-image: url('{{ asset('images/' . $slider->image) }}');">
                 
                <div class="hero-overlay"></div>
                
                <div class="container" style="position: relative; z-index: 2;">
                    <div class="hero-content">
                        @if($title)
                            <h1>{{ $title }}</h1>
                        @endif
                        @if($subtitle)
                            <p>{{ $subtitle }}</p>
                        @endif
                        @if($buttonText && $slider->link)
                            <div class="hero-btns">
                                <a href="{{ url($slider->link) }}" class="btn btn-primary btn-lg">
                                    {{ $buttonText }}
                                    <i class="fa-solid fa-arrow-left fa-xs"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        
        {{-- دکمه‌های ناوبری اسلایدر --}}
        @if($sliders->count() > 1)
            <div class="slider-dots">
                @foreach($sliders as $index => $slider)
                    <button @click="activeSlide = {{ $index }}" :class="{ 'active': activeSlide === {{ $index }} }"></button>
                @endforeach
            </div>
        @endif
    </section>
    @else
        {{-- اگر اسلایدری ثبت نشده بود، همان بنر قدیمی نمایش داده شود --}}
        <section class="hero">
            <div class="hero-content">
                <span class="hero-tag">✨ {{ __('home.special_offer') }}</span>
                <h1>{{ __('home.easy_shopping') }}</h1>
                <p>{{ __('home.hero_description') }}</p>
            </div>
        </section>
    @endif

    {{-- <section class="hero">
        <div class="hero-content">
            <span class="hero-tag">✨ پیشنهاد ویژه این هفته</span>
            <h1>خرید آسان، ارسال سریع</h1>
            <p>بهترین محصولات با کیفیت اورجینال و قیمت مناسب. همین حالا خرید خود را شروع کنید.</p>
            <div class="hero-btns">
                <a href="{{ url('/products') }}" class="btn btn-primary btn-lg">
                    مشاهده محصولات
                    <i class="fa-solid fa-arrow-left fa-xs"></i>
                </a>
                <a href="{{ url('/products?featured=1') }}" class="btn btn-outline btn-lg">تخفیف‌ها</a>
            </div>
        </div>
    </section> --}}

    {{-- ============ محصولات ویژه (اول!) ============ --}}
    @if($featuredProducts->count() > 0)
    <section class="section">
        <div class="section-head">
            <h2 class="section-title">{{ __('home.featured_products') }}</h2>
            <a href="{{ LaravelLocalization::localizeUrl(url('/products?featured=1')) }}" class="section-link">
                {{ __('home.view_all') }}
                <i class="fa-solid fa-chevron-left fa-xs"></i>
            </a>
        </div>
        <div class="product-grid">
            @foreach($featuredProducts->take(8) as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
    @endif

    {{-- ============ دسته‌بندی‌ها (۲×۲ کوچک) ============ --}}
    @if($categories->count() > 0)
    <section class="section">
        <div class="section-head">
            <h2 class="section-title">{{ __('home.categories') }}</h2>
            <a href="{{ LaravelLocalization::localizeUrl(url('/products')) }}" class="section-link">
                {{ __('home.view_all')}}
                <i class="fa-solid fa-chevron-left fa-xs"></i>
            </a>
        </div>
        <div class="category-grid">
            @foreach($categories->take(4) as $cat)
                @php
                    $n = mb_strtolower($cat->name);
                    $map = [
                        'موبایل'   => 'mobile-screen-button',
                        'گوشی'     => 'mobile-screen-button',
                        'تبلت'     => 'tablet-screen-button',
                        'لپ'       => 'laptop',
                        'کامپیوتر' => 'desktop',
                        'مانیتور'  => 'display',
                        'هدفون'    => 'headphones',
                        'اسپیکر'   => 'volume-high',
                        'صوتی'     => 'headphones',
                        'تلویزیون' => 'tv',
                        'خانگی'    => 'house',
                        'یخچال'    => 'snowflake',
                        'پوشاک'    => 'shirt',
                        'لباس'     => 'shirt',
                        'کتاب'     => 'book',
                        'بازی'     => 'gamepad',
                        'ساعت'     => 'clock',
                        'زیبایی'   => 'wand-magic-sparkles',
                        'هدیه'     => 'gift',
                    ];
                    $icon = 'box-open';
                    foreach ($map as $kw => $ic) {
                        if (str_contains($n, $kw)) { $icon = $ic; break; }
                    }
                @endphp
                <a href="{{ LaravelLocalization::localizeUrl(url('/products?category=' . $cat->slug)) }}" class="category-card">
                    <span class="category-icon">
                        <i class="fa-solid fa-{{ $icon }}"></i>
                    </span>
                    <div class="category-name">{{ $cat->name }}</div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ============ ویژگی‌ها ============ --}}
    <section class="features">
        <div class="feature">
            <div class="feature-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <div>
                <div class="feature-title">{{ __('home.fast_delivery') }}</div>
                <div class="feature-desc">{{ __('home.delivery_description')}}</div>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <div class="feature-title">{{ __('home.secure_payment') }}</div>
                <div class="feature-desc">{{ __('home.secure_description') }}</div>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
            <div>
                <div class="feature-title">{{ __('home.support') }}</div>
                <div class="feature-desc">{{ __('home.support_description') }}</div>
            </div>
        </div>

        <div class="feature">
            <div class="feature-icon"><i class="fa-solid fa-rotate-left"></i></div>
            <div>
                <div class="feature-title">{{ __('home.refund') }}</div>
                <div class="feature-desc">{{ __('home.refund_description') }}</div>
            </div>
        </div>
    </section>

    {{-- ============ بنرهای تبلیغاتی ============ --}}
    <section class="promo-grid">
        <div class="promo promo-1">
            <h3>{{ __('home.amazing_discounts') }}</h3>
            <p>{{ __('home.discount_description')}}</p>
            <a href="{{ LaravelLocalization::localizeUrl(url('/products?featured=1')) }}" class="btn">
                <i class="fa-solid fa-tags"></i> {{ __('home.see') }}
            </a>
        </div>
        <div class="promo promo-2">
            <h3>{{ __('home.free_delivery') }}</h3>
            <p>{{ __('home.free_delivery_description') }}</p>
            <a href="{{ LaravelLocalization::localizeUrl(url('/products')) }}" class="btn">
                <i class="fa-solid fa-truck-fast"></i> {{ __('home.shop_now') }}
            </a>
        </div>
    </section>

    {{-- ============ جدیدترین محصولات ============ --}}
    @if($newProducts->count() > 0)
    <section class="section">
        <div class="section-head">
            <h2 class="section-title">{{ __('home.newest_products') }}</h2>
            <a href="{{ LaravelLocalization::localizeUrl(url('/products')) }}" class="section-link">
                {{ __('home.see_all') }}
                <i class="fa-solid fa-chevron-left fa-xs"></i>
            </a>
        </div>
        <div class="product-grid">
            @foreach($newProducts->take(4) as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
    @endif

    {{-- ============ خبرنامه ============ --}}
    <section class="newsletter">
        <div class="newsletter-text">
            <h2>{{ __('home.newsletter_title') }}</h2>
            <p>{{ __('home.newsletter_description') }}</p>
        </div>
        <form class="newsletter-form" onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('toast', {detail:{message: {{ __('home.email_registered')}},type:'success'}})); this.reset();">
            <input type="email" placeholder="{{ __('home.email_placeholder') }}" required>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane"></i> {{ __('home.subscribe') }}
            </button>
        </form>
    </section>

</div>
@endsection
