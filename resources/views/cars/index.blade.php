@extends('layout')

@section('title', 'Cars for Sale in Sri Lanka – Brand New & Reconditioned | RN Enterprises')
@section('meta_description', 'Browse brand new and reconditioned cars for sale in Sri Lanka at RN Enterprises PVT LTD, Akuressa. Toyota, Honda, Suzuki, Nissan and more – filter by brand, price, year and fuel type.')

@section('content')

{{-- Header Banner --}}
<div class="browse-header-banner py-5 bg-dark border-bottom border-danger border-opacity-50">
    <div class="container text-center">
        <span class="badge bg-danger text-uppercase px-3 py-2 mb-2 rounded-pill fw-semibold">Inventory</span>
        <h1 class="text-white fw-bold display-5">Available Vehicles For Sale</h1>
        <p class="text-secondary mx-auto mb-0" style="max-width: 600px;">
            Find your ideal car from our verified selection of premium vehicles. All cars undergo thorough mechanical and paperwork inspection.
        </p>
    </div>
</div>

<div class="container py-5">

    {{-- Filter & Search Form --}}
    <div class="filter-card p-4 rounded-4 mb-5 border border-secondary border-opacity-25 shadow-sm" style="background: #111111;">
        <form method="GET" action="{{ route('cars.index') }}" class="row g-3 align-items-end">

            {{-- Keyword Search --}}
            <div class="col-lg-3 col-md-6">
                <label for="q" class="form-label text-light small fw-semibold">Search Keywords</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="q" class="form-control bg-dark text-white border-secondary"
                           placeholder="e.g. Fit GP5, Prado, C200..." value="{{ request('q') }}">
                </div>
            </div>

            {{-- Condition Filter --}}
            <div class="col-lg-2 col-md-3 col-6">
                <label for="condition" class="form-label text-light small fw-semibold">Condition</label>
                <select name="condition" id="condition" class="form-select bg-dark text-white border-secondary">
                    <option value="">All Conditions</option>
                    <option value="Brand New" {{ request('condition') == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                    <option value="Reconditioned" {{ request('condition') == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                    <option value="Used" {{ request('condition') == 'Used' ? 'selected' : '' }}>Used</option>
                </select>
            </div>

            {{-- Brand Filter --}}
            <div class="col-lg-2 col-md-3 col-6">
                <label for="brand" class="form-label text-light small fw-semibold">Brand</label>
                <select name="brand" id="brand" class="form-select bg-dark text-white border-secondary">
                    <option value="">All Brands</option>
                    @foreach($brands as $b)
                        <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Fuel Type Filter --}}
            <div class="col-lg-2 col-md-3 col-6">
                <label for="fuel_type" class="form-label text-light small fw-semibold">Fuel Type</label>
                <select name="fuel_type" id="fuel_type" class="form-select bg-dark text-white border-secondary">
                    <option value="">All Fuels</option>
                    @foreach($fuelTypes as $fuel)
                        <option value="{{ $fuel }}" {{ request('fuel_type') == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Transmission Filter --}}
            <div class="col-lg-1 col-md-3 col-6">
                <label for="transmission" class="form-label text-light small fw-semibold">Trans.</label>
                <select name="transmission" id="transmission" class="form-select bg-dark text-white border-secondary">
                    <option value="">All</option>
                    @foreach($transmissions as $t)
                        <option value="{{ $t }}" {{ request('transmission') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Sorting --}}
            <div class="col-lg-2 col-md-6 col-12">
                <label for="sort" class="form-label text-light small fw-semibold">Sort By</label>
                <select name="sort" id="sort" class="form-select bg-dark text-white border-secondary">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest Listed</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="year_desc" {{ request('sort') == 'year_desc' ? 'selected' : '' }}>Year: Newest</option>
                    <option value="year_asc" {{ request('sort') == 'year_asc' ? 'selected' : '' }}>Year: Oldest</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2">
                <div class="text-secondary small">
                    Showing <strong class="text-white">{{ $vehicles->total() }}</strong> active vehicles
                </div>
                <div class="d-flex gap-2">
                    @if(request()->hasAny(['q', 'condition', 'brand', 'fuel_type', 'transmission', 'sort', 'body_type']))
                        <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
                            <i class="bi bi-x-circle me-1"></i> Reset Filters
                        </a>
                    @endif
                    <button type="submit" class="btn btn-danger btn-sm px-4 rounded-pill fw-semibold">
                        <i class="bi bi-funnel me-1"></i> Apply Filters
                    </button>
                </div>
            </div>

        </form>
    </div>

    {{-- 3-Column Desktop / 2-Column Tablet / 1-Column Mobile Grid --}}
    <div class="row g-4">
        @forelse($vehicles as $car)
            <div class="col-lg-4 col-md-6 col-12">
                <div class="premium-car-card">
                    <div class="car-img-box">
                        <img src="{{ $car->featured_image_url }}" alt="{{ $car->title }}" class="car-img" loading="lazy">
                        <span class="car-badge-year">{{ $car->year }}</span>
                        <span class="car-badge-condition">{{ $car->condition }}</span>
                    </div>

                    <div class="car-info-box">
                        <div class="car-header">
                            <span class="car-brand-name">{{ $car->brand }} {{ $car->model }}</span>
                            <h3 class="car-name-title" title="{{ $car->title }}">
                                <a href="{{ route('cars.show', $car->id) }}" class="text-white text-decoration-none">
                                    {{ Str::limit($car->title, 40) }}
                                </a>
                            </h3>
                        </div>

                        <div class="car-specs-grid">
                            <div class="spec-pill">
                                <i class="bi bi-speedometer2 text-danger"></i> {{ $car->formatted_mileage }}
                            </div>
                            <div class="spec-pill">
                                <i class="bi bi-fuel-pump text-danger"></i> {{ $car->fuel_type }}
                            </div>
                            <div class="spec-pill">
                                <i class="bi bi-gear-wide-connected text-danger"></i> {{ $car->transmission }}
                            </div>
                            <div class="spec-pill">
                                <i class="bi bi-geo-alt text-danger"></i> {{ $car->location }}
                            </div>
                        </div>

                        <div class="car-footer-row">
                            <div class="price-wrap">
                                <span class="price-label">Price</span>
                                <div class="car-price">{{ $car->formatted_price }}</div>
                            </div>

                            <a href="{{ route('cars.show', $car->id) }}" class="btn-card-action">
                                <span>View Details</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-secondary display-3 mb-3"><i class="bi bi-search"></i></div>
                <h3 class="text-white">No Vehicles Match Your Search</h3>
                <p class="text-secondary">Try adjusting your filters or search keywords to find what you are looking for.</p>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-danger rounded-pill px-4 mt-2">Clear All Filters</a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $vehicles->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
