@extends('layout')

@section('title', 'Vehicle Calculators – Import Tax & Leasing Calculator | RN Enterprises')
@section('canonical', route('calculator'))
@section('meta_description', 'Plan your vehicle purchase with RN Enterprises PVT LTD calculators. Estimate Sri Lanka vehicle import taxes or calculate your monthly vehicle leasing rental in LKR.')

@section('content')

<section class="rn-page-hero rn-page-hero--center">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                <li aria-current="page"><a href="{{ route('calculator') }}">Calculators</a></li>
            </ol>
            <span class="rn-eyebrow rn-eyebrow--center">RN Enterprises financial &amp; import tools</span>
            <h1 class="rn-h1">Vehicle <span class="rn-grad-text">Calculators</span></h1>
            <p class="rn-lead mb-0">
                Choose a calculator below to estimate Sri Lanka vehicle import duties or plan your monthly vehicle
                leasing payments with confidence.
            </p>
        </div>
    </div>
</section>

<section class="rn-section rn-section--tight">
    <div class="container">
        <div class="row g-4 justify-content-center" data-reveal-group>

            {{-- Tax Calculator Card --}}
            <div class="col-md-6 col-lg-5">
                <a href="{{ route('tax-calculator') }}" class="rn-tool" data-reveal>
                    <span class="rn-icon rn-icon--lg"><i class="bi bi-calculator-fill" aria-hidden="true"></i></span>
                    <span class="rn-badge rn-badge--soft align-self-start">Import planning</span>
                    <h2>Tax Calculator</h2>
                    <p>
                        Calculate Sri Lanka vehicle import taxes including Customs Duty, Surcharge, Excise Duty per cc/kW,
                        Luxury Tax, VAT and SSCL in JPY, LKR or USD.
                    </p>
                    <span class="rn-tool__go">Open Tax Calculator <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </a>
            </div>

            {{-- Leasing Calculator Card --}}
            <div class="col-md-6 col-lg-5">
                <a href="{{ route('leasing-calculator') }}" class="rn-tool" data-reveal>
                    <span class="rn-icon rn-icon--lg"><i class="bi bi-bank2" aria-hidden="true"></i></span>
                    <span class="rn-badge rn-badge--soft align-self-start">Monthly rental estimator</span>
                    <h2>Leasing Calculator</h2>
                    <p>
                        Estimate your monthly vehicle leasing rental in LKR, total estimated payments and total interest by
                        adjusting lease amount, period, advance rentals and interest rate.
                    </p>
                    <span class="rn-tool__go">Open Leasing Calculator <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </a>
            </div>

        </div>

        <p class="rn-muted text-center small mt-5 mb-0" data-reveal>
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            Results are estimates for planning. For an exact quotation, call
            <a href="tel:0774884304" class="rn-red">0774884304</a> or
            <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I would like an exact vehicle import tax / leasing quotation.') }}" target="_blank" rel="noopener" class="rn-red">message us on WhatsApp</a>.
        </p>
    </div>
</section>

@endsection
