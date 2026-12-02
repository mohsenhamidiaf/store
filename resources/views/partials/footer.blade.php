<footer class="footer">
    <div class="container">
        <div class="footer-grid">

            {{-- Brand --}}
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="logo">
                    <span class="logo-icon">
                        <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                    </span>
                    <span class="logo-text">فروشگاه من</span>
                </a>

                <p class="footer-about">
                    بهترین محصولات با کیفیت و قیمت مناسب. خرید آسان، ارسال سریع و پشتیبانی ۲۴ ساعته.
                </p>

                {{-- Social Media --}}
                <div class="footer-social">
                    <a href="#" class="social-btn" aria-label="اینستاگرام">
                        <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                    </a>

                    <a href="#" class="social-btn" aria-label="تلگرام">
                        <i class="fa-brands fa-telegram" aria-hidden="true"></i>
                    </a>

                    <a href="#" class="social-btn" aria-label="فیسبوک">
                        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="footer-col">
                <h4>دسترسی سریع</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">صفحه اصلی</a></li>
                    <li><a href="{{ url('/products') }}">همه محصولات</a></li>
                    <li><a href="{{ url('/about') }}">درباره ما</a></li>
                    <li><a href="{{ url('/contact') }}">تماس با ما</a></li>
                </ul>
            </div>

            {{-- Customer Service --}}
            <div class="footer-col">
                <h4>خدمات مشتریان</h4>
                <ul class="footer-links">
                    <li><a href="#">پیگیری سفارش</a></li>
                    <li><a href="#">شرایط بازگشت</a></li>
                    <li><a href="#">سوالات متداول</a></li>
                    <li><a href="#">حریم خصوصی</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="footer-col">
                <h4>تماس با ما</h4>
                <ul class="footer-links footer-contact">
                    <li>
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>کابل، افغانستان</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span dir="ltr">۰۷۰۰۰۰۰۰۰۰</span>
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
            <span>© {{ date('Y') }} فروشگاه من — تمامی حقوق محفوظ است.</span>
            <span>
                ساخته شده با
                <i class="fa-solid fa-heart footer-heart" aria-label="عشق"></i>
                در افغانستان
            </span>
        </div>
    </div>
</footer>
