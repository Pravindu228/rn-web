<!-- =========================================
     FOOTER
========================================= -->

<footer class="main-footer" id="footer">

    <!-- Red Top Line -->
    <div class="footer-red-line"></div>

    <div class="container">

        <div class="row g-5">

            <!-- Company -->
            <div class="col-lg-4 col-md-6">

                <div class="footer-brand">

                    <a href="{{ url('/') }}" class="footer-brand-logo-link mb-3 d-inline-block">
                        <div class="footer-logo-wrapper">
                            <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="RN Enterprises PVT LTD Logo" class="footer-brand-logo">
                        </div>
                    </a>

                    <h2>
                        RN <span>ENTERPRISES</span> PVT LTD
                    </h2>

                    <p>
                        RN Enterprises PVT LTD is committed to providing
                        quality vehicles and reliable automotive solutions
                        with a focus on customer satisfaction and trust.
                    </p>

                </div>

            </div>


            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">

                <h4 class="footer-title">Quick Links</h4>

                <ul class="footer-links">

                    <li>
                        <a href="/">Home</a>
                    </li>

                    <li>
                        <a href="/about">About Us</a>
                    </li>

                    <li>
                        <a href="/cars">Browse Showroom Cars</a>
                    </li>

                    <li>
                        <a href="/import-cars">Personal Import Vehicles</a>
                    </li>

                    <li>
                        <a href="/sell-car">Sell Your Car</a>
                    </li>

                    <li>
                        <a href="/contact">Contact</a>
                    </li>

                </ul>

            </div>


            <!-- Services -->
            <div class="col-lg-3 col-md-6">

                <h4 class="footer-title">Our Services</h4>

                <ul class="footer-links">

                    <li>
                        <a href="#">Vehicle Sales</a>
                    </li>

                    <li>
                        <a href="#">Vehicle Buying</a>
                    </li>

                    <li>
                        <a href="#">Vehicle Consultation</a>
                    </li>

                    <li>
                        <a href="#">Automotive Solutions</a>
                    </li>

                </ul>

            </div>


            <!-- Contact -->
            <div class="col-lg-3 col-md-6">

                <h4 class="footer-title">Contact Us</h4>

                <div class="footer-contact">

                    <p>
                        <strong>PARADUWA,AKURESSA</strong><br>
                        Sri Lanka
                    </p>

                    <p>
                        <strong>Phone</strong><br>
                        +94 77 488 4304 <br>
                        +94 77 254 5144
                    </p>

                    <p>
                        <strong>Email</strong><br>
                        rnenterprisespvtltdofficial@gmail.com
                    </p>

                </div>

            </div>

        </div>


        <!-- Bottom -->
        <div class="footer-bottom">

            <div class="footer-bottom-left d-flex align-items-center">
                <!-- <a href="{{ url('/') }}" class="footer-logo-wrapper me-3" aria-label="RN Enterprises Home">
                    <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="RN Enterprises Logo" class="footer-bottom-logo">
                </a> -->
                <p>
                    © {{ date('Y') }} RN Enterprises PVT LTD.
                    All Rights Reserved.
                </p>
            </div>

            <div class="footer-social">

                <a href="#">
                    Facebook
                </a>

                <a href="#">
                    Instagram
                </a>

                <a href="https://wa.me/94774884304" target="_blank" rel="noopener noreferrer">
                    WhatsApp
                </a>

            </div>

        </div>

    </div>

</footer>