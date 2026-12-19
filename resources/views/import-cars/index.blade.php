@extends('layout')

@section('title', 'Import Vehicles from Japan to Sri Lanka – Auction & Permit | RN Enterprises')
@section('meta_description', 'Direct personal vehicle imports from Japan and the UK to Sri Lanka by RN Enterprises PVT LTD. Verified auction grades, permit orders and full import tax estimates.')

@section('content')

<section class="rn-page-hero">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <div class="rn-page-hero__inner" data-reveal>
                    <ol class="rn-crumbs">
                        <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                        <li aria-current="page">Personal Import Vehicles</li>
                    </ol>
                    <span class="rn-eyebrow"><i class="bi bi-airplane-engines" aria-hidden="true"></i> Direct auction &amp; permit service</span>
                    <h1 class="rn-h1">Personal import <span class="rn-grad-text">vehicle catalog</span></h1>
                    <p class="rn-lead mb-0">
                        Handpicked high-grade Japanese &amp; European vehicles, ready to import under your individual permit,
                        company quota or live auction bidding – with certified inspection and complete customs clearance.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end" data-reveal="right">
                <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I want to inquire about a custom personal vehicle import model.') }}"
                   target="_blank" rel="noopener" class="rn-btn rn-btn--ghost rn-btn--lg">
                    <i class="bi bi-whatsapp rn-ivcard__wa-icon" aria-hidden="true"></i> Custom model request
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container pb-5">

    {{-- Filter & Search Form --}}
    <form method="GET" action="{{ route('import-cars.index') }}" class="rn-filter mb-5" role="search" aria-label="Filter import vehicles">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label for="iv-search" class="form-label">Search keyword / model</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="text" name="search" id="iv-search" class="form-control"
                           placeholder="Prado, Vezel, Yaris, Land Cruiser…" value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <label for="iv-brand" class="form-label">Brand</label>
                <select name="brand" id="iv-brand" class="form-select">
                    <option value="all">All brands</option>
                    @foreach($brands as $b)
                        <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <label for="iv-condition" class="form-label">Condition</label>
                <select name="condition" id="iv-condition" class="form-select">
                    <option value="all">All conditions</option>
                    <option value="Brand New" {{ request('condition') == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                    <option value="Reconditioned" {{ request('condition') == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <label for="iv-sort" class="form-label">Sort by</label>
                <select name="sort" id="iv-sort" class="form-select">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Recommended</option>
                    <option value="year_desc" {{ request('sort') == 'year_desc' ? 'selected' : '' }}>Year: new to old</option>
                    <option value="year_asc" {{ request('sort') == 'year_asc' ? 'selected' : '' }}>Year: old to new</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: low to high</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: high to low</option>
                </select>
            </div>
        </div>

        <div class="rn-filter__bar">
            <div class="rn-results-count" aria-live="polite">
                <strong>{{ $importVehicles->total() }}</strong> import {{ Str::plural('vehicle', $importVehicles->total()) }} listed
            </div>
            <div class="d-flex gap-2">
                @if(request()->hasAny(['search', 'brand', 'condition', 'sort']))
                    <a href="{{ route('import-cars.index') }}" class="rn-btn rn-btn--ghost rn-btn--sm">
                        <i class="bi bi-x-lg" aria-hidden="true"></i> Reset
                    </a>
                @endif
                <button type="submit" class="rn-btn rn-btn--primary rn-btn--sm">
                    <i class="bi bi-funnel" aria-hidden="true"></i> Filter
                </button>
            </div>
        </div>
    </form>

    {{-- Vehicles Grid --}}
    @if($importVehicles->count() > 0)
        <div class="row g-4" data-reveal-group>
            @foreach($importVehicles as $iv)
                <div class="col-xl-4 col-md-6 col-12">
                    @include('partials.import-vehicle-card', ['iv' => $iv])
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $importVehicles->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="rn-empty">
            <span class="rn-icon rn-icon--lg"><i class="bi bi-airplane-engines" aria-hidden="true"></i></span>
            <h2 class="rn-h3">No personal import vehicles found</h2>
            <p class="rn-muted">Try adjusting your filters, or contact our import specialists directly for a custom vehicle import.</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                <a href="{{ route('import-cars.index') }}" class="rn-btn rn-btn--ghost">Reset filters</a>
                <a href="https://wa.me/94774884304" target="_blank" rel="noopener" class="rn-btn rn-btn--whatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> Chat on WhatsApp</a>
            </div>
        </div>
    @endif

</div>

{{-- How importing works --}}
<section class="rn-section rn-section--tight rn-section--line">
    <div class="container">
        <div class="rn-section-head rn-section-head--split" data-reveal>
            <div>
                <span class="rn-eyebrow">How it works</span>
                <h2 class="rn-h2">From the auction floor to your driveway</h2>
                <p class="rn-lead mb-0">We handle bidding, banking, shipping and clearance – you follow every step.</p>
            </div>
            <a href="{{ route('tax-calculator') }}" class="rn-btn rn-btn--outline">
                <i class="bi bi-calculator" aria-hidden="true"></i> Estimate import tax
            </a>
        </div>
        @include('partials.import-steps')
    </div>
</section>

@endsection
