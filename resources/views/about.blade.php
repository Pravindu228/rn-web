@extends('layout')

@section('title', 'About RN Enterprises PVT LTD | Trusted Vehicle Dealer in Akuressa, Sri Lanka')
@section('meta_description', 'Learn about RN Enterprises PVT LTD – a trusted vehicle sales and import company in Paraduwa, Akuressa, Sri Lanka, offering quality brand new and reconditioned cars and Japan auction imports.')

@section('content')

{{-- ============ HERO ============ --}}
<section class="rn-page-hero rn-page-hero--center">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                <li aria-current="page">About Us</li>
            </ol>
            <span class="rn-eyebrow rn-eyebrow--center">About RN Enterprises</span>
            <h1 class="rn-h1">Driven by trust. <span class="rn-grad-text">Built for your journey.</span></h1>
            <p class="rn-lead mb-0">
                RN Enterprises PVT LTD is committed to providing quality vehicles and reliable automotive
                solutions while creating a trusted experience for every customer.
            </p>
        </div>
    </div>
</section>

{{-- ============ WHO WE ARE ============ --}}
<section class="rn-section">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-reveal="left">
                <div class="rn-media rn-about-media">
                    <img src="{{ asset('images/car1.png') }}" alt="A vehicle from the RN Enterprises showroom" loading="lazy" decoding="async">
                    <div class="rn-media__caption">
                        <span class="rn-icon rn-icon--sm"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h4">Paraduwa, Akuressa</h2>
                            <p>Our showroom in the Southern Province, Sri Lanka</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-reveal="right">
                <span class="rn-eyebrow">Who we are</span>
                <h2 class="rn-h2 mt-3 mb-4">Your trusted partner <span class="rn-grad-text">in automotive solutions</span></h2>
                <div class="rn-stack rn-lead">
                    <p class="mb-0">
                        RN Enterprises PVT LTD is a growing automotive business focused on connecting customers with
                        quality vehicles and dependable automotive services.
                    </p>
                    <p class="mb-0">
                        We believe that purchasing a vehicle should be simple, transparent and reliable. Our team works to
                        provide customers with a convenient platform where they can explore vehicles and make informed decisions.
                    </p>
                    <p class="mb-0">
                        Our commitment is built around customer satisfaction, quality and long-term relationships.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ url('/browse-cars') }}" class="rn-btn rn-btn--primary rn-btn--lg">
                        Browse our cars <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('import-cars.index') }}" class="rn-btn rn-btn--ghost rn-btn--lg">
                        <i class="bi bi-airplane-engines" aria-hidden="true"></i> Personal imports
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MISSION / VISION ============ --}}
<section class="rn-section rn-section--alt rn-section--line">
    <div class="container">
        <div class="row g-4" data-reveal-group>
            <div class="col-lg-6">
                <div class="rn-panel h-100" data-reveal>
                    <span class="rn-icon rn-icon--lg"><i class="bi bi-bullseye" aria-hidden="true"></i></span>
                    <h2 class="rn-h2 mt-4 mb-3">Our mission</h2>
                    <p class="rn-lead mb-0">
                        To provide customers with quality vehicles, dependable service and a professional automotive
                        experience built on trust and transparency.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rn-panel rn-panel--flip h-100" data-reveal>
                    <span class="rn-icon rn-icon--lg"><i class="bi bi-eye" aria-hidden="true"></i></span>
                    <h2 class="rn-h2 mt-4 mb-3">Our vision</h2>
                    <p class="rn-lead mb-0">
                        To become a trusted and recognized automotive group by continuously improving our services and
                        creating long-term value for our customers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ WHY CHOOSE US ============ --}}
<section class="rn-section">
    <div class="container">
        <div class="rn-section-head rn-section-head--center" data-reveal>
            <span class="rn-eyebrow rn-eyebrow--center">Why RN Enterprises</span>
            <h2 class="rn-h2">Why choose us?</h2>
            <p class="rn-lead mb-0">We focus on delivering a professional and reliable experience at every step.</p>
        </div>

        <div class="row g-4" data-reveal-group>
            <div class="col-md-4">
                <div class="rn-card rn-card--pad rn-card--hover rn-feature" data-reveal>
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="rn-icon"><i class="bi bi-car-front-fill" aria-hidden="true"></i></span>
                        <span class="rn-feature__num" aria-hidden="true">01</span>
                    </div>
                    <h3 class="rn-card__title">Quality vehicles</h3>
                    <p class="rn-card__text">We focus on providing customers with quality vehicles suitable for different requirements.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rn-card rn-card--pad rn-card--hover rn-feature" data-reveal>
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="rn-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></span>
                        <span class="rn-feature__num" aria-hidden="true">02</span>
                    </div>
                    <h3 class="rn-card__title">Trusted service</h3>
                    <p class="rn-card__text">Our customer-focused approach helps us build lasting relationships based on trust.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rn-card rn-card--pad rn-card--hover rn-feature" data-reveal>
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="rn-icon"><i class="bi bi-people-fill" aria-hidden="true"></i></span>
                        <span class="rn-feature__num" aria-hidden="true">03</span>
                    </div>
                    <h3 class="rn-card__title">Customer focus</h3>
                    <p class="rn-card__text">We aim to make the vehicle buying experience simple, convenient and transparent.</p>
                </div>
            </div>
        </div>

        {{-- What we do --}}
        <div class="row g-3 mt-4" data-reveal-group>
            <div class="col-md-4">
                <a href="{{ route('cars.index') }}" class="rn-card rn-card--pad rn-card--hover rn-link-card" data-reveal>
                    <span class="rn-icon rn-icon--sm"><i class="bi bi-shop" aria-hidden="true"></i></span>
                    <span><strong>Showroom sales</strong><small>Brand new &amp; reconditioned cars</small></span>
                    <i class="bi bi-arrow-right rn-link-card__go" aria-hidden="true"></i>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('import-cars.index') }}" class="rn-card rn-card--pad rn-card--hover rn-link-card" data-reveal>
                    <span class="rn-icon rn-icon--sm"><i class="bi bi-airplane-engines" aria-hidden="true"></i></span>
                    <span><strong>Japan auction imports</strong><small>Permit &amp; direct import orders</small></span>
                    <i class="bi bi-arrow-right rn-link-card__go" aria-hidden="true"></i>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('tax-calculator') }}" class="rn-card rn-card--pad rn-card--hover rn-link-card" data-reveal>
                    <span class="rn-icon rn-icon--sm"><i class="bi bi-calculator" aria-hidden="true"></i></span>
                    <span><strong>Tax quotations</strong><small>Import tax estimates in minutes</small></span>
                    <i class="bi bi-arrow-right rn-link-card__go" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="rn-section pt-0">
    <div class="container">
        <div class="rn-cta" data-reveal="zoom">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="rn-eyebrow rn-cta__eyebrow">Ready to find your next car?</span>
                    <h2 class="rn-h2 mt-3 mb-2">Let's find the right vehicle for you.</h2>
                    <p class="mb-0">Visit us in Paraduwa, Akuressa, call 077 488 4304 or send us a message – we're open every day.</p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ url('/contact') }}" class="rn-btn rn-btn--light rn-btn--lg">Contact us today <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
