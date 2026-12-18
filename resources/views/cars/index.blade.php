@extends('layout')

@section('title', 'Cars for Sale in Sri Lanka – Brand New & Reconditioned | RN Enterprises')
@section('meta_description', 'Browse brand new and reconditioned cars for sale in Sri Lanka at RN Enterprises PVT LTD, Akuressa. Toyota, Honda, Suzuki, Nissan and more – filter by brand, price, year and fuel type.')

@section('content')

<section class="rn-page-hero rn-page-hero--center">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
                <li aria-current="page">Browse Cars</li>
            </ol>
            <span class="rn-eyebrow rn-eyebrow--center">Showroom inventory</span>
            <h1 class="rn-h1">Cars for sale, <span class="rn-grad-text">ready to drive</span></h1>
            <p class="rn-lead mb-0">
                Every vehicle is checked mechanically and on paper before it reaches our Akuressa showroom.
                Filter by brand, fuel or price and find yours.
            </p>
        </div>
    </div>
</section>

<div class="container pb-5">

    {{-- Filter & Search Form --}}
    <form method="GET" action="{{ route('cars.index') }}" class="rn-filter mb-5" role="search" aria-label="Filter vehicles">
        <div class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label for="q" class="form-label">Search</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="q" class="form-control"
                           placeholder="Fit GP5, Prado, C200…" value="{{ request('q') }}">
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <label for="condition" class="form-label">Condition</label>
                <select name="condition" id="condition" class="form-select">
                    <option value="">All conditions</option>
                    <option value="Brand New" {{ request('condition') == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                    <option value="Reconditioned" {{ request('condition') == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                    <option value="Used" {{ request('condition') == 'Used' ? 'selected' : '' }}>Used</option>
                </select>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <label for="brand" class="form-label">Brand</label>
                <select name="brand" id="brand" class="form-select">
                    <option value="">All brands</option>
                    @foreach($brands as $b)
                        <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <label for="fuel_type" class="form-label">Fuel</label>
                <select name="fuel_type" id="fuel_type" class="form-select">
                    <option value="">All fuels</option>
                    @foreach($fuelTypes as $fuel)
                        <option value="{{ $fuel }}" {{ request('fuel_type') == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-1 col-md-3 col-6">
                <label for="transmission" class="form-label">Gear</label>
                <select name="transmission" id="transmission" class="form-select">
                    <option value="">All</option>
                    @foreach($transmissions as $t)
                        <option value="{{ $t }}" {{ request('transmission') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-6 col-12">
                <label for="sort" class="form-label">Sort by</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest listed</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: low to high</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: high to low</option>
                    <option value="year_desc" {{ request('sort') == 'year_desc' ? 'selected' : '' }}>Year: newest</option>
                    <option value="year_asc" {{ request('sort') == 'year_asc' ? 'selected' : '' }}>Year: oldest</option>
                </select>
            </div>
        </div>

        <div class="rn-filter__bar">
            <div class="rn-results-count" aria-live="polite">
                <strong>{{ $vehicles->total() }}</strong> {{ Str::plural('vehicle', $vehicles->total()) }} available
            </div>
            <div class="d-flex gap-2">
                @if(request()->hasAny(['q', 'condition', 'brand', 'fuel_type', 'transmission', 'sort', 'body_type']))
                    <a href="{{ route('cars.index') }}" class="rn-btn rn-btn--ghost rn-btn--sm">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                @endif
                <button type="submit" class="rn-btn rn-btn--primary rn-btn--sm">
                    <i class="bi bi-funnel"></i> Apply filters
                </button>
            </div>
        </div>
    </form>

    <div class="row g-4" data-reveal-group>
        @forelse($vehicles as $car)
            <div class="col-xl-4 col-md-6 col-12">
                @include('partials.vehicle-card', ['car' => $car])
            </div>
        @empty
            <div class="col-12">
                <div class="rn-empty">
                    <span class="rn-icon rn-icon--lg"><i class="bi bi-search"></i></span>
                    <h2 class="rn-h3">No vehicles match your search</h2>
                    <p class="rn-muted">Try fewer filters, or tell us what you're after and we'll source it for you.</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                        <a href="{{ route('cars.index') }}" class="rn-btn rn-btn--ghost">Clear all filters</a>
                        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I am looking for a vehicle: ' . request('q')) }}" target="_blank" rel="noopener" class="rn-btn rn-btn--whatsapp"><i class="bi bi-whatsapp"></i> Ask us on WhatsApp</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $vehicles->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
