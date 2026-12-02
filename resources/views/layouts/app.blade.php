<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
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
    <link rel="stylesheet" href="{{ asset('css/layout/app.css') }}">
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
    @include('components.alert-popup')    
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    {{-- {{ $settings->site_name ?? 'فروشگاه من' }}
    {{ $settings->site_phone ?? '070000000000'}} --}}
    {{-- @if(!empty($settings->whatsapp_number)) --}}
    <a href="https://wa.me/0728206552" target="_blank" class="whatsapp-float" aria-label="تماس با واتسپ">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    {{-- @endif --}}

    @include('partials.footer')

    @stack('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/cdn.min.js') }}"></script>


</body>
</html>
