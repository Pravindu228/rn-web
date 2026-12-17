@extends('layout')

@section('title', 'Vehicle Calculators – Import Tax & Leasing Calculator | RN Enterprises')
@section('canonical', route('calculator'))
@section('meta_description', 'Plan your vehicle purchase with RN Enterprises PVT LTD calculators. Estimate Sri Lanka vehicle import taxes or calculate your monthly vehicle leasing rental in LKR.')

@section('content')

<section class="tx-hero">
    <div class="container">
        <span class="about-label">RN ENTERPRISES FINANCIAL &amp; IMPORT TOOLS</span>
        <h1>Vehicle Calculators</h1>
        <p>Choose a calculator below to estimate Sri Lanka vehicle import duties or plan your monthly vehicle leasing payments with confidence.</p>
    </div>
</section>

<section class="tx-section calc-hub-section">
    <div class="container">
        <div class="row g-4 justify-content-center">

            {{-- Tax Calculator Card --}}
            <div class="col-md-6 col-lg-5">
                <a href="{{ route('tax-calculator') }}" class="calc-hub-card">
                    <div class="calc-hub-icon">
                        <i class="bi bi-calculator-fill"></i>
                    </div>
                    <div class="calc-hub-badge">Import Planning</div>
                    <h2>Tax Calculator</h2>
                    <p>
                        Calculate Sri Lanka vehicle import taxes including Customs Duty, Surcharge, Excise Duty per cc/kW, Luxury Tax, VAT, and SSCL in JPY, LKR, or USD.
                    </p>
                    <span class="calc-hub-cta">
                        Open Tax Calculator <i class="bi bi-arrow-right ms-2"></i>
                    </span>
                </a>
            </div>

            {{-- Leasing Calculator Card --}}
            <div class="col-md-6 col-lg-5">
                <a href="{{ route('leasing-calculator') }}" class="calc-hub-card">
                    <div class="calc-hub-icon">
                        <i class="bi bi-bank2"></i>
                    </div>
                    <div class="calc-hub-badge">Monthly Rental Estimator</div>
                    <h2>Leasing Calculator</h2>
                    <p>
                        Estimate your monthly vehicle leasing rental in LKR, total estimated payments, and total interest by adjusting lease amount, period, advance rentals, and interest rate.
                    </p>
                    <span class="calc-hub-cta">
                        Open Leasing Calculator <i class="bi bi-arrow-right ms-2"></i>
                    </span>
                </a>
            </div>

        </div>
    </div>
</section>

@endsection

