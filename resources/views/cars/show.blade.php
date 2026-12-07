@extends('layout')

@section('title', $vehicle->title . ' for Sale in Sri Lanka' . ($vehicle->price ? ' – Rs. ' . number_format($vehicle->price) : '') . ' | RN Enterprises')
@section('meta_description', \App\Support\Seo::vehicleDescription($vehicle, 'For sale at RN Enterprises PVT LTD, Akuressa. View photos, specs and price.'))
@section('og_type', 'product')
@section('og_image', $vehicle->featured_image_url)

@push('structured_data')
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::carSchema($vehicle, route('cars.show', $vehicle->id), 'https://schema.org/InStock')) !!}
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::breadcrumbs(['Home' => url('/'), 'Cars for Sale' => route('cars.index'), $vehicle->title => null])) !!}
@endpush

@section('content')

{{-- Breadcrumbs --}}
<div class="bg-dark py-3 border-bottom border-secondary border-opacity-25">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none"><i class="bi bi-house me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cars.index') }}" class="text-secondary text-decoration-none">Browse Cars</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cars.index', ['brand' => $vehicle->brand]) }}" class="text-secondary text-decoration-none">{{ $vehicle->brand }}</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $vehicle->model }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        {{-- =========================================
             LEFT SIDE: Large Main Image + Gallery
        ========================================= --}}
        <div class="col-lg-7">
            @php
                $galleryImages = $vehicle->images->isNotEmpty()
                    ? $vehicle->images
                    : collect([(object)[
                        'id' => 0,
                        'image_url' => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=1200&q=80',
                        'is_primary' => true
                    ]]);
            @endphp

            <div class="vehicle-gallery-wrapper">
                {{-- Main Image Box --}}
                <div class="main-gallery-viewport position-relative rounded-4 overflow-hidden border border-secondary border-opacity-25 shadow-lg bg-black">
                    <img id="mainVehicleImage"
                         src="{{ $galleryImages->first()->image_url }}"
                         alt="{{ $vehicle->title }}"
                         class="main-vehicle-display-img w-100">

                    {{-- Badges overlay --}}
                    <div class="position-absolute top-0 start-0 p-3 d-flex gap-2">
                        <span class="badge bg-danger px-3 py-2 rounded-pill fw-semibold">{{ $vehicle->condition }}</span>
                        <span class="badge bg-dark border border-secondary px-3 py-2 rounded-pill">{{ $vehicle->year }}</span>
                        @if($vehicle->status !== 'Active')
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">{{ $vehicle->status }}</span>
                        @endif
                    </div>

                    {{-- Prev / Next Navigation Buttons --}}
                    @if($galleryImages->count() > 1)
                        <button type="button" class="gallery-nav-btn prev-btn" id="prevGalleryBtn" aria-label="Previous Image">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="gallery-nav-btn next-btn" id="nextGalleryBtn" aria-label="Next Image">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    @endif

                    {{-- Image Counter --}}
                    <div class="position-absolute bottom-0 end-0 p-3">
                        <span class="badge bg-dark bg-opacity-75 text-white px-3 py-2 rounded-pill" id="imageCounterBadge">
                            <i class="bi bi-camera me-1"></i> <span id="currentImageIdx">1</span> / {{ $galleryImages->count() }}
                        </span>
                    </div>
                </div>

                {{-- Thumbnails Row --}}
                @if($galleryImages->count() > 1)
                    <div class="gallery-thumbnails-strip mt-3 d-flex gap-2 overflow-auto pb-2">
                        @foreach($galleryImages as $index => $img)
                            <div class="thumb-box {{ $index === 0 ? 'active-thumb' : '' }}"
                                 data-index="{{ $index }}"
                                 data-src="{{ $img->image_url }}">
                                <img src="{{ $img->image_url }}" alt="Thumbnail {{ $index + 1 }}" class="thumb-img">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Vehicle Seller Description --}}
            <div class="card bg-dark border border-secondary border-opacity-25 rounded-4 shadow-sm mt-4">
                <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3">
                    <h5 class="text-white fw-bold mb-0"><i class="bi bi-card-text text-danger me-2"></i>Seller's Description & Notes</h5>
                </div>
                <div class="card-body p-4 text-light">
                    @if($vehicle->description)
                        <div class="vehicle-description-text lh-lg" style="white-space: pre-line;">
                            {{ $vehicle->description }}
                        </div>
                    @else
                        <p class="text-secondary mb-0">No specific description provided. Please contact RN Enterprises showroom for full history, inspection reports, and maintenance records.</p>
                    @endif

                    <div class="row g-3 mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-secondary small">
                                <i class="bi bi-check2-circle text-danger fs-5 me-2"></i> 100% Genuine Mileage
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-secondary small">
                                <i class="bi bi-file-earmark-check text-danger fs-5 me-2"></i> Clear Legal Title
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-secondary small">
                                <i class="bi bi-truck text-danger fs-5 me-2"></i> Islandwide Delivery
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- =========================================
             RIGHT SIDE: Specifications, Price, Contact
        ========================================= --}}
        <div class="col-lg-5">

            <div class="detail-sidebar-card p-4 rounded-4 border border-secondary border-opacity-25 shadow-sm" style="background: #111111;">

                {{-- Header info --}}
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 px-3 py-1 rounded-pill fw-semibold">
                        {{ $vehicle->brand }} &bull; {{ $vehicle->model }}
                    </span>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle" id="shareBtn" title="Share listing">
                        <i class="bi bi-share"></i>
                    </button>
                </div>

                <h1 class="text-white fw-bold h3 mb-2">{{ $vehicle->title }}</h1>

                <div class="d-flex flex-wrap gap-3 align-items-center text-secondary small mb-3">
                    <span><i class="bi bi-calendar3 me-1 text-danger"></i> Posted {{ $vehicle->created_at->format('M d, Y') }}</span>
                    <span><i class="bi bi-geo-alt me-1 text-danger"></i> {{ $vehicle->location }}</span>
                    <span><i class="bi bi-eye me-1 text-danger"></i> Ref #RN-{{ str_pad($vehicle->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>

                {{-- Price Display --}}
                <div class="price-container py-3 px-4 rounded-3 mb-4 bg-black border border-danger border-opacity-50">
                    <span class="text-secondary small text-uppercase tracking-wider d-block">Expected Price</span>
                    <div class="text-danger fw-extrabold display-6 mb-0">{{ $vehicle->formatted_price }}</div>
                    <small class="text-muted">Negotiable upon showroom physical inspection</small>
                </div>

                {{-- Action CTAs --}}
                <div class="d-grid gap-2 mb-4">
                    <a href="https://wa.me/94719114304?text={{ urlencode('Hello RN Enterprises, I am interested in: ' . $vehicle->title . ' (Ref #RN-' . str_pad($vehicle->id, 5, '0', STR_PAD_LEFT) . ') listed at ' . $vehicle->formatted_price . '. Link: ' . url()->current()) }}"
                       target="_blank" class="btn btn-success py-2 fw-semibold rounded-pill shadow-sm">
                        <i class="bi bi-whatsapp me-2"></i> Inquire via WhatsApp
                    </a>

                    <a href="tel:+94112345678" class="btn btn-danger py-2 fw-semibold rounded-pill shadow-sm">
                        <i class="bi bi-telephone-fill me-2"></i> Call RN Enterprises Showroom
                    </a>
                </div>

                {{-- Two-Column Specification Layout --}}
                <div class="specs-section">
                    <h5 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                        <i class="bi bi-info-circle text-danger me-2"></i>Vehicle Details
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-dark table-striped table-borderless vehicle-spec-table mb-0">
                            <tbody>
                                <tr>
                                    <th class="text-secondary fw-medium py-2" style="width: 45%;">Brand</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->brand }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Model</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->model }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Trim / Edition</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->trim ?: 'Standard Edition' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">YOM</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->year }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Transmission</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->transmission }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Condition</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->condition }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Fuel Type</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->fuel_type }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Body Type</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->body_type }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Mileage</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->formatted_mileage }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Engine Capacity</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->engine_capacity ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-medium py-2">Location</th>
                                    <td class="text-white fw-semibold py-2">: {{ $vehicle->location }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Showroom Trust Card --}}
                <div class="p-3 rounded-3 mt-4 bg-black border border-secondary border-opacity-25 text-secondary small">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-building text-danger me-2 fs-5"></i>
                        <strong class="text-white">RN Enterprises PVT LTD</strong>
                    </div>
                    <p class="mb-1">Showroom open Monday &ndash; Saturday: 8:30 AM to 6:30 PM.</p>
                    <p class="mb-0">Test drives and physical vehicle inspection available on prior appointment.</p>
                </div>

            </div>

        </div>

    </div>

    {{-- Related Vehicles Section --}}
    @if(isset($relatedVehicles) && $relatedVehicles->count() > 0)
        <div class="mt-5 pt-5 border-top border-secondary border-opacity-25">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="text-danger fw-bold text-uppercase small">MORE OPTIONS</span>
                    <h3 class="text-white fw-bold">Similar Available Vehicles</h3>
                </div>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">View All</a>
            </div>

            <div class="row g-4">
                @foreach($relatedVehicles as $relCar)
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="premium-car-card">
                            <div class="car-img-box">
                                <img src="{{ $relCar->featured_image_url }}" alt="{{ $relCar->title }}" class="car-img">
                                <span class="car-badge-year">{{ $relCar->year }}</span>
                            </div>
                            <div class="car-info-box">
                                <span class="car-brand-name">{{ $relCar->brand }} {{ $relCar->model }}</span>
                                <h4 class="car-name-title">
                                    <a href="{{ route('cars.show', $relCar->id) }}" class="text-white text-decoration-none">
                                        {{ Str::limit($relCar->title, 40) }}
                                    </a>
                                </h4>
                                <div class="car-footer-row mt-3">
                                    <div class="car-price">{{ $relCar->formatted_price }}</div>
                                    <a href="{{ route('cars.show', $relCar->id) }}" class="btn-card-action">
                                        <span>View</span> <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainImg = document.getElementById('mainVehicleImage');
    const thumbs = document.querySelectorAll('.thumb-box');
    const prevBtn = document.getElementById('prevGalleryBtn');
    const nextBtn = document.getElementById('nextGalleryBtn');
    const counterBadge = document.getElementById('currentImageIdx');

    if (!mainImg || thumbs.length === 0) return;

    let currentIndex = 0;
    const imagesList = Array.from(thumbs).map(t => t.getAttribute('data-src'));

    function updateGallery(index) {
        if (index < 0) index = imagesList.length - 1;
        if (index >= imagesList.length) index = 0;

        currentIndex = index;
        mainImg.style.opacity = '0.4';
        setTimeout(() => {
            mainImg.src = imagesList[currentIndex];
            mainImg.style.opacity = '1';
        }, 150);

        thumbs.forEach((thumb, i) => {
            if (i === currentIndex) {
                thumb.classList.add('active-thumb');
                thumb.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
            } else {
                thumb.classList.remove('active-thumb');
            }
        });

        if (counterBadge) {
            counterBadge.textContent = (currentIndex + 1);
        }
    }

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function () {
            const idx = parseInt(this.getAttribute('data-index'), 10);
            updateGallery(idx);
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            updateGallery(currentIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            updateGallery(currentIndex + 1);
        });
    }

    // Keyboard arrow keys
    document.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') updateGallery(currentIndex - 1);
        if (e.key === 'ArrowRight') updateGallery(currentIndex + 1);
    });

    // Share button
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
        shareBtn.addEventListener('click', function () {
            if (navigator.share) {
                navigator.share({
                    title: "{{ $vehicle->title }}",
                    text: "Check out this {{ $vehicle->title }} available at RN Enterprises PVT LTD!",
                    url: window.location.href,
                }).catch(() => {});
            } else {
                navigator.clipboard.writeText(window.location.href);
                alert('Vehicle listing URL copied to clipboard!');
            }
        });
    }
});
</script>
@endpush
