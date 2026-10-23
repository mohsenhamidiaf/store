{{-- Topbar --}}
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-start">
            <span class="icon-inline">
                <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
                <a href="tel:0700000000" dir="ltr">۰۷۰۰۰۰۰۰۰۰</a>
            </span>

            <span class="topbar-divider hide-mobile" aria-hidden="true">|</span>

            <span class="hide-mobile icon-inline">
                <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                ارسال رایگان برای خرید بالای ۵٬۰۰۰ افغانی
            </span>
        </div>

        <div class="topbar-end">
            <span class="icon-inline">
                <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
                قیمت‌ها به افغانی (؋)
            </span>
        </div>
    </div>
</div>

{{-- Header --}}
<header class="header" x-data="{ mobileMenu: false }">
    <div class="container header-inner">

        {{-- دکمه منوی موبایل --}}
        <button
            type="button"
            class="menu-toggle"
            @click="mobileMenu = !mobileMenu"
            :aria-expanded="mobileMenu.toString()"
            aria-controls="mobile-navigation"
            aria-label="باز و بسته کردن منو"
        >
            <i
                class="fa-solid"
                :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"
                aria-hidden="true"
            ></i>
        </button>

        {{-- لوگو --}}
        <a href="{{ url('/') }}" class="logo" aria-label="صفحه اصلی فروشگاه">
            <span class="logo-icon">
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            </span>
            <span class="logo-text">فروشگاه من</span>
        </a>

        {{-- جستجوی محصولات --}}
        <form
            action="{{ url('/products') }}"
            method="GET"
            class="search-form"
            role="search"
        >
            <label for="header-search" class="sr-only">
                جستجوی محصولات
            </label>

            <input
                id="header-search"
                type="search"
                name="q"
                placeholder="چه چیزی نیاز دارید؟"
                class="search-input"
                value="{{ request('q') }}"
                autocomplete="off"
            >

            <button
                type="submit"
                class="search-btn"
                aria-label="جستجوی محصولات"
            >
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
        </form>

        {{-- اکشن‌ها --}}
        <div class="header-actions">

            @auth
                <a href="{{ url('/profile') }}" class="action-btn">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <span class="action-label">
                        {{ auth()->user()->name }}
                    </span>
                </a>
            @else
                <a href="{{ url('/login') }}" class="action-btn">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <span class="action-label">ورود</span>
                </a>
            @endauth

            <a
                href="{{ url('/cart') }}"
                class="action-btn cart-btn"
                aria-label="سبد خرید"
            >
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>

                <span
                    class="cart-count"
                    x-show="$store.cart.count > 0"
                    x-text="$store.cart.count"
                    x-cloak
                    aria-live="polite"
                ></span>

                <span class="action-label">سبد خرید</span>
            </a>
        </div>
    </div>

    {{-- ناوبری دسکتاپ --}}
    <nav class="nav" aria-label="ناوبری اصلی">
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="nav-link"
               @if(request()->is('/')) aria-current="page" @endif>
                صفحه اصلی
            </a>

            <a href="{{ url('/products') }}" class="nav-link">
                همه محصولات
            </a>

            <a href="{{ url('/products?featured=1') }}" class="nav-link">
                پیشنهاد ویژه
            </a>

            <a href="{{ url('/about') }}" class="nav-link">
                درباره ما
            </a>

            <a href="{{ url('/contact') }}" class="nav-link">
                تماس با ما
            </a>
        </div>
    </nav>

    {{-- منوی موبایل --}}
    <nav
        id="mobile-navigation"
        class="mobile-menu"
        aria-label="ناوبری موبایل"
        x-show="mobileMenu"
        x-transition
        @click.outside="mobileMenu = false"
        @keydown.escape.window="mobileMenu = false"
        x-cloak
    >
        <a href="{{ url('/') }}" @click="mobileMenu = false">
            صفحه اصلی
        </a>

        <a href="{{ url('/products') }}" @click="mobileMenu = false">
            همه محصولات
        </a>

        <a href="{{ url('/products?featured=1') }}" @click="mobileMenu = false">
            پیشنهاد ویژه
        </a>

        <a href="{{ url('/about') }}" @click="mobileMenu = false">
            درباره ما
        </a>

        <a href="{{ url('/contact') }}" @click="mobileMenu = false">
            تماس با ما
        </a>
    </nav>
</header>
