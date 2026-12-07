@extends('layout')

@section('title', 'Import ' . $vehicle->title . ' to Sri Lanka – Japan Auction | RN Enterprises')
@section('meta_description', \App\Support\Seo::vehicleDescription($vehicle, 'Direct personal import to Sri Lanka by RN Enterprises PVT LTD. Auction grade, photos and price.'))
@section('og_type', 'product')
@section('og_image', $vehicle->featured_image_url)

@push('structured_data')
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::carSchema($vehicle, route('import-cars.show', $vehicle->id), 'https://schema.org/PreOrder')) !!}
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::breadcrumbs(['Home' => url('/'), 'Import Vehicles' => route('import-cars.index'), $vehicle->title => null])) !!}
@endpush

@section('content')

{{-- Breadcrumb & Top Banner --}}
<div class="py-3 bg-dark border-bottom border-secondary border-opacity-25">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none"><i class="bi bi-house me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('import-cars.index') }}" class="text-secondary text-decoration-none">Personal Import Vehicles</a></li>
                <li class="breadcrumb-item"><a href="{{ route('import-cars.index', ['brand' => $vehicle->brand]) }}" class="text-secondary text-decoration-none">{{ $vehicle->brand }}</a></li>
                <li class="breadcrumb-item active text-danger" aria-current="page">{{ $vehicle->model }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">

    {{-- Highlight Notice Banner: Distinction from Showroom Inventory --}}
    <div class="p-4 rounded-4 mb-5 position-relative overflow-hidden" 
         style="background: linear-gradient(135deg, rgba(229, 9, 20, 0.22) 0%, rgba(13, 17, 23, 0.95) 85%); border: 1px solid rgba(229, 9, 20, 0.45); box-shadow: 0 10px 30px rgba(0,0,0,0.4);">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-danger text-white rounded-circle me-3 d-flex align-items-center justify-content-center shadow" style="width: 52px; height: 52px; min-width: 52px;">
                    <i class="bi bi-airplane-engines fs-4"></i>
                </div>
                <div>
                    <span class="badge bg-danger text-white px-3 py-1 rounded-pill fw-bold text-uppercase small mb-1">
                        Direct Import Order
                    </span>
                    <h5 class="text-white fw-bold mb-1">Personal Import Vehicle Unit</h5>
                    <p class="text-secondary small mb-0">
                        This vehicle is sourced directly from international auctions & supplier stock in <strong>{{ $vehicle->country_source ?? 'Japan' }}</strong> for personal permit holders and custom orders.
                    </p>
                </div>
            </div>

            <div>
                <a href="https://wa.me/94719114304?text={{ urlencode('Hello RN Enterprises, I want to discuss importing: ' . $vehicle->title . ' (' . $vehicle->year . ' ' . $vehicle->condition . ' Grade ' . ($vehicle->auction_grade ?? 'N/A') . '). Estimated price: ' . $vehicle->formatted_price) }}" 
                   target="_blank" class="btn btn-danger px-4 py-2 rounded-pill fw-bold shadow">
                    <i class="bi bi-whatsapp me-2"></i> Inquire Direct Import
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- LEFT COLUMN: Image Gallery & Auction Information --}}
        <div class="col-lg-7">

            @php
                $gallery = $vehicle->images->isNotEmpty() 
                    ? $vehicle->images 
                    : collect([(object)[
                        'id' => 0,
                        'image_url' => $vehicle->featured_image_url,
                        'is_primary' => true
                    ]]);
            @endphp

            {{-- Main Large Image View --}}
            <div class="position-relative rounded-4 overflow-hidden border border-secondary border-opacity-25 shadow-lg bg-black" style="min-height: 420px;">
                <img id="mainImportVehicleImg" 
                     src="{{ $gallery->first()->image_url }}" 
                     alt="{{ $vehicle->title }}" 
                     class="w-100 object-fit-contain" 
                     style="height: 450px; background: #000; cursor: pointer;"
                     data-bs-toggle="modal" data-bs-target="#importZoomModal"
                     title="Click to zoom image">

                {{-- Badges Overlay --}}
                <div class="position-absolute top-0 start-0 m-3 d-flex flex-wrap gap-2" style="z-index: 5;">
                    <span class="badge bg-danger text-white rounded-pill px-3 py-2 fw-black shadow-sm fs-6">
                        {{ $vehicle->year }}
                    </span>
                    <span class="badge bg-white text-dark rounded-pill px-3 py-2 fw-black shadow-sm text-uppercase fs-6">
                        {{ $vehicle->condition }}
                    </span>
                </div>

                @if($vehicle->auction_grade)
                    <div class="position-absolute bottom-0 start-0 m-3" style="z-index: 5;">
                        <span class="badge bg-dark bg-opacity-85 text-warning border border-warning border-opacity-50 rounded-pill px-3 py-2 fw-bold shadow-sm">
                            <i class="bi bi-award-fill me-1"></i> Auction Grade: {{ $vehicle->auction_grade }}
                        </span>
                    </div>
                @endif

                <div class="position-absolute bottom-0 end-0 m-3" style="z-index: 5;">
                    <span class="badge bg-black bg-opacity-75 text-white px-3 py-2 rounded-pill small border border-secondary border-opacity-50" id="importImgCounter">
                        <i class="bi bi-camera me-1"></i> 1 / {{ $gallery->count() }}
                    </span>
                </div>
            </div>

            {{-- Thumbnail strip --}}
            @if($gallery->count() > 1)
                <div class="d-flex gap-2 mt-3 overflow-auto pb-2">
                    @foreach($gallery as $idx => $gImg)
                        <div class="border rounded-3 overflow-hidden {{ $idx === 0 ? 'border-danger border-2' : 'border-secondary' }} import-thumb-item" 
                             style="width: 90px; height: 65px; min-width: 90px; cursor: pointer; background: #1a1a1a;"
                             onclick="changeMainImportImage('{{ $gImg->image_url }}', {{ $idx + 1 }}, this)">
                            <img src="{{ $gImg->image_url }}" alt="Thumb {{ $idx + 1 }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Import Auction Description & Notes --}}
            <div class="p-4 rounded-4 mt-4 border border-secondary border-opacity-25" style="background: #11151e;">
                <h5 class="text-white fw-bold mb-3 d-flex align-items-center">
                    <i class="bi bi-file-earmark-text text-danger me-2"></i> Auction Notes & Specification Summary
                </h5>
                @if($vehicle->description)
                    <div class="text-light lh-lg" style="white-space: pre-line;">
                        {{ $vehicle->description }}
                    </div>
                @else
                    <p class="text-secondary mb-0">
                        This vehicle is sourced through our verified Japanese auction channels. Complete auction grading sheet translation, physical pre-bidding inspection, and chassis verification are provided to the buyer before commitment.
                    </p>
                @endif
            </div>

            {{-- Step-by-Step Direct Import Process --}}
            <div class="p-4 rounded-4 mt-4 border border-secondary border-opacity-25" style="background: #0d1117;">
                <h5 class="text-white fw-bold mb-3 d-flex align-items-center">
                    <i class="bi bi-diagram-3-fill text-danger me-2"></i> How Your Personal Import Works
                </h5>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-black border border-secondary border-opacity-25 h-100">
                            <span class="badge bg-danger text-white rounded-pill mb-2">Step 1</span>
                            <h6 class="text-white fw-bold mb-1">Permit & Budget Consultation</h6>
                            <small class="text-secondary">We calculate estimated total import costs including CIF, duties, taxes, and port handling.</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-black border border-secondary border-opacity-25 h-100">
                            <span class="badge bg-danger text-white rounded-pill mb-2">Step 2</span>
                            <h6 class="text-white fw-bold mb-1">Live Auction Bidding & Inspection</h6>
                            <small class="text-secondary">Direct access to USS, CAA, and TAA auctions with verified condition and genuine odometer reports.</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-black border border-secondary border-opacity-25 h-100">
                            <span class="badge bg-danger text-white rounded-pill mb-2">Step 3</span>
                            <h6 class="text-white fw-bold mb-1">LC Opening & Freight Shipping</h6>
                            <small class="text-secondary">We assist with banking documentation and track the vessel voyage directly to Colombo/Hambantota.</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-black border border-secondary border-opacity-25 h-100">
                            <span class="badge bg-danger text-white rounded-pill mb-2">Step 4</span>
                            <h6 class="text-white fw-bold mb-1">Customs Clearance & Doorstep Delivery</h6>
                            <small class="text-secondary">Hassle-free customs clearance, registration assistance, full detailing, and doorstep handover.</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: Vehicle Specs, Price & WhatsApp Contact --}}
        <div class="col-lg-5">

            <div class="p-4 rounded-4 border border-secondary border-opacity-25 shadow-lg position-sticky" style="top: 90px; background: #11151e;">
                
                {{-- Make & Model Badge --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-danger text-white px-3 py-1 rounded-pill fw-bold text-uppercase small">
                        {{ $vehicle->brand }} &bull; {{ $vehicle->model }}
                    </span>
                    <span class="text-secondary small">
                        Ref #IMP-{{ str_pad($vehicle->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <h1 class="text-white fw-bold h3 mb-3">{{ $vehicle->title }}</h1>

                {{-- Price Block with "Upwards" highlight --}}
                <div class="p-3 rounded-3 mb-4 bg-black border border-danger border-opacity-50">
                    <span class="text-secondary small text-uppercase tracking-wider d-block">Estimated Import Cost</span>
                    <div class="text-danger fw-extrabold display-6 mb-1">
                        {{ $vehicle->formatted_price }}
                    </div>
                    <small class="text-secondary">
                        <i class="bi bi-info-circle me-1 text-danger"></i> Estimated CIF & duty calculated based on current exchange rates and permit tariffs.
                    </small>
                </div>

                {{-- Comprehensive Specs Table --}}
                <h6 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                    <i class="bi bi-sliders text-danger me-2"></i> Key Import Specifications
                </h6>

                <div class="table-responsive mb-4">
                    <table class="table table-dark table-borderless table-striped small align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="text-secondary ps-3" style="width: 45%;">Year of Manufacture</th>
                                <td class="text-white fw-bold pe-3">{{ $vehicle->year }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Condition</th>
                                <td class="text-white fw-bold pe-3">
                                    <span class="badge bg-danger text-white">{{ $vehicle->condition }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Auction Grade</th>
                                <td class="text-warning fw-bold pe-3">
                                    <i class="bi bi-award-fill me-1"></i> {{ $vehicle->auction_grade ?? 'Verified Genuine' }}
                                </td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Mileage</th>
                                <td class="text-white fw-bold pe-3">{{ $vehicle->formatted_mileage }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Fuel Type</th>
                                <td class="text-white fw-bold pe-3">{{ $vehicle->fuel_type ?? 'Petrol' }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Transmission</th>
                                <td class="text-white fw-bold pe-3">{{ $vehicle->transmission ?? 'Automatic' }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Country of Source</th>
                                <td class="text-white fw-bold pe-3">{{ $vehicle->country_source ?? 'Japan' }}</td>
                            </tr>
                            <tr>
                                <th class="text-secondary ps-3">Import Channel</th>
                                <td class="text-white fw-bold pe-3">Direct Permit / Auction Order</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- CTAs --}}
                <div class="d-grid gap-2 mb-3">
                    <a href="https://wa.me/94719114304?text={{ urlencode('Hello RN Enterprises, I am interested in Personal Import for: ' . $vehicle->title . ' (' . $vehicle->year . ' ' . $vehicle->condition . ' Grade ' . ($vehicle->auction_grade ?? 'N/A') . '). Estimated price: ' . $vehicle->formatted_price . '. Link: ' . url()->current()) }}" 
                       target="_blank" class="btn btn-success py-3 fw-bold rounded-pill shadow-sm">
                        <i class="bi bi-whatsapp me-2 fs-5"></i> Inquire via WhatsApp
                    </a>
                    <a href="tel:+94774884304" class="btn btn-outline-light py-2 fw-semibold rounded-pill">
                        <i class="bi bi-telephone-fill me-2 text-danger"></i> Call Import Office
                    </a>
                    <a href="{{ route('tax-calculator') }}" class="btn btn-outline-danger py-2 fw-semibold rounded-pill">
                        <i class="bi bi-calculator-fill me-2"></i> Estimate Import Tax
                    </a>
                </div>

                {{-- Guarantee list --}}
                <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25 small text-secondary">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> 100% Genuine Auction Sheet Translation
                    </div>
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Transparent Duty & Bank LC Guidance
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-success me-2"></i> Handover Inspection & Islandwide Delivery
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- Similar Import Vehicles Section --}}
    @if(isset($similarVehicles) && $similarVehicles->count() > 0)
        <div class="mt-5 pt-5 border-top border-secondary border-opacity-25">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-danger text-white px-3 py-1 rounded-pill text-uppercase fw-bold mb-1">Alternative Models</span>
                    <h3 class="text-white fw-bold">Other Personal Import Vehicles</h3>
                </div>
                <a href="{{ route('import-cars.index') }}" class="btn btn-outline-danger btn-sm rounded-pill px-4">
                    View All Imports <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($similarVehicles as $sim)
                    <div class="col-lg-4 col-md-6">
                        <div class="import-vehicle-card h-100 rounded-4 overflow-hidden border border-secondary border-opacity-25 d-flex flex-column" style="background: #11151e;">
                            <div class="position-relative" style="height: 200px; background: #000;">
                                <img src="{{ $sim->featured_image_url }}" alt="{{ $sim->title }}" class="w-100 h-100 object-fit-cover">
                                <span class="position-absolute top-0 start-0 m-2 badge bg-danger">{{ $sim->year }}</span>
                                <span class="position-absolute top-0 end-0 m-2 badge bg-white text-dark">{{ $sim->condition }}</span>
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h6 class="text-white fw-bold mb-1 text-truncate">{{ $sim->title }}</h6>
                                <div class="text-danger fw-bold fs-5 mb-2">{{ $sim->formatted_price }}</div>
                                <a href="{{ route('import-cars.show', $sim->id) }}" class="btn btn-outline-light btn-sm rounded-pill mt-auto w-100">
                                    View Import Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

{{-- Lightbox Zoom Modal --}}
<div class="modal fade" id="importZoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border border-secondary border-opacity-50 position-relative" style="background: #000; border-radius: 16px; overflow: hidden;">
            <button type="button" class="btn btn-danger position-absolute top-0 end-0 m-3 rounded-circle" data-bs-dismiss="modal" aria-label="Close" style="width: 40px; height: 40px; z-index: 1060;">
                <i class="bi bi-x-lg text-white"></i>
            </button>
            <div class="modal-body p-0 text-center">
                <img id="zoomModalImg" src="{{ $gallery->first()->image_url }}" alt="{{ $vehicle->title }}" class="img-fluid" style="max-height: 85vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const totalImages = {{ $gallery->count() }};
    function changeMainImportImage(url, idx, el) {
        document.getElementById('mainImportVehicleImg').src = url;
        document.getElementById('zoomModalImg').src = url;
        
        const counter = document.getElementById('importImgCounter');
        if (counter) {
            counter.innerHTML = '<i class="bi bi-camera me-1"></i> ' + idx + ' / ' + totalImages;
        }

        document.querySelectorAll('.import-thumb-item').forEach(item => {
            item.classList.remove('border-danger', 'border-2');
            item.classList.add('border-secondary');
        });
        if (el) {
            el.classList.add('border-danger', 'border-2');
            el.classList.remove('border-secondary');
        }
    }
</script>
@endpush

@endsection
