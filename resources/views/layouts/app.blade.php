<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'فروشگاه من')</title>

    {{-- فونت وزیرمتن --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome 6 (Free) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Alpine --}}
    {{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}

    <link rel="stylesheet" href="{{ asset('css/partials/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partials/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partials/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partials/pagination.css') }}">
    {{-- گلوبال‌ها --}}
    <script>
        window.__CSRF__ = '{{ csrf_token() }}';
        window.__INITIAL_CART_COUNT__ = {{ array_sum(session()->get('cart', [])) }};
    </script>

    @stack('styles')
    <style>
    [x-cloak] {
        display: none !important;
    }
    :root {
        /* رنگ‌های اصلی فروشگاه */
        --primary: #087f5b;
        --primary-hover: #066649;
        --primary-light: #e8f5ef;

        /* رنگ‌های وضعیت */
        --success: #16845b;
        --danger: #dc4545;
        --warning: #b7791f;

        /* رنگ‌های متن */
        --dark: #182923;
        --gray-900: #263831;
        --gray-700: #53645c;
        --gray-600: #728078;
        --gray-500: #8e9a93;

        /* رنگ‌های پس‌زمینه و حاشیه */
        --gray-400: #c4cdc7;
        --gray-300: #dce3de;
        --gray-200: #e9eeea;
        --gray-100: #f5f7f5;
        --white: #ffffff;
        --bg: #fafbf9;

        /* گوشه‌ها */
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        --radius-full: 999px;

        /* سایه‌ها */
        --shadow-sm: 0 2px 8px rgba(24, 41, 35, 0.05);
        --shadow-md: 0 8px 24px rgba(24, 41, 35, 0.08);
        --shadow-lg: 0 16px 40px rgba(24, 41, 35, 0.12);

        /* اندازه محتوای صفحه */
        --container-width: 1280px;

        /* فاصله‌ها */
        --space-1: 4px;
        --space-2: 8px;
        --space-3: 12px;
        --space-4: 16px;
        --space-5: 24px;
        --space-6: 32px;
        --space-7: 48px;
    }

    body {
        background-color: var(--bg);
        color: var(--gray-900);
        margin: 0;
    }

    .container {
        width: min(100% - 32px, var(--container-width));
        margin-inline: auto;
    }

    /* /////////////////////////////////////////////////////// */



    </style>

</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.toast')

    @stack('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/cdn.min.js') }}"></script>
</body>
</html>
