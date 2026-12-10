{{-- Topbar --}}
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-start">
            <span class="icon-inline">
                <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
                <a href="tel:0700000000" dir="ltr">{{ __('navigation.phone_number') }}</a>
            </span>

            <span class="topbar-divider hide-mobile" aria-hidden="true">|</span>

            <span class="hide-mobile icon-inline">
                <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                {{ __('navigation.free_shipping') }}
            </span>
        </div>

        <div class="topbar-end">
            <span class="icon-inline">
                <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
                {{ __('navigation.currency_info') }}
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
            aria-label="{{ __('navigation.toggle_menu') }}"
        >
            <i
                class="fa-solid"
                :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"
                aria-hidden="true"
            ></i>
        </button>

        {{-- لوگو --}}
        <a href="{{ LaravelLocalization::localizeUrl(url('/')) }}" class="logo" aria-label="{{ __('navigation.home') }}">
            <span class="logo-icon">
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            </span>
            <span class="logo-text">{{ __('navigation.site_name') }}</span>
        </a>

        {{-- جستجوی محصولات --}}
        <form
            action="{{ LaravelLocalization::localizeUrl(url('/products')) }}"
            method="GET"
            class="search-form"
            role="search"
        >
            <label for="header-search" class="sr-only">
                {{ __('navigation.search_products') }}
            </label>

            <input
                id="header-search"
                type="search"
                name="q"
                placeholder="{{ __('navigation.search_placeholder') }}"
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
                <a href="{{ LaravelLocalization::localizeUrl(url('/profile')) }}" class="action-btn">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <span class="action-label">
                        {{ auth()->user()->name }}
                    </span>
                </a>
            @else
                <a href="{{ LaravelLocalization::localizeUrl(url('/login')) }}" class="action-btn">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <span class="action-label">{{ __('navigation.login') }}</span>
                </a>
            @endauth

            <a
                href="{{ LaravelLocalization::localizeUrl(url('/cart')) }}"
                class="action-btn cart-btn"
                aria-label="{{ __('navigation.cart') }}"
            >
                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>

                <span
                    class="cart-count"
                    x-show="$store.cart.count > 0"
                    x-text="$store.cart.count"
                    x-cloak
                    aria-live="polite"
                ></span>

                <span class="action-label">{{ __('navigation.cart') }}</span>
            </a>
        </div>
    </div>

    {{-- ناوبری دسکتاپ --}}
    <nav class="nav" aria-label="ناوبری اصلی">
        <div class="container nav-inner">
            <a href="{{ LaravelLocalization::localizeUrl(url('/')) }}" class="nav-link"
               @if(request()->is('/')) aria-current="page" @endif>
                {{ __('navigation.home') }}
            </a>

            <a href="{{ LaravelLocalization::localizeUrl(url('/products')) }}" class="nav-link">
                {{ __('navigation.all_products') }}
            </a>

            <a href="{{ LaravelLocalization::localizeUrl(url('/products?featured=1')) }}" class="nav-link">
                {{ __('navigation.featured') }}
            </a>

            <a href="{{ LaravelLocalization::localizeUrl(url('/about')) }}" class="nav-link">
                {{ __('navigation.about') }}
            </a>

            <a href="{{ LaravelLocalization::localizeUrl(url('/contact')) }}" class="nav-link">
                {{ __('navigation.contact') }}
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
        <a href="{{ LaravelLocalization::localizeUrl(url('/')) }}" @click="mobileMenu = false">
           {{ __('navigation.home') }}
        </a>

        <a href="{{ LaravelLocalization::localizeUrl(url('/products')) }}" @click="mobileMenu = false">
            {{ __('navigation.all_products') }}
        </a>

        <a href="{{ LaravelLocalization::localizeUrl(url('/products?featured=1')) }}" @click="mobileMenu = false">
            {{ __('navigation.featured') }}
        </a>

        <a href="{{ LaravelLocalization::localizeUrl(url('/about')) }}" @click="mobileMenu = false">
            {{ __('navigation.about') }}
        </a>

        <a href="{{ LaravelLocalization::localizeUrl(url('/contact')) }}" @click="mobileMenu = false">
            {{ __('navigation.contact') }}
        </a>
    </nav>
</header>
