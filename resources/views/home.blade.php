@extends('layout')

@section('title', 'RN Enterprises PVT LTD | Cars for Sale & Vehicle Import in Sri Lanka')
@section('meta_description', 'RN Enterprises PVT LTD, Akuressa – brand new and reconditioned cars for sale, direct vehicle imports from Japan auctions and a free Sri Lanka vehicle import tax calculator. Call 0774884304.')

@section('content')

<div id="snowfall-overlay" class="snowfall-overlay" aria-hidden="true"></div>

<div class="santa-sleigh-track" aria-hidden="true">
    <div class="santa-sleigh-group">
        <div class="santa-sleigh-bob">
            <img src="{{ asset('images/santa-sleigh.png') }}" alt="" class="santa-sleigh-img" decoding="async">
        </div>
    </div>
</div>

<h1 class="visually-hidden">RN Enterprises PVT LTD – Cars for Sale, Vehicle Import &amp; Tax Calculator in Sri Lanka</h1>

{{-- Image Slider --}}
@php
    $slides = [
        ['img' => 'car1.png', 'title' => 'Find Your Dream Car',   'text' => 'Choose from our curated collection of verified quality vehicles in Sri Lanka.'],
        ['img' => 'car2.png', 'title' => 'Best Cars, Best Prices', 'text' => 'Competitive pricing with transparent documentation and aftersales peace of mind.'],
        ['img' => 'car3.jpg', 'title' => 'Drive Your Future',      'text' => 'Your next vehicle is waiting for you in our modern showroom.'],
    ];

    $brands = [
        ['img' => 'T.png', 'name' => 'Toyota'],
        ['img' => 'D.png',    'name' => 'DAIHATSU'],
        ['img' => 'HONDA.png',    'name' => 'HONDA'],
        ['img' => 'MITSUBISHI.png',      'name' => 'MITSUBISHI'],
        ['img' => 'V.png',      'name' => 'Volkswagen'],
        ['img' => 'N.png', 'name' => 'Nissan'],
        ['img' => 'AUDI.png',   'name' => 'Audi'],
        ['img' => 'SUZUKI.png', 'name' => 'Suzuki'],
        ['img' => 'FORD.png',   'name' => 'Ford'],
    ];

    $groups = [
        ['img' => 'RN ENTERPRISES.png', 'name' => 'RN Enterprises PVT LTD'],
        ['img' => 'LIYANAGE.png',       'name' => 'Liyanage Auto Traders'],
        ['img' => 'PATHIRANA.png',      'name' => 'Pathirana Auto Win'],
        ['img' => 'RN GEMS.png',        'name' => 'Rn Ceylon Gems'],
    ];

    $cars = $cars ?? \App\Models\Vehicle::where('status', 'Active')->with(['primaryImage', 'images'])->latest()->take(6)->get();
@endphp

{{-- Main Carousel Hero --}}
<div id="carSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

    <div class="carousel-indicators">
        @foreach($slides as $i => $slide)
            <button type="button"
                    data-bs-target="#carSlider"
                    data-bs-slide-to="{{ $i }}"
                    class="{{ $i === 0 ? 'active' : '' }}"
                    aria-label="Slide {{ $i + 1 }}"></button>
        @endforeach
    </div>

    <div class="carousel-inner">
        @foreach($slides as $i => $slide)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                <img src="{{ asset('images/' . $slide['img']) }}"
                     class="d-block w-100 slider-image"
                     alt="{{ $slide['title'] }}">

                <div class="carousel-caption">
                    <span class="badge bg-danger text-uppercase px-3 py-2 mb-3 rounded-pill fw-semibold">RN Enterprises PVT LTD</span>
                    <h2>{{ $slide['title'] }}</h2>
                    <p>{{ $slide['text'] }}</p>
                    <div class="carousel-btn-group mt-3 mt-md-4 d-flex flex-wrap justify-content-center gap-2 gap-md-3">
                        <a href="{{ url('/cars') }}" class="btn btn-danger btn-lg px-3 px-sm-4 rounded-pill shadow carousel-btn">Browse Available Cars</a>
                        <a href="{{ url('/contact') }}" class="btn btn-outline-light btn-lg px-3 px-sm-4 rounded-pill carousel-btn">Contact Showroom</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

</div>


{{-- Happy Customers Horizontal Slider Section (Placed right above Popular Car Brands) --}}
@if(isset($happyCustomers) && $happyCustomers->count() > 0)
<section class="happy-customers-section py-5 position-relative overflow-hidden" style="background: #080a0f; border-bottom: 1px solid rgba(255,255,255,0.06);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <span class="text-danger fw-bold text-uppercase small tracking-wide">
                    <i class="bi bi-heart-fill me-1"></i> DELIGHTED CLIENTS
                </span>
                <h2 class="text-white fw-bold display-6 mb-1">Happy Customers</h2>
                <p class="text-secondary mb-0 small">Handover moments of vehicles delivered with trust, transparency, and care</p>
            </div>

            <div class="d-flex align-items-center gap-2">
                {{-- Horizontal Slide Scroll Controls --}}
                <div class="customer-scroll-nav d-flex gap-2 me-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle customer-slider-btn" id="custSlidePrev" aria-label="Previous">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle customer-slider-btn" id="custSlideNext" aria-label="Next">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                {{-- Show More Button --}}
                <a href="{{ route('happy-customers.index') }}" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-semibold">
                    Show More <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        {{-- Horizontal Scrollable Track --}}
        <div class="customer-slider-track" id="customerSliderTrack">
            @foreach($happyCustomers as $customer)
                <div class="customer-slide-card" role="button" tabindex="0"
                     data-bs-toggle="modal" 
                     data-bs-target="#customerImageModal"
                     data-img="{{ $customer->image_url }}"
                     data-name="{{ $customer->name }}"
                     data-vehicle="{{ $customer->vehicle_name ?? '' }}"
                     data-story="{{ $customer->story ?? '' }}">
                    <div class="customer-img-container">
                        <img src="{{ $customer->image_url }}" alt="{{ $customer->name }}" class="customer-slide-img" loading="lazy">
                        <div class="customer-img-hover-overlay">
                            <i class="bi bi-arrows-fullscreen text-white fs-4"></i>
                        </div>
                        <div class="customer-handover-tag">
                            <i class="bi bi-patch-check-fill text-danger me-1"></i> Handover
                        </div>
                    </div>
                    <div class="customer-slide-info">
                        @if($customer->name)
                            <h6 class="customer-name text-white fw-bold mb-1 text-truncate">{{ $customer->name }}</h6>
                        @endif
                        @if($customer->vehicle_name)
                            <div class="customer-vehicle text-danger small fw-semibold text-truncate mb-1">
                                <i class="bi bi-car-front me-1"></i> {{ $customer->vehicle_name }}
                            </div>
                        @endif
                        @if($customer->story)
                            <p class="customer-story text-secondary small mb-0">
                                "{{ Str::limit($customer->story, 65) }}"
                            </p>
                        @endif
                        @if(!$customer->name && !$customer->vehicle_name && !$customer->story)
                            <div class="text-white-50 small fw-semibold text-uppercase tracking-wider">
                                Customer Delivery
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Happy Customer Lightbox / Modal Popup --}}
<div class="modal fade" id="customerImageModal" tabindex="-1" aria-labelledby="customerImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border border-secondary border-opacity-50 position-relative" style="background: #0d1117; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.85);">
            {{-- Close Button in Top Right Corner: Red Background with White Icon/Text --}}
            <button type="button" class="customer-modal-close-btn" data-bs-dismiss="modal" aria-label="Close" title="Close">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="modal-body p-0 position-relative text-center" style="background: #000;">
                <img id="modalCustomerImg" src="#" alt="Customer Photo" class="img-fluid w-100" style="max-height: 75vh; object-fit: contain;">
            </div>

            <div class="modal-footer d-flex justify-content-between align-items-center py-3 px-4 border-top border-secondary border-opacity-25" style="background: #11151e;">
                <div class="text-start">
                    <h5 class="text-white fw-bold mb-1" id="modalCustomerName"></h5>
                    <div class="text-danger small fw-semibold" id="modalCustomerVehicle"></div>
                    <p class="text-secondary small fst-italic mb-0 mt-1" id="modalCustomerStory"></p>
                </div>
                <button type="button" class="btn btn-danger btn-sm rounded-pill px-4 text-white fw-bold shadow-sm" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Popular Car Brands --}}
<section class="popular-brands">
    <div class="container">

        <div class="brands-title text-center mb-4">
            <span class="text-danger fw-bold text-uppercase small tracking-wide">TRUSTED MAKERS</span>
            <h2 class="text-dark fw-bold">Popular Car Brands</h2>
            <p class="text-muted">Explore verified vehicles from the world's most reputable automobile manufacturers</p>
        </div>

        <div class="brand-list">
            @foreach($brands as $brand)
                <a href="{{ url('/cars?brand=' . urlencode($brand['name'])) }}" class="brand-item">
                    <img src="{{ asset('images/brands/' . $brand['img']) }}" alt="{{ $brand['name'] }}" onerror="this.style.display='none'">
                    <span>{{ $brand['name'] }}</span>
                </a>
            @endforeach
        </div>

    </div>
</section>


{{-- Featured Vehicles (6 Cars Grid: 3 Desktop, 2 Tablet, 1 Mobile) --}}
<section class="featured-cars py-5 bg-black">
    <div class="container">

        <div class="featured-title text-center mb-5">
            <span class="section-label text-danger fw-bold text-uppercase tracking-wider">AVAILABLE CARS</span>
            <h2 class="text-white fw-bold display-6">Featured Showroom Inventory</h2>
            <p class="text-secondary mx-auto" style="max-width: 650px;">Handpicked selection of high quality Japanese and European vehicles currently in stock at RN Enterprises</p>
        </div>

        <div class="row g-4">
            @forelse($cars as $car)
                @php
                    $isObject = is_object($car);
                    $carId = $isObject ? $car->id : ($car['id'] ?? 1);
                    $carTitle = $isObject ? $car->title : ($car['name'] ?? 'Vehicle');
                    $carBrand = $isObject ? $car->brand : ($car['brand'] ?? '');
                    $carModel = $isObject ? $car->model : ($car['model'] ?? '');
                    $carYear = $isObject ? $car->year : ($car['year'] ?? '');
                    $carPrice = $isObject ? $car->formatted_price : ('Rs. ' . number_format($car['price'] ?? 0, 2));
                    $carFuel = $isObject ? $car->fuel_type : ($car['fuel'] ?? 'Petrol');
                    $carTrans = $isObject ? $car->transmission : ($car['transmission'] ?? 'Automatic');
                    $carMileage = $isObject ? $car->formatted_mileage : 'Verified';
                    $carLoc = $isObject ? $car->location : ($car['location'] ?? 'Colombo');
                    $carImg = $isObject ? $car->featured_image_url : ($car['image'] ?? 'https://images.unsplash.com/photo-1550355291-bbee04a92027');
                @endphp

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="premium-car-card">
                        <div class="car-img-box">
                            <img src="{{ $carImg }}" alt="{{ $carTitle }}" class="car-img" loading="lazy">
                            <span class="car-badge-year">{{ $carYear }}</span>
                            <span class="car-badge-condition">{{ $isObject ? $car->condition : 'Verified' }}</span>
                        </div>

                        <div class="car-info-box">
                            <div class="car-header">
                                <span class="car-brand-name">{{ $carBrand }} {{ $carModel }}</span>
                                <h3 class="car-name-title" title="{{ $carTitle }}">
                                    <a href="{{ url('/cars/' . $carId) }}" class="text-white text-decoration-none">
                                        {{ Str::limit($carTitle, 40) }}
                                    </a>
                                </h3>
                            </div>

                            <div class="car-specs-grid">
                                <div class="spec-pill">
                                    <i class="bi bi-speedometer2 text-danger"></i> {{ $carMileage }}
                                </div>
                                <div class="spec-pill">
                                    <i class="bi bi-fuel-pump text-danger"></i> {{ $carFuel }}
                                </div>
                                <div class="spec-pill">
                                    <i class="bi bi-gear-wide-connected text-danger"></i> {{ $carTrans }}
                                </div>
                                <div class="spec-pill">
                                    <i class="bi bi-geo-alt text-danger"></i> {{ $carLoc }}
                                </div>
                            </div>

                            <div class="car-footer-row">
                                <div class="price-wrap">
                                    <span class="price-label">Price</span>
                                    <div class="car-price">{{ $carPrice }}</div>
                                </div>

                                <a href="{{ url('/cars/' . $carId) }}" class="btn-card-action">
                                    <span>View Details</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted mb-3"><i class="bi bi-car-front display-3"></i></div>
                    <h4 class="text-white">No active vehicles listed at the moment.</h4>
                    <p class="text-secondary">Please check back soon or contact our sales team.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5 px-3">
            <a href="{{ url('/cars') }}" class="btn btn-outline-danger btn-lg px-4 px-md-5 py-3 rounded-pill fw-bold text-uppercase shadow-sm w-100 w-sm-auto text-wrap">
                Explore All Available Cars <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>

    </div>
</section>

{{-- Available Personal Import Vehicles Showcase (Placed right above Personal Vehicle Import Service) --}}
@if(isset($importVehicles) && $importVehicles->count() > 0)
<section class="import-vehicles-showcase py-5 position-relative" style="background: #090c12; border-top: 1px solid rgba(229, 9, 20, 0.25);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <span class="badge bg-danger text-white px-3 py-1 rounded-pill text-uppercase fw-bold mb-2">
                    <i class="bi bi-airplane-engines me-1"></i> Direct Auction & Permit Orders
                </span>
                <h2 class="text-white fw-bold display-6 mb-1">Personal Import Vehicles</h2>
                <p class="text-secondary mb-0 small">Import these premium Japanese & European vehicles directly under your personal permit or auction license</p>
            </div>

            <div>
                <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I would like to inquire about personal import vehicle orders.') }}"
                   target="_blank" class="btn btn-outline-light btn-sm px-4 rounded-pill fw-semibold shadow-sm">
                    <i class="bi bi-whatsapp text-success me-1"></i> Inquire Custom Model
                </a>
            </div>
        </div>

        <div class="row g-4">
            @foreach($importVehicles as $iv)
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="import-vehicle-card h-100 rounded-4 overflow-hidden border border-secondary border-opacity-25 d-flex flex-column">
                        {{-- Multi-image Slider / Carousel for this import vehicle --}}
                        <div class="position-relative" style="height: 250px; background: #000;">
                            @if($iv->images->count() > 1)
                                <div id="carouselImport_{{ $iv->id }}" class="carousel slide h-100" data-bs-ride="false">
                                    <div class="carousel-inner h-100">
                                        @foreach($iv->images as $idx => $img)
                                            <div class="carousel-item h-100 {{ $idx === 0 ? 'active' : '' }}">
                                                <img src="{{ $img->image_url }}" alt="{{ $iv->title }}" 
                                                     class="w-100 h-100 object-fit-cover import-vehicle-popup-img" 
                                                     style="cursor: pointer;"
                                                     data-bs-toggle="modal" data-bs-target="#importVehicleImageModal"
                                                     data-img="{{ $img->image_url }}"
                                                     data-title="{{ $iv->title }}"
                                                     data-badge="{{ $iv->year }} &bull; {{ $iv->condition }}"
                                                     data-grade="{{ $iv->auction_grade ? 'Grade: ' . $iv->auction_grade : '' }}"
                                                     data-price="{{ $iv->formatted_price }}"
                                                     data-images="{{ json_encode($iv->images->pluck('image_url')->toArray()) }}"
                                                     data-current-index="{{ $idx }}"
                                                     title="Click to zoom / view gallery">
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselImport_{{ $iv->id }}" data-bs-slide="prev" style="width: 12%; z-index: 6;">
                                        <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 18px; height: 18px;"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselImport_{{ $iv->id }}" data-bs-slide="next" style="width: 12%; z-index: 6;">
                                        <span class="carousel-control-next-icon" aria-hidden="true" style="width: 18px; height: 18px;"></span>
                                    </button>
                                </div>
                            @else
                                <img src="{{ $iv->featured_image_url }}" alt="{{ $iv->title }}" 
                                     class="w-100 h-100 object-fit-cover import-vehicle-popup-img" 
                                     style="cursor: pointer;"
                                     data-bs-toggle="modal" data-bs-target="#importVehicleImageModal"
                                     data-img="{{ $iv->featured_image_url }}"
                                     data-title="{{ $iv->title }}"
                                     data-badge="{{ $iv->year }} &bull; {{ $iv->condition }}"
                                     data-grade="{{ $iv->auction_grade ? 'Grade: ' . $iv->auction_grade : '' }}"
                                     data-price="{{ $iv->formatted_price }}"
                                     data-images="{{ json_encode([$iv->featured_image_url]) }}"
                                     data-current-index="0"
                                     title="Click to zoom / view gallery">
                            @endif

                            {{-- Year & Condition HIGHLIGHTED BADGES --}}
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
                                        <i class="bi bi-award-fill me-1"></i> Auction Grade: {{ $iv->auction_grade }}
                                    </span>
                                </div>
                            @endif

                            <div class="position-absolute bottom-0 end-0 m-3" style="z-index: 5;">
                                <span class="badge bg-black bg-opacity-75 text-light rounded-pill px-2 py-1 small">
                                    <i class="bi bi-images me-1"></i> {{ $iv->images->count() }} photos
                                </span>
                            </div>
                        </div>

                        {{-- Card Details --}}
                        <div class="p-4 d-flex flex-column flex-grow-1" style="background: #11151e;">
                            <div class="text-secondary small fw-semibold text-uppercase tracking-wider mb-1">
                                {{ $iv->brand }} &bull; {{ $iv->model }}
                            </div>

                            <h4 class="text-white fw-bold mb-2 fs-5 text-truncate" title="{{ $iv->title }}">
                                <a href="{{ route('import-cars.show', $iv->id) }}" class="text-white text-decoration-none hover-danger">
                                    {{ $iv->title }}
                                </a>
                            </h4>

                            {{-- Price Highlight with "Upwards" --}}
                            <div class="mb-3 d-flex align-items-baseline">
                                <span class="text-danger fw-extrabold display-6 fs-3 lh-1 me-2">
                                    {{ $iv->formatted_price }}
                                </span>
                            </div>

                            {{-- Key Specs Grid --}}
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

                            {{-- Action buttons: View Full Details & Inquire --}}
                            <div class="mt-auto pt-2 d-flex gap-2">
                                <a href="{{ route('import-cars.show', $iv->id) }}" 
                                   class="btn btn-outline-light flex-grow-1 rounded-pill py-2 fw-semibold text-center small">
                                    <i class="bi bi-file-text me-1"></i> Full Details
                                </a>
                                <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I am interested in Personal Import for: ' . $iv->title . ' (' . $iv->year . ' ' . $iv->condition . ' Grade ' . ($iv->auction_grade ?? 'N/A') . ') estimated at ' . $iv->formatted_price . '. Link: ' . route('import-cars.show', $iv->id)) }}"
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

        {{-- View All Personal Import Vehicles Button --}}
        <div class="text-center mt-5 px-3">
            <a href="{{ route('import-cars.index') }}" class="btn btn-outline-danger btn-lg px-4 px-md-5 py-3 rounded-pill fw-bold text-uppercase shadow-sm w-100 w-sm-auto text-wrap">
                <i class="bi bi-airplane-engines me-2"></i> View All Personal Import Vehicles ({{ App\Models\ImportVehicle::where('status', 'Active')->count() }}) <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Personal Vehicle Import Service --}}
<section class="personal-import-section py-5 position-relative overflow-hidden">
    <div class="container">
        <div class="import-card p-4 p-lg-5 rounded-4 border border-secondary border-opacity-25 position-relative">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-danger text-white border border-danger px-3 py-2 rounded-pill text-uppercase fw-bold mb-3 shadow-sm">
                        <i class="bi bi-airplane-engines me-1"></i> Direct Vehicle Import &bull; Since 2025
                    </span>
                    <h2 class="text-white fw-bold display-6 mb-3">
                        Personal Vehicle Import Service
                    </h2>
                    <p class="text-secondary lead fs-6 mb-4">
                        Looking to import your dream car directly under your name? We handle the entire process from Japan & Europe auctions, live bidding, pre-shipment inspection, customs clearance, documentation to doorstep delivery with 100% transparency.
                    </p>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-white">
                                <i class="bi bi-check-circle-fill text-danger me-2 fs-5"></i>
                                <span class="small fw-semibold">Live Auction Bidding</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-white">
                                <i class="bi bi-check-circle-fill text-danger me-2 fs-5"></i>
                                <span class="small fw-semibold">Genuine Auction Sheets</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center text-white">
                                <i class="bi bi-check-circle-fill text-danger me-2 fs-5"></i>
                                <span class="small fw-semibold">Full Customs & LC Support</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-danger btn-lg px-4 py-2 rounded-pill fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#personalImportModal">
                            <i class="bi bi-info-circle me-2"></i> How It Works
                        </button>
                        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I am interested in your Personal Vehicle Import service. Please share more details.') }}"
                           target="_blank" 
                           class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill fw-semibold shadow-sm">
                            <i class="bi bi-whatsapp text-success me-2"></i> Inquire via WhatsApp
                        </a>

                        {{-- Highlighted Big Counter Badge --}}
                        <div class="import-counter-highlight d-inline-flex align-items-center px-4 py-2 rounded-4 border border-danger border-opacity-50">
                            <div class="counter-pulse-dot me-3"></div>
                            <div class="d-flex align-items-baseline me-3">
                                <span class="import-counter-val text-danger fw-black display-6 lh-1" id="importCounter" data-target="200">0</span>
                                <span class="import-counter-plus text-danger fw-bold fs-2 lh-1 ms-1">+</span>
                            </div>
                            <div class="import-counter-text text-start">
                                <div class="text-white fw-bold small text-uppercase tracking-wider lh-sm">Vehicles</div>
                                <div class="text-secondary small fw-medium text-uppercase tracking-wider lh-sm" style="font-size: 0.72rem;">Imported</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="import-badge-box p-4 rounded-4 bg-black bg-opacity-60 border border-secondary border-opacity-25 text-center">
                        <div class="icon-circle bg-danger text-white mx-auto mb-3" style="width: 70px; height: 70px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                            <i class="bi bi-shield-fill-check fs-2"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-2">100% Direct & Transparent</h5>
                        <p class="text-secondary small mb-3">No hidden costs. Full auction report, real-time tracking, and certified mileage guaranteed.</p>
                        <a href="{{ url('/contact') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1">
                            Contact Import Team <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Personal Import Service Modal --}}
<div class="modal fade" id="personalImportModal" tabindex="-1" aria-labelledby="personalImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark text-white border border-secondary border-opacity-50">
            <div class="modal-header border-secondary border-opacity-25 pb-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle bg-danger text-white me-3" style="width: 44px; height: 44px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="bi bi-airplane-engines fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="personalImportModalLabel">Personal Vehicle Import Service</h5>
                        <small class="text-secondary">Step-by-step guide to importing your car through RN Enterprises</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-light mb-4">
                    Importing directly allows you to handpick your desired vehicle specifications, genuine mileage, color, and condition directly from premier auction houses in Japan and the UK with complete peace of mind.
                </p>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25 h-100">
                            <div class="text-danger fw-bold mb-1"><i class="bi bi-1-circle-fill me-2"></i> Vehicle Selection & Consultation</div>
                            <small class="text-secondary">Tell us your budget, model, and preferred specs. We provide current market pricing, duty estimates, and auction availability.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25 h-100">
                            <div class="text-danger fw-bold mb-1"><i class="bi bi-2-circle-fill me-2"></i> Auction Bidding & Inspection</div>
                            <small class="text-secondary">We review genuine auction grading sheets with professional translation and physical inspection before placing your live bid.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25 h-100">
                            <div class="text-danger fw-bold mb-1"><i class="bi bi-3-circle-fill me-2"></i> LC Opening & Shipping</div>
                            <small class="text-secondary">Complete Letter of Credit (LC) guidance, secure international bank remittance, and tracked freight shipping to Colombo / Hambantota port.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25 h-100">
                            <div class="text-danger fw-bold mb-1"><i class="bi bi-4-circle-fill me-2"></i> Customs Clearance & Delivery</div>
                            <small class="text-secondary">Hassle-free customs clearance, registration assistance, full detailing, and doorstep handover right to you.</small>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-3 border border-danger border-opacity-25 bg-danger bg-opacity-10 text-center">
                    <h6 class="text-white fw-bold mb-1">Ready to import your vehicle?</h6>
                    <p class="text-secondary small mb-3">Speak with our dedicated direct import specialists today for a free price calculation.</p>
                    <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I want to discuss importing a personal vehicle.') }}"
                       target="_blank" 
                       class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-whatsapp me-2"></i> Chat with Import Specialist
                    </a>
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <a href="{{ url('/contact') }}" class="btn btn-danger rounded-pill px-4">Contact Office</a>
            </div>
        </div>
    </div>
</div>

{{-- Personal Import Vehicle Image Lightbox / Modal Popup --}}
<div class="modal fade" id="importVehicleImageModal" tabindex="-1" aria-labelledby="importVehicleImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border border-secondary border-opacity-50 position-relative" style="background: #0d1117; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.85);">
            {{-- Close Button in Top Right Corner: Red Background with White Icon --}}
            <button type="button" class="customer-modal-close-btn" data-bs-dismiss="modal" aria-label="Close" title="Close" style="top: 15px; right: 15px; background: #e50914; color: #fff; width: 40px; height: 40px; border-radius: 50%; border: none; position: absolute; z-index: 1060; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.6); cursor: pointer; transition: transform 0.2s ease;">
                <i class="bi bi-x-lg fw-bold fs-5"></i>
            </button>

            <div class="modal-body p-0 position-relative text-center" style="background: #000; min-height: 350px; display: flex; align-items: center; justify-content: center;">
                <img id="modalImportVehicleImg" src="#" alt="Vehicle Photo" class="img-fluid w-100" style="max-height: 75vh; object-fit: contain;">

                {{-- Previous Button --}}
                <button type="button" id="modalImportPrevBtn" class="btn btn-dark bg-opacity-75 position-absolute top-50 start-0 translate-middle-y ms-2 rounded-circle p-0" style="width: 44px; height: 44px; z-index: 1055; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center;" title="Previous Image">
                    <i class="bi bi-chevron-left text-white fs-4"></i>
                </button>

                {{-- Next Button --}}
                <button type="button" id="modalImportNextBtn" class="btn btn-dark bg-opacity-75 position-absolute top-50 end-0 translate-middle-y me-2 rounded-circle p-0" style="width: 44px; height: 44px; z-index: 1055; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center;" title="Next Image">
                    <i class="bi bi-chevron-right text-white fs-4"></i>
                </button>

                {{-- Image Counter Badge --}}
                <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3" style="z-index: 1055;">
                    <span id="modalImportCounterBadge" class="badge bg-black bg-opacity-75 text-white px-3 py-1 rounded-pill small border border-secondary border-opacity-50">
                        1 / 1
                    </span>
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between align-items-center py-3 px-4 border-top border-secondary border-opacity-25" style="background: #11151e;">
                <div class="text-start">
                    <h5 class="text-white fw-bold mb-1" id="modalImportVehicleTitle"></h5>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold small" id="modalImportVehicleBadge"></span>
                        <span class="badge bg-dark text-warning border border-warning border-opacity-50 rounded-pill px-3 py-1 small fw-bold" id="modalImportVehicleGrade"></span>
                        <span class="text-danger fw-bold fs-6 ms-1" id="modalImportVehiclePrice"></span>
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm rounded-pill px-4 text-white fw-bold shadow-sm" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Our Group --}}
<section class="our-group">
    <div class="container">

        <div class="group-title text-center mb-4">
            <span class="text-danger fw-bold text-uppercase small tracking-wide">ENTERPRISE NETWORK</span>
            <h2 class="text-white fw-bold">Our Group</h2>
            <p class="text-secondary">Discover our diversified and trusted group of businesses</p>
        </div>

        <div class="group-list">
            @foreach($groups as $group)
                <div class="group-item">
                    <img src="{{ asset('images/brands/' . $group['img']) }}" alt="{{ $group['name'] }}" onerror="this.style.display='none'">
                    <span>{{ $group['name'] }}</span>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- About RN Enterprises Preview --}}
<section class="py-5 bg-dark border-top border-secondary border-opacity-25">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-danger fw-bold text-uppercase tracking-wider">ABOUT RN ENTERPRISES</span>
                <h2 class="text-white fw-bold mt-2 display-6">Excellence in Automobile Sales & Import Solutions</h2>
                <p class="text-secondary mt-3 lh-lg">
                    RN Enterprises PVT LTD has established a reputation for integrity, reliability, and unparalleled quality in the Sri Lankan automotive market. We specialize in Japanese and European brand new and reconditioned vehicle sales, offering comprehensive inspection, genuine mileage certification, and dedicated aftersales support.
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-0">Certified Quality</h6>
                                <small class="text-secondary">100% Inspected Cars</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="icon-circle bg-danger text-white me-3">
                                <i class="bi bi-patch-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-white mb-0">Transparent Deals</h6>
                                <small class="text-secondary">Genuine Auction Sheets</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ url('/about') }}" class="btn btn-danger px-4 py-2 rounded-pill fw-semibold">Learn More About Us</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative rounded-4 overflow-hidden shadow-lg border border-secondary border-opacity-25">
                    <img src="https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=800&q=80" alt="Showroom" class="w-100 h-100 object-fit-cover" style="min-height: 380px;">
                    <div class="position-absolute bottom-0 start-0 end-0 p-4 bg-dark bg-opacity-75 backdrop-blur">
                        <h5 class="text-white mb-1">Akuressa Showroom</h5>
                        <p class="text-secondary small mb-0">Visit us today to test drive your preferred vehicle</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const counterEl = document.getElementById('importCounter');
        if (!counterEl) return;

        let started = false;
        const target = parseInt(counterEl.getAttribute('data-target') || '200', 10);
        const duration = 2000; // 2 seconds

        function animateCounter() {
            const startTime = performance.now();

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                // Ease out quad
                const easeOut = 1 - (1 - progress) * (1 - progress);
                const current = Math.floor(easeOut * target);

                counterEl.textContent = current;

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    counterEl.textContent = target;
                }
            }

            requestAnimationFrame(update);
        }

        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && !started) {
                    started = true;
                    animateCounter();
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.3
        });

        observer.observe(counterEl);

        // Happy Customer Slider Controls & Continuous Seamless Auto Sliding
        const track = document.getElementById('customerSliderTrack');
        const prevBtn = document.getElementById('custSlidePrev');
        const nextBtn = document.getElementById('custSlideNext');

        if (track) {
            const scrollAmount = 320;
            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    pauseAutoSlide();
                    track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                });
            }
            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    pauseAutoSlide();
                    track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                });
            }

            let isInteracting = false;
            let resumeTimeout = null;
            const scrollSpeed = 0.85; // Smooth continuous motion

            function pauseAutoSlide() {
                isInteracting = true;
                if (resumeTimeout) clearTimeout(resumeTimeout);
                resumeTimeout = setTimeout(() => {
                    isInteracting = false;
                }, 3000); // Resume 3s after interaction
            }

            // Pause on hover or user drag/touch
            track.addEventListener('mouseenter', () => { isInteracting = true; });
            track.addEventListener('mouseleave', () => { isInteracting = false; });
            track.addEventListener('mousedown', pauseAutoSlide);
            track.addEventListener('touchstart', pauseAutoSlide, { passive: true });

            function loopSlide() {
                if (!isInteracting) {
                    const maxScroll = track.scrollWidth - track.clientWidth;
                    if (maxScroll > 5) {
                        // When it reaches the very end, wrap smoothly to the start so all items keep rotating
                        if (track.scrollLeft >= maxScroll - 1) {
                            track.scrollLeft = 0;
                        } else {
                            track.scrollLeft += scrollSpeed;
                        }
                    }
                }
                requestAnimationFrame(loopSlide);
            }

            requestAnimationFrame(loopSlide);
        }

        // Happy Customer Modal Popup trigger
        const customerModal = document.getElementById('customerImageModal');
        if (customerModal) {
            customerModal.addEventListener('show.bs.modal', function (event) {
                const card = event.relatedTarget;
                if (!card) return;

                const imgUrl = card.getAttribute('data-img');
                const name = card.getAttribute('data-name');
                const vehicle = card.getAttribute('data-vehicle');
                const story = card.getAttribute('data-story');

                document.getElementById('modalCustomerImg').src = imgUrl;
                document.getElementById('modalCustomerName').textContent = name || '';
                
                const vehicleEl = document.getElementById('modalCustomerVehicle');
                if (vehicle) {
                    vehicleEl.innerHTML = '<i class="bi bi-car-front-fill me-1"></i> ' + vehicle;
                    vehicleEl.style.display = 'block';
                } else {
                    vehicleEl.style.display = 'none';
                }

                const storyEl = document.getElementById('modalCustomerStory');
                if (story) {
                    storyEl.textContent = '"' + story + '"';
                    storyEl.style.display = 'block';
                } else {
                    storyEl.style.display = 'none';
                }
            });
        }

        // Personal Import Vehicle Image Modal Popup trigger
        const importVehicleModal = document.getElementById('importVehicleImageModal');
        if (importVehicleModal) {
            let activeImageList = [];
            let activeImageIndex = 0;

            const modalImgEl = document.getElementById('modalImportVehicleImg');
            const prevBtn = document.getElementById('modalImportPrevBtn');
            const nextBtn = document.getElementById('modalImportNextBtn');
            const counterEl = document.getElementById('modalImportCounterBadge');

            function updateModalImageView() {
                if (!activeImageList || activeImageList.length === 0) return;
                
                modalImgEl.src = activeImageList[activeImageIndex];
                
                if (counterEl) {
                    counterEl.textContent = `${activeImageIndex + 1} / ${activeImageList.length}`;
                    counterEl.style.display = activeImageList.length > 1 ? 'inline-block' : 'none';
                }

                if (prevBtn && nextBtn) {
                    if (activeImageList.length > 1) {
                        prevBtn.style.display = 'flex';
                        nextBtn.style.display = 'flex';
                    } else {
                        prevBtn.style.display = 'none';
                        nextBtn.style.display = 'none';
                    }
                }
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (activeImageList.length > 1) {
                        activeImageIndex = (activeImageIndex - 1 + activeImageList.length) % activeImageList.length;
                        updateModalImageView();
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (activeImageList.length > 1) {
                        activeImageIndex = (activeImageIndex + 1) % activeImageList.length;
                        updateModalImageView();
                    }
                });
            }

            importVehicleModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) return;

                const imgUrl = trigger.getAttribute('data-img');
                const title = trigger.getAttribute('data-title');
                const badge = trigger.getAttribute('data-badge');
                const grade = trigger.getAttribute('data-grade');
                const price = trigger.getAttribute('data-price');
                const imagesJson = trigger.getAttribute('data-images');
                const initialIdx = parseInt(trigger.getAttribute('data-current-index') || '0', 10);

                try {
                    activeImageList = imagesJson ? JSON.parse(imagesJson) : [imgUrl];
                } catch(err) {
                    activeImageList = [imgUrl];
                }

                activeImageIndex = (!isNaN(initialIdx) && initialIdx >= 0 && initialIdx < activeImageList.length) ? initialIdx : 0;

                updateModalImageView();

                document.getElementById('modalImportVehicleTitle').textContent = title || '';
                document.getElementById('modalImportVehicleBadge').innerHTML = badge || '';
                
                const gradeEl = document.getElementById('modalImportVehicleGrade');
                if (grade && grade.trim() !== '') {
                    gradeEl.textContent = grade;
                    gradeEl.style.display = 'inline-block';
                } else {
                    gradeEl.style.display = 'none';
                }

                const priceEl = document.getElementById('modalImportVehiclePrice');
                if (price) {
                    priceEl.textContent = price;
                    priceEl.style.display = 'inline-block';
                } else {
                    priceEl.style.display = 'none';
                }
            });
        }
    });
</script>
@endpush

@endsection