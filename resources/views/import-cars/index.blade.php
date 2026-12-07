@extends('layout')

@section('title', 'Import Vehicles from Japan to Sri Lanka – Auction & Permit | RN Enterprises')
@section('meta_description', 'Direct personal vehicle imports from Japan and the UK to Sri Lanka by RN Enterprises PVT LTD. Verified auction grades, permit orders and full import tax estimates.')

@section('content')

{{-- Breadcrumbs & Header Banner --}}
<div class="py-5 position-relative overflow-hidden" style="background: radial-gradient(circle at 80% 20%, rgba(229, 9, 20, 0.15) 0%, rgba(13, 17, 23, 1) 70%); border-bottom: 1px solid rgba(255,255,255,0.08);">
    <div class="container position-relative" style="z-index: 2;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none"><i class="bi bi-house me-1"></i>Home</a></li>
                <li class="breadcrumb-item active text-danger" aria-current="page">Personal Import Vehicles</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-danger text-white px-3 py-1 rounded-pill text-uppercase fw-bold mb-2">
                    <i class="bi bi-airplane-engines me-1"></i> Direct Auction & Permit Service
                </span>
                <h1 class="text-white fw-extrabold display-5 mb-2">
                    Personal Import Vehicle Catalog
                </h1>
                <p class="text-secondary lead fs-6 mb-0" style="max-width: 680px;">
                    Handpicked high-grade Japanese & European vehicles ready to be imported directly under your individual permit, company quota, or live auction bidding with certified inspection and complete customs clearance.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="https://wa.me/94719114304?text={{ urlencode('Hello RN Enterprises, I want to inquire about a custom personal vehicle import model.') }}" 
                   target="_blank" class="btn btn-outline-danger px-4 py-2 rounded-pill fw-semibold shadow-sm">
                    <i class="bi bi-whatsapp text-success me-2"></i> Custom Model Request
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Main Content Section --}}
<div class="container py-5">

    {{-- Filter & Search Form --}}
    <div class="p-4 rounded-4 mb-5 border border-secondary border-opacity-25" style="background: #11151e;">
        <form method="GET" action="{{ route('import-cars.index') }}" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label class="form-label text-white small fw-semibold">Search by Keyword / Model</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                           placeholder="e.g. Prado, Vezel, Yaris, Land Cruiser..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label text-white small fw-semibold">Brand / Manufacturer</label>
                <select name="brand" class="form-select bg-dark text-white border-secondary">
                    <option value="all">All Brands</option>
                    @foreach($brands as $b)
                        <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label text-white small fw-semibold">Condition</label>
                <select name="condition" class="form-select bg-dark text-white border-secondary">
                    <option value="all">All Conditions</option>
                    <option value="Brand New" {{ request('condition') == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                    <option value="Reconditioned" {{ request('condition') == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                </select>
            </div>

            <div class="col-lg-2 col-md-6">
                <label class="form-label text-white small fw-semibold">Sort By</label>
                <select name="sort" class="form-select bg-dark text-white border-secondary">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Recommended</option>
                    <option value="year_desc" {{ request('sort') == 'year_desc' ? 'selected' : '' }}>Year: New to Old</option>
                    <option value="year_asc" {{ request('sort') == 'year_asc' ? 'selected' : '' }}>Year: Old to New</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </div>

            <div class="col-lg-1 col-md-12 text-end">
                <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold">
                    Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Vehicles Grid --}}
    @if($importVehicles->count() > 0)
        <div class="row g-4">
            @foreach($importVehicles as $iv)
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="import-vehicle-card h-100 rounded-4 overflow-hidden border border-secondary border-opacity-25 d-flex flex-column" style="background: #0d1117; transition: transform 0.2s ease, border-color 0.2s ease;">
                        
                        {{-- Image View / Slider Box --}}
                        <div class="position-relative" style="height: 240px; background: #000;">
                            <img src="{{ $iv->featured_image_url }}" alt="{{ $iv->title }}" class="w-100 h-100 object-fit-cover">

                            {{-- Year & Condition Highlighting Badges --}}
                            <div class="position-absolute top-0 start-0 m-3 d-flex flex-wrap gap-2" style="z-index: 5;">
                                <span class="badge bg-danger text-white rounded-pill px-3 py-2 fw-black shadow-sm fs-6">
                                    {{ $iv->year }}
                                </span>
                                <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-black shadow-sm text-uppercase fs-6">
                                    {{ $iv->condition }}
                                </span>
                            </div>

                            @if($iv->auction_grade)
                                <div class="position-absolute bottom-0 start-0 m-3" style="z-index: 5;">
                                    <span class="badge bg-dark bg-opacity-85 text-warning border border-warning border-opacity-50 rounded-pill px-3 py-1 shadow-sm small fw-bold">
                                        <i class="bi bi-award-fill me-1"></i> Grade {{ $iv->auction_grade }}
                                    </span>
                                </div>
                            @endif

                            <div class="position-absolute bottom-0 end-0 m-3" style="z-index: 5;">
                                <span class="badge bg-black bg-opacity-75 text-light rounded-pill px-2 py-1 small">
                                    <i class="bi bi-images me-1"></i> {{ $iv->images->count() }} photos
                                </span>
                            </div>
                        </div>

                        {{-- Vehicle Details Body --}}
                        <div class="p-4 d-flex flex-column flex-grow-1" style="background: #11151e;">
                            <div class="text-secondary small fw-semibold text-uppercase tracking-wider mb-1">
                                {{ $iv->brand }} &bull; {{ $iv->model }}
                            </div>

                            <h4 class="text-white fw-bold mb-2 fs-5 text-truncate" title="{{ $iv->title }}">
                                <a href="{{ route('import-cars.show', $iv->id) }}" class="text-white text-decoration-none">
                                    {{ $iv->title }}
                                </a>
                            </h4>

                            <div class="mb-3 d-flex align-items-baseline">
                                <span class="text-danger fw-extrabold display-6 fs-3 lh-1 me-2">
                                    {{ $iv->formatted_price }}
                                </span>
                            </div>

                            <div class="row g-2 mb-3 py-2 border-top border-bottom border-secondary border-opacity-25">
                                <div class="col-6">
                                    <div class="d-flex align-items-center text-light small">
                                        <i class="bi bi-speedometer2 text-danger me-2"></i>
                                        <span>{{ $iv->formatted_mileage }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center text-light small">
                                        <i class="bi bi-award text-danger me-2"></i>
                                        <span>Grade {{ $iv->auction_grade ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center text-light small">
                                        <i class="bi bi-fuel-pump text-danger me-2"></i>
                                        <span>{{ $iv->fuel_type ?? 'Petrol' }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center text-light small">
                                        <i class="bi bi-globe text-danger me-2"></i>
                                        <span>Direct {{ $iv->country_source ?? 'Japan' }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($iv->description)
                                <p class="text-secondary small mb-3 flex-grow-1" style="line-height: 1.5;">
                                    {{ Str::limit($iv->description, 85) }}
                                </p>
                            @else
                                <div class="flex-grow-1"></div>
                            @endif

                            {{-- Actions --}}
                            <div class="mt-auto pt-2 d-flex gap-2">
                                <a href="{{ route('import-cars.show', $iv->id) }}" 
                                   class="btn btn-outline-light flex-grow-1 rounded-pill py-2 fw-semibold text-center small">
                                    <i class="bi bi-file-text me-1"></i> Full Details
                                </a>
                                <a href="https://wa.me/94719114304?text={{ urlencode('Hello RN Enterprises, I am interested in Personal Import for: ' . $iv->title . ' (' . $iv->year . ' ' . $iv->condition . ' Grade ' . ($iv->auction_grade ?? 'N/A') . ') estimated at ' . $iv->formatted_price . '. Link: ' . route('import-cars.show', $iv->id)) }}" 
                                   target="_blank" 
                                   class="btn btn-danger rounded-pill px-3 py-2 fw-semibold d-flex align-items-center justify-content-center"
                                   title="Inquire via WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $importVehicles->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5 my-5">
            <div class="text-secondary mb-3"><i class="bi bi-airplane-engines display-1"></i></div>
            <h4 class="text-white fw-bold">No Personal Import Vehicles Found</h4>
            <p class="text-secondary">Try adjusting your filters or contact our import specialists directly for custom vehicle imports.</p>
            <a href="{{ route('import-cars.index') }}" class="btn btn-outline-danger rounded-pill px-4 me-2">Reset Filters</a>
            <a href="https://wa.me/94719114304" target="_blank" class="btn btn-success rounded-pill px-4">Chat on WhatsApp</a>
        </div>
    @endif

</div>

@endsection
