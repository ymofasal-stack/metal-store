
<footer class="site-footer" dir="rtl">

    <div class="container">

        <div class="row g-5 footer-top">

            {{-- Brand Introduction --}}
            <div class="col-12 col-lg-4">

                <a href="{{ route('home') }}" class="footer-logo">

                    <span class="brand-mark" aria-hidden="true">✦</span>

                    <span class="brand-text">
                        <strong>ستاره</strong>
                        <small>کالای خواب</small>
                    </span>

                </a>

                <p class="footer-tagline">
                    در کالای خواب ستاره، تلاش می‌کنیم با ارائه محصولاتی
                    باکیفیت و متنوع، آرامش و زیبایی را به فضای خانه شما بیاوریم.
                </p>

            </div>


            {{-- Product Categories --}}
            <div class="col-6 col-lg-2">

                <h3 class="footer-links-title">
                    دسته‌بندی محصولات
                </h3>

                <a href="#categories" class="footer-link">
                    فرش و موکت
                </a>

                <a href="#categories" class="footer-link">
                    مبلمان و سرویس خواب
                </a>

                <a href="#categories" class="footer-link">
                    کالای خواب
                </a>

            </div>


            {{-- Customer Guide --}}
            <div class="col-6 col-lg-3">

                <h3 class="footer-links-title">
                    راهنمای مشتریان
                </h3>

                <a href="#about" class="footer-link">
                    درباره ما
                </a>

                <a href="#contact" class="footer-link">
                    تماس با ما
                </a>

                <a href="#" class="footer-link">
                    پرسش‌های متداول
                </a>

                <a href="#" class="footer-link">
                    قوانین و شرایط خرید
                </a>

            </div>


            {{-- Contact --}}
            <div class="col-12 col-lg-3">

                <h3 class="footer-links-title">
                    ارتباط با ما
                </h3>

                <p class="footer-contact-placeholder">
                    اطلاعات تماس فروشگاه به‌زودی در این بخش قرار می‌گیرد.
                </p>

            </div>

        </div>


        {{-- Footer Bottom --}}
        <div class="footer-bottom mt-5 pt-4">

            <span class="footer-copyright">
                © {{ date('Y') }} کالای خواب ستاره
                | تمامی حقوق محفوظ است.
            </span>

        </div>

    </div>

</footer>
