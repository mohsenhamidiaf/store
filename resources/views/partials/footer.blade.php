<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            {{-- Brand --}}
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="logo">
                    <span class="logo-icon">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                    </span>
                    <span class="logo-text">{{ __('navigation.site_name') }}</span>
                </a>

                <p class="footer-about">
                    {{ __('navigation.footer_about') }}
                </p>

                {{-- Social Media --}}
                <div class="footer-social">
                    <a href="#" class="social-btn" aria-label="{{ __('navigation.instagram') }}">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                    </a>

                    <a href="#" class="social-btn" aria-label="{{ __('navigation.telegram') }}">
                        <i class="fa-brands fa-telegram" aria-hidden="true"></i>
                    </a>

                    <a href="#" class="social-btn" aria-label="{{ __('navigation.facebook') }}">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="footer-col">
                <h4>{{ __('navigation.quick_links') }}</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">{{ __('navigation.home') }}</a></li>
                    <li><a href="{{ url('/products') }}">{{ __('navigation.all_products') }}</a></li>
                    <li><a href="{{ url('/about') }}">{{ __('navigation.about') }}</a></li>
                    <li><a href="{{ url('/contact') }}">{{ __('navigation.contact') }}</a></li>
                </ul>
            </div>

            {{-- Customer Service --}}
            <div class="footer-col">
                <h4>{{ __('navigation.customer_service') }}</h4>
                <ul class="footer-links">
                    <li><a href="#">{{ __('navigation.track_order') }}</a></li>
                    <li><a href="#">{{ __('navigation.return_policy') }}</a></li>
                    <li><a href="#">{{ __('navigation.faq') }}</a></li>
                    <li><a href="#">{{ __('navigation.privacy_policy') }}</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="footer-col">
                <h4>{{ __('navigation.contact_us') }}</h4>
                <ul class="footer-links footer-contact">
                    <li>
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>{{ __('navigation.location') }}</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span dir="ltr">{{ app()->getLocale() === 'fa' ? '۰۷۰۰۰۰۰۰۰۰' : '0700000000' }}</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span dir="ltr">info@shop.com</span>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Copyright --}}
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ __('navigation.site_name') }} - {{ __('navigation.copyright') }}</span>
            <span>
                {{ __('navigation.made_with_love') }}
                <i class="fa-solid fa-heart footer-heart" aria-label="{{ __('navigation.love')}}"></i>
                {{ __('navigation.in_afghanistan') }}
            </span>
        </div>
    </div>
</footer>
