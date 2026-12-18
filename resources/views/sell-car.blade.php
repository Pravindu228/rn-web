@extends('layout')

@section('title', 'Sell Your Car in Sri Lanka | Fair Valuation | RN Enterprises')
@section('meta_description', 'Sell your car quickly at a fair price with RN Enterprises PVT LTD, Akuressa. Free vehicle valuation and hassle-free paperwork across Sri Lanka.')

@section('content')

{{-- ============ HERO ============ --}}
<section class="rn-page-hero rn-page-hero--center">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                <li aria-current="page">Sell Your Car</li>
            </ol>
            <span class="rn-eyebrow rn-eyebrow--center">Sell with confidence</span>
            <h1 class="rn-h1">Get the best value <span class="rn-grad-text">for your vehicle.</span></h1>
            <p class="rn-lead mb-0">
                Selling your car has never been simpler. Get an honest valuation, prompt inspection and a fast
                transaction through RN Enterprises.
            </p>
        </div>
    </div>
</section>

<section class="rn-section rn-section--tight">
    <div class="container">
        <div class="row g-4 g-xl-5 align-items-start">

            {{-- How it works --}}
            <div class="col-lg-5" data-reveal="left">
                <span class="rn-eyebrow">How it works</span>
                <h2 class="rn-h2 mt-3 mb-3">Three steps to <span class="rn-grad-text">sold</span></h2>
                <p class="rn-lead mb-4">Share a few details, we inspect the vehicle and make you an offer – paperwork included.</p>

                <div class="rn-steps rn-steps--stack mb-4">
                    <div class="rn-step">
                        <h3>Send your vehicle details</h3>
                        <p>Fill in the form with the make, model, year and mileage – it takes about a minute.</p>
                    </div>
                    <div class="rn-step">
                        <h3>Free valuation &amp; inspection</h3>
                        <p>Our appraisal team contacts you with a competitive quote and arranges a quick inspection.</p>
                    </div>
                    <div class="rn-step">
                        <h3>Fast, hassle-free transaction</h3>
                        <p>Agree on the price and we take care of the transfer paperwork.</p>
                    </div>
                </div>

                <div class="rn-card rn-card--pad rn-contact-tile">
                    <span class="rn-icon rn-icon--wa"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                    <div>
                        <small>Prefer to chat?</small>
                        <strong>Send photos on WhatsApp</strong>
                        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I would like to sell my vehicle. Here are the details:') }}" target="_blank" rel="noopener" class="rn-btn rn-btn--whatsapp rn-btn--sm mt-2">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> 077 488 4304
                        </a>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="col-lg-7" data-reveal="right">
                <div class="rn-card rn-card--pad rn-form-card">
                    <span class="rn-badge rn-badge--soft"><i class="bi bi-tag-fill" aria-hidden="true"></i> Free estimate</span>
                    <h2 class="rn-h3 mt-3 mb-1">Submit your vehicle details</h2>
                    <p class="rn-muted mb-4">Provide details about your vehicle and our automotive appraisal team will contact you with a competitive quote.</p>

                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Vehicle details submitted! We will contact you shortly.');">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="sell-name" class="form-label">Your full name <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="text" id="sell-name" name="name" class="form-control" placeholder="e.g. Michael Perera" autocomplete="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="sell-phone" class="form-label">Contact number <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="tel" id="sell-phone" name="phone" class="form-control" placeholder="+94 7X XXX XXXX" autocomplete="tel" required>
                            </div>
                            <div class="col-md-6">
                                <label for="sell-model" class="form-label">Car make &amp; model <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="text" id="sell-model" name="make_model" class="form-control" placeholder="e.g. Toyota Aqua / Vezel" required>
                            </div>
                            <div class="col-md-6">
                                <label for="sell-year" class="form-label">Manufacture year <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="number" id="sell-year" name="year" class="form-control" placeholder="e.g. 2018" inputmode="numeric" required>
                            </div>
                            <div class="col-md-6">
                                <label for="sell-mileage" class="form-label">Mileage (km)</label>
                                <input type="text" id="sell-mileage" name="mileage" class="form-control" placeholder="e.g. 65,000 km">
                            </div>
                            <div class="col-md-6">
                                <label for="sell-price" class="form-label">Expected price (LKR)</label>
                                <input type="text" id="sell-price" name="expected_price" class="form-control" placeholder="e.g. Rs. 7,500,000">
                            </div>
                            <div class="col-12">
                                <label for="sell-notes" class="form-label">Additional notes</label>
                                <textarea id="sell-notes" name="notes" class="form-control" rows="4" placeholder="Mention condition, service records, or extra features..."></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="rn-btn rn-btn--primary rn-btn--lg rn-btn--block">
                                    <i class="bi bi-send-fill" aria-hidden="true"></i> Request vehicle appraisal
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
