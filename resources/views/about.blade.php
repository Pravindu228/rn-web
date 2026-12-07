@extends('layout')

@section('title', 'About RN Enterprises PVT LTD | Trusted Vehicle Dealer in Akuressa, Sri Lanka')
@section('meta_description', 'Learn about RN Enterprises PVT LTD – a trusted vehicle sales and import company in Paraduwa, Akuressa, Sri Lanka, offering quality brand new and reconditioned cars and Japan auction imports.')

@section('content')

<!-- =========================================
     ABOUT HERO
========================================= -->

<section class="about-hero">

    <div class="container">

        <div class="about-hero-content">

            <span class="about-label">ABOUT RN ENTERPRISES</span>

            <h1>
                Driven By Trust.<br>
                <span>Built For Your Journey.</span>
            </h1>

            <p>
                RN Enterprises PVT LTD is committed to providing
                quality vehicles and reliable automotive solutions
                while creating a trusted experience for every customer.
            </p>

        </div>

    </div>

</section>


<!-- =========================================
     ABOUT US
========================================= -->

<section class="about-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <div class="about-image-box">

                    <img src="{{ asset('images/car1.png') }}"
                         alt="RN Enterprises">

                    <div class="about-image-overlay"></div>

                </div>

            </div>


            <div class="col-lg-6">

                <span class="section-label">WHO WE ARE</span>

                <h2 class="about-heading">
                    Your Trusted Partner
                    <span>In Automotive Solutions</span>
                </h2>

                <p class="about-text">
                    RN Enterprises PVT LTD is a growing automotive
                    business focused on connecting customers with
                    quality vehicles and dependable automotive services.
                </p>

                <p class="about-text">
                    We believe that purchasing a vehicle should be
                    simple, transparent and reliable. Our team works
                    to provide customers with a convenient platform
                    where they can explore vehicles and make informed
                    decisions.
                </p>

                <p class="about-text">
                    Our commitment is built around customer satisfaction,
                    quality and long-term relationships.
                </p>

                <a href="{{ url('/browse-cars') }}"
                   class="about-btn">
                    Browse Our Cars
                </a>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     MISSION / VISION
========================================= -->

<section class="mission-section">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="mission-card">

                    <div class="mission-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <h3>Our Mission</h3>

                    <p>
                        To provide customers with quality vehicles,
                        dependable service and a professional automotive
                        experience built on trust and transparency.
                    </p>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="mission-card">

                    <div class="mission-icon">
                        <i class="bi bi-eye"></i>
                    </div>

                    <h3>Our Vision</h3>

                    <p>
                        To become a trusted and recognized automotive
                        group by continuously improving our services
                        and creating long-term value for our customers.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     WHY CHOOSE US
========================================= -->

<section class="why-us">

    <div class="container">

        <div class="section-heading">

            <span>WHY RN ENTERPRISES</span>

            <h2>Why Choose Us?</h2>

            <p>
                We focus on delivering a professional and reliable
                experience at every step.
            </p>

        </div>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-number">01</div>

                    <h3>Quality Vehicles</h3>

                    <p>
                        We focus on providing customers with quality
                        vehicles suitable for different requirements.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-number">02</div>

                    <h3>Trusted Service</h3>

                    <p>
                        Our customer-focused approach helps us build
                        lasting relationships based on trust.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-number">03</div>

                    <h3>Customer Focus</h3>

                    <p>
                        We aim to make the vehicle buying experience
                        simple, convenient and transparent.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     CTA
========================================= -->

<section class="about-cta">

    <div class="container">

        <div class="cta-content">

            <span>READY TO FIND YOUR NEXT CAR?</span>

            <h2>
                Let's Find The Right Vehicle
                <span>For You.</span>
            </h2>

            <a href="{{ url('/contact') }}" class="cta-btn">Contact Us Today</a>

        </div>

    </div>

</section>

@endsection
