<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'پنل مدیریت')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/product/form.css') }}">

    <script defer src="{{ asset('js/cdn.min.js') }}"></script>
    <script>
        window.__CSRF__ = '{{ csrf_token() }}';
    </script>
    @stack('styles')
    @include('components.alert-popup')

</head>
<body class="admin-body">

    {{-- سایدبار با منوی آکاردئونی --}}
    <aside class="admin-sidebar" id="adminSidebar" x-data="{ 
        openShop: true, 
        openMarketing: false, 
        openUsers: false, 
        openSystem: false 
    }">

        <div class="admin-sidebar-header">
            <div class="admin-sidebar-logo"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <div class="admin-sidebar-title">پنل مدیریت</div>
                <div class="admin-sidebar-subtitle">فروشگاه من</div>
            </div>
        </div>

        <ul class="admin-menu">
            {{-- داشبورد (تکی) --}}
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> داشبورد
                </a>
            </li>

            {{-- گروه ۱: فروشگاه --}}
            <li class="admin-menu-group">
                <button class="admin-menu-btn" @click="openShop = !openShop">
                    <i class="fa-solid fa-store"></i> مدیریت فروشگاه
                    <i class="fa-solid fa-chevron-down admin-menu-arrow" :class="{ 'rotate-180': openShop }"></i>
                </button>
                <ul class="admin-submenu" x-show="openShop" x-collapse>
                    <li>
                        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-box"></i> محصولات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-layer-group"></i> دسته‌بندی‌ها
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-cart-shopping"></i> سفارش‌ها
                            @if(($stats['pending_orders'] ?? 0) > 0)
                                <span class="admin-menu-badge">{{ $stats['pending_orders'] }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-comments"></i>نظرات محصولات 
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-envelope"></i> پیام ها و تماس ها
                        </a>
                    </li>
                </ul>
            </li>

            {{-- گروه ۲: بازاریابی و محتوا --}}
            <li class="admin-menu-group">
                <button class="admin-menu-btn" @click="openMarketing = !openMarketing">
                    <i class="fa-solid fa-bullhorn"></i> بازاریابی
                    <i class="fa-solid fa-chevron-down admin-menu-arrow" :class="{ 'rotate-180': openMarketing }"></i>
                </button>
                <ul class="admin-submenu" x-show="openMarketing" x-collapse>
                    <li>
                        <a href="{{ route('admin.sliders.index') }}" class="{{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-images"></i> اسلایدر صفحه اصلی
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-ticket"></i> کدهای تخفیف
                        </a>
                    </li>
                </ul>
            </li>

            {{-- گروه ۳: کاربران و ارتباطات --}}
            <li class="admin-menu-group">
                <button class="admin-menu-btn" @click="openUsers = !openUsers">
                    <i class="fa-solid fa-users"></i> کاربران
                    <i class="fa-solid fa-chevron-down admin-menu-arrow" :class="{ 'rotate-180': openUsers }"></i>
                </button>
                <ul class="admin-submenu" x-show="openUsers" x-collapse>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-group"></i> لیست کاربران
                        </a>
                    </li>
                    <li>
                        {{-- <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"> --}}
                        <a href="#">
                            <i class="fa-solid fa-envelope"></i> پیام‌های تماس
                            @php $unreadMsg = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                            @if($unreadMsg > 0)
                                <span class="admin-menu-badge">{{ $unreadMsg }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </li>

            {{-- گروه ۴: تنظیمات سیستم --}}
            <li class="admin-menu-group">
                <button class="admin-menu-btn" @click="openSystem = !openSystem">
                    <i class="fa-solid fa-gear"></i> سیستم
                    <i class="fa-solid fa-chevron-down admin-menu-arrow" :class="{ 'rotate-180': openSystem }"></i>
                </button>
                <ul class="admin-submenu" x-show="openSystem" x-collapse>
                    <li>
                        <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-sliders"></i> تنظیمات سایت
                        </a>
                    </li>
                </ul>
            </li>

            {{-- پایین سایدبار --}}
            <div style="margin-top: auto; padding-top: 24px; border-top: 1px solid var(--gray-900); margin-bottom: 20px;">
                <a href="{{ url('/') }}" target="_blank">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> مشاهده سایت
                </a>
                <a href="{{ route('profile.index') }}">
                    <i class="fa-solid fa-user"></i> پروفایل من
                </a>
            </div>
        </ul>
    </aside>

    {{-- Main Content --}}
    <main class="admin-main">
        <header class="admin-topbar">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button class="admin-btn-icon admin-mobile-menu" onclick="toggleSidebar()" style="display: none;">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="admin-topbar-title">@yield('page_title', 'داشبورد')</h1>
            </div>

            <div class="admin-topbar-actions">
                <a href="{{ route('home') }}" class="admin-btn-icon" title="مشاهده سایت">
                    <i class="fa-solid fa-globe"></i>
                </a>
                <div class="admin-profile">
                    <div>
                        <div style="font-size: 13px; font-weight: 700; color: var(--dark);">{{ auth()->user()->name }}</div>
                        <div style="font-size: 11px; color: var(--gray-500);">مدیر سیستم</div>
                    </div>
                    <div class="admin-profile-img"><i class="fa-solid fa-user"></i></div>
                </div>
            </div>
        </header>

        <div class="admin-content">
            @yield('content')
        </div>
    </main>
    
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('open');
        }
    </script>
    @stack('scripts')


</body>
</html>