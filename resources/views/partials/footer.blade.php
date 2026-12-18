<footer class="rn-footer" id="footer">
    <div class="container rn-relative">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <a href="{{ url('/') }}" class="rn-footer__brand" aria-label="RN Enterprises PVT LTD – Home">
                    <span class="rn-nav__logo">
                        <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="RN Enterprises PVT LTD Logo">
                    </span>
                    <span class="rn-nav__name">
                        <strong>RN <span>ENTERPRISES</span></strong>
                        <small>PVT LTD · Akuressa</small>
                    </span>
                </a>
                <p class="rn-footer__about">
                    Quality brand new and reconditioned vehicles, direct personal imports from Japan auctions,
                    and honest advice — with customer trust at the heart of every deal.
                </p>
                <div class="rn-socials">
                    <a href="https://wa.me/94774884304" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="tel:+94774884304" aria-label="Call us"><i class="bi bi-telephone"></i></a>
                    <a href="mailto:rnenterprisespvtltdofficial@gmail.com" aria-label="Email us"><i class="bi bi-envelope"></i></a>
                    @foreach(config('seo.social', []) as $social)
                        @php $host = parse_url($social, PHP_URL_HOST) ?: ''; @endphp
                        <a href="{{ $social }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $host }}">
                            <i class="bi {{ str_contains($host, 'facebook') ? 'bi-facebook' : (str_contains($host, 'instagram') ? 'bi-instagram' : (str_contains($host, 'tiktok') ? 'bi-tiktok' : (str_contains($host, 'youtube') ? 'bi-youtube' : 'bi-link-45deg'))) }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h2 class="rn-footer__title">Explore</h2>
                <ul class="rn-footer__links">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/cars') }}">Browse Cars</a></li>
                    <li><a href="{{ url('/import-cars') }}">Personal Imports</a></li>
                    <li><a href="{{ route('happy-customers.index') }}">Happy Customers</a></li>
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h2 class="rn-footer__title">Tools &amp; Services</h2>
                <ul class="rn-footer__links">
                    <li><a href="{{ route('tax-calculator') }}"><i class="bi bi-calculator"></i> Vehicle Tax Calculator</a></li>
                    <li><a href="{{ route('leasing-calculator') }}"><i class="bi bi-bank2"></i> Leasing Calculator</a></li>
                    <li><a href="{{ url('/import-cars') }}"><i class="bi bi-airplane"></i> Japan Auction Import</a></li>
                    <li><a href="{{ url('/sell-car') }}"><i class="bi bi-cash-coin"></i> Sell Your Car</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h2 class="rn-footer__title">Visit the showroom</h2>
                <div class="rn-footer__contact">
                    <div><i class="bi bi-geo-alt-fill"></i><span>Paraduwa, Akuressa<br>Southern Province, Sri Lanka</span></div>
                    <a href="tel:+94774884304"><i class="bi bi-telephone-fill"></i><span>077 488 4304</span></a>
                    <a href="mailto:rnenterprisespvtltdofficial@gmail.com"><i class="bi bi-envelope-fill"></i><span>rnenterprisespvtltdofficial@gmail.com</span></a>
                    <div><i class="bi bi-clock-fill"></i><span>Open daily · 8:30 AM – 6:00 PM</span></div>
                </div>
            </div>
        </div>

        <div class="rn-footer__bottom">
            <span>© {{ date('Y') }} RN Enterprises PVT LTD. All rights reserved.</span>
            <span><a href="{{ route('sitemap') }}">Sitemap</a> · Made with care in Sri Lanka</span>
        </div>
    </div>
    <div class="rn-footer__wordmark" aria-hidden="true">RN ENTERPRISES</div>
</footer>
