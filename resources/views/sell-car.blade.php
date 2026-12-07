@extends('layout')

@section('title', 'Sell Your Car in Sri Lanka | Fair Valuation | RN Enterprises')
@section('meta_description', 'Sell your car quickly at a fair price with RN Enterprises PVT LTD, Akuressa. Free vehicle valuation and hassle-free paperwork across Sri Lanka.')

@section('content')

<!-- =========================================
     SELL CAR HERO
========================================= -->
<section class="about-hero sell-car-hero">
    <div class="container">
        <div class="about-hero-content">
            <span class="about-label">SELL WITH CONFIDENCE</span>
            <h1>
                Get The Best Value<br>
                <span>For Your Vehicle.</span>
            </h1>
            <p>
                Selling your car has never been simpler. Get an honest valuation, prompt inspection, and fast transactions through RN Enterprises.
            </p>
        </div>
    </div>
</section>

<!-- =========================================
     SELL CAR FORM
========================================= -->
<section class="contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-form-card">
                    <span class="section-label">FREE ESTIMATE</span>
                    <h3 class="form-title mt-2">Submit Your Vehicle Details</h3>
                    <p class="form-subtitle">Provide details about your vehicle and our automotive appraisal team will contact you with a competitive quote.</p>

                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Vehicle details submitted! We will contact you shortly.');">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Your Full Name *</label>
                                <input type="text" class="form-control custom-input" placeholder="e.g. Michael Perera" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Contact Number *</label>
                                <input type="tel" class="form-control custom-input" placeholder="+94 7X XXX XXXX" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Car Make & Model *</label>
                                <input type="text" class="form-control custom-input" placeholder="e.g. Toyota Aqua / Vezel" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Manufacture Year *</label>
                                <input type="number" class="form-control custom-input" placeholder="e.g. 2018" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Mileage (km)</label>
                                <input type="text" class="form-control custom-input" placeholder="e.g. 65,000 km">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Expected Price (LKR)</label>
                                <input type="text" class="form-control custom-input" placeholder="e.g. Rs. 7,500,000">
                            </div>

                            <div class="col-12">
                                <label class="form-label text-dark fw-semibold">Additional Notes</label>
                                <textarea class="form-control custom-input" rows="4" placeholder="Mention condition, service records, or extra features..."></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="contact-submit-btn w-100">
                                    Request Vehicle Appraisal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
