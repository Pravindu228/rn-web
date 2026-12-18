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

@php
    $slides = ['car1.png', 'car2.png', 'car3.jpg'];

    $brands = [
        ['img' => 'T.png',          'name' => 'Toyota'],
        ['img' => 'D.png',          'name' => 'DAIHATSU'],
        ['img' => 'HONDA.png',      'name' => 'HONDA'],
        ['img' => 'MITSUBISHI.png', 'name' => 'MITSUBISHI'],
        ['img' => 'V.png',          'name' => 'Volkswagen'],
        ['img' => 'N.png',          'name' => 'Nissan'],
        ['img' => 'AUDI.png',       'name' => 'Audi'],
        ['img' => 'SUZUKI.png',     'name' => 'Suzuki'],
        ['img' => 'FORD.png',       'name' => 'Ford'],
    ];

    $groups = [
        ['img' => 'RN ENTERPRISES.png', 'name' => 'RN Enterprises PVT LTD'],
        ['img' => 'LIYANAGE.png',       'name' => 'Liyanage Auto Traders'],
        ['img' => 'PATHIRANA.png',      'name' => 'Pathirana Auto Win'],
        ['img' => 'RN GEMS.png',        'name' => 'Rn Ceylon Gems'],
    ];

    $services = [
        ['icon' => 'bi-car-front-fill',   'title' => 'Showroom cars',      'text' => 'Brand new and reconditioned vehicles, inspected and ready to drive away.', 'url' => url('/cars'),                  'cta' => 'Browse cars'],
        ['icon' => 'bi-airplane-engines', 'title' => 'Personal import',    'text' => 'We bid at Japanese auctions for you and handle LC, shipping and customs.', 'url' => url('/import-cars'),           'cta' => 'See imports'],
        ['icon' => 'bi-calculator-fill',  'title' => 'Tax calculator',     'text' => 'Customs duty, excise, VAT and every other line — worked out in seconds.', 'url' => route('tax-calculator'),       'cta' => 'Calculate tax'],
        ['icon' => 'bi-bank2',            'title' => 'Leasing calculator', 'text' => 'See your monthly rental before you visit the bank or leasing company.',    'url' => route('leasing-calculator'),   'cta' => 'Plan a lease'],
        ['icon' => 'bi-cash-coin',        'title' => 'Sell your car',      'text' => 'Get a fair, fast offer for your vehicle from a team you can trust.',      'url' => url('/sell-car'),              'cta' => 'Get an offer'],
        ['icon' => 'bi-chat-dots-fill',   'title' => 'Honest advice',      'text' => 'Not sure what to buy? Talk to us — we will point you to the right car.',   'url' => url('/contact'),               'cta' => 'Talk to us'],
    ];

    $importSteps = [
        ['title' => 'Choose & consult',        'text' => 'Tell us your budget, model and preferred specs. We share market prices, duty estimates and auction availability.'],
        ['title' => 'Auction bid & inspection', 'text' => 'We review genuine auction sheets with translation, inspect the car and place your live bid.'],
        ['title' => 'LC & shipping',           'text' => 'Letter of Credit guidance, secure bank remittance and tracked shipping to Colombo or Hambantota.'],
        ['title' => 'Clearance & handover',    'text' => 'Customs clearance, registration help, full detailing and handover to your doorstep.'],
    ];

    $tickerWords = ['Brand new', 'Reconditioned', 'Japan auction imports', 'Vehicle tax calculator', 'Leasing calculator', 'Islandwide delivery', 'Sell your car'];

    $cars = $cars ?? \App\Models\Vehicle::where('status', 'Active')->with(['primaryImage', 'images'])->latest()->take(6)->get();
@endphp

{{-- ================= HERO ================= --}}
<section class="rn-hero" aria-label="Welcome">
    <div class="rn-hero__slides" aria-hidden="true">
        @foreach($slides as $img)
            <div class="rn-hero__slide" style="background-image: url('{{ asset('images/' . $img) }}');"></div>
        @endforeach
    </div>

    <div class="container rn-relative">
      <div class="rn-hero__grid">
        <div class="rn-hero__content">
            <div class="rn-hero__kicker" data-reveal>
                <b>New</b> Free Sri Lanka vehicle tax calculator is live
            </div>
            <h1 class="rn-display" data-reveal style="--reveal-delay: 80ms">
                Cars for sale &amp; direct <span class="rn-grad-text">Japan imports</span> in Sri Lanka
            </h1>
            <p class="rn-lead" data-reveal style="--reveal-delay: 160ms">
                RN Enterprises PVT LTD brings you verified brand new and reconditioned vehicles,
                live auction imports under your own name, and honest numbers before you sign anything.
            </p>
            <div class="rn-hero__ctas" data-reveal style="--reveal-delay: 240ms">
                <a href="{{ url('/cars') }}" class="rn-btn rn-btn--primary rn-btn--lg">Browse available cars <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('tax-calculator') }}" class="rn-btn rn-btn--ghost rn-btn--lg"><i class="bi bi-calculator"></i> Calculate import tax</a>
            </div>
            <div class="rn-hero__stats" data-reveal style="--reveal-delay: 320ms">
                <div class="rn-hero__stat"><strong><span data-count="200">200</span>+</strong><span>Vehicles imported</span></div>
                <div class="rn-hero__stat"><strong>Japan</strong><span>Direct auction access</span></div>
                <div class="rn-hero__stat"><strong>7 days</strong><span>Open every day, 8:30–6:00</span></div>
            </div>
        </div>
        @if($heroCar = collect($cars)->first())
            <a href="{{ route('cars.show', $heroCar->id) }}" class="rn-hero__card" aria-label="Just arrived: {{ $heroCar->title }}">
                <div class="rn-hero__card-media">
                    <img src="{{ $heroCar->featured_image_url }}" alt="{{ $heroCar->title }}">
                    <span class="rn-badge rn-badge--red"><i class="bi bi-stars"></i> Just arrived</span>
                </div>
                <div class="rn-hero__card-body">
                    <div>
                        <small>{{ $heroCar->brand }} · {{ $heroCar->year }}</small>
                        <strong>{{ Str::limit($heroCar->title, 40) }}</strong>
                        <span class="price">{{ $heroCar->formatted_price }}</span>
                    </div>
                    <span class="rn-vcard__go" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                </div>
            </a>
        @endif
      </div>
    </div>
    <span class="rn-hero__scroll d-none d-md-block" aria-hidden="true"></span>
</section>

{{-- ================= QUICK SEARCH ================= --}}
<div class="container">
    <div class="rn-search" data-reveal>
        <div class="rn-search__tabs">
            <span class="rn-search__tab is-active"><i class="bi bi-car-front"></i> Showroom cars</span>
            <a class="rn-search__tab" href="{{ url('/import-cars') }}"><i class="bi bi-airplane"></i> Personal import</a>
            <a class="rn-search__tab" href="{{ route('tax-calculator') }}"><i class="bi bi-calculator"></i> Tax calculator</a>
            <a class="rn-search__tab" href="{{ route('leasing-calculator') }}"><i class="bi bi-bank2"></i> Leasing</a>
        </div>
        <form class="rn-search__grid" method="GET" action="{{ route('cars.index') }}" role="search" aria-label="Search cars">
            <div class="rn-search__field">
                <label for="hs-q">Make or model</label>
                <input id="hs-q" type="text" name="q" placeholder="Aqua, Vezel, Prado…">
            </div>
            <div class="rn-search__field">
                <label for="hs-brand">Brand</label>
                <select id="hs-brand" name="brand">
                    <option value="">Any brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand['name'] }}">{{ ucfirst(strtolower($brand['name'])) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="rn-search__field">
                <label for="hs-condition">Condition</label>
                <select id="hs-condition" name="condition">
                    <option value="">Any</option>
                    <option value="Brand New">Brand New</option>
                    <option value="Reconditioned">Reconditioned</option>
                    <option value="Used">Used</option>
                </select>
            </div>
            <div class="rn-search__field">
                <label for="hs-sort">Sort</label>
                <select id="hs-sort" name="sort">
                    <option value="latest">Newest listed</option>
                    <option value="price_asc">Price: low to high</option>
                    <option value="price_desc">Price: high to low</option>
                    <option value="year_desc">Year: newest</option>
                </select>
            </div>
            <button type="submit" class="rn-btn rn-btn--primary"><i class="bi bi-search"></i> Search</button>
        </form>
    </div>
</div>

{{-- ================= HAPPY CUSTOMERS ================= --}}
@if(isset($happyCustomers) && $happyCustomers->count() > 0)
<section class="rn-section rn-band rn-loves" aria-labelledby="customers-title">
    <div class="container">
        <div class="rn-section-head rn-section-head--split" data-reveal>
            <div>
                <span class="rn-eyebrow"><i class="bi bi-heart-fill"></i> Delighted clients</span>
                <h2 id="customers-title" class="rn-h2">Our <span class="rn-grad-text">happy customers</span></h2>
                <p class="rn-lead mb-0">Real handover moments at RN Enterprises — vehicles delivered with trust, transparency and care.</p>
            </div>
            <div class="rn-loves__meta">
                <div class="rn-loves__score">
                    <span class="rn-loves__stars" aria-hidden="true"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                    <span><strong>{{ $happyCustomers->count() }}+</strong> happy owners</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="rn-round-btn" id="custSlidePrev" aria-label="Previous customers"><i class="bi bi-chevron-left"></i></button>
                    <button type="button" class="rn-round-btn" id="custSlideNext" aria-label="Next customers"><i class="bi bi-chevron-right"></i></button>
                    <a href="{{ route('happy-customers.index') }}" class="rn-btn rn-btn--ghost ms-1">See all <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="rn-loves__viewport">
        <div class="rn-loves__track" id="customerSliderTrack">
            @foreach([false, true] as $isClone)
                @foreach($happyCustomers as $customer)
                    <div class="rn-story rn-loves__card" role="button"
                         tabindex="{{ $isClone ? '-1' : '0' }}"
                         @if($isClone) aria-hidden="true" data-clone @endif
                         data-bs-toggle="modal"
                         data-bs-target="#customerImageModal"
                         data-img="{{ $customer->image_url }}"
                         data-name="{{ $customer->name }}"
                         data-vehicle="{{ $customer->vehicle_name ?? '' }}"
                         data-story="{{ $customer->story ?? '' }}"
                         aria-label="View handover photo{{ $customer->name ? ' of ' . $customer->name : '' }}">
                        <img src="{{ $customer->image_url }}" alt="{{ $isClone ? '' : ($customer->name ?: 'Happy RN Enterprises customer') }}" loading="lazy">
                        <span class="rn-story__tag rn-badge rn-badge--glass"><i class="bi bi-patch-check-fill"></i> Handover</span>
                        <span class="rn-story__zoom" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                        <div class="rn-story__body">
                            <span class="rn-loves__stars rn-loves__stars--sm" aria-hidden="true"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                            <p class="rn-story__name">{{ $customer->name ?: 'Customer delivery' }}</p>
                            @if($customer->vehicle_name)
                                <div class="rn-story__car"><i class="bi bi-car-front-fill"></i> {{ $customer->vehicle_name }}</div>
                            @endif
                            @if($customer->story)
                                <p class="rn-story__quote">“{{ Str::limit($customer->story, 90) }}”</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
</section>

<div class="modal fade" id="customerImageModal" tabindex="-1" aria-labelledby="modalCustomerName" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0 position-relative text-center" style="background: #000;">
                <img id="modalCustomerImg" src="" alt="Customer photo" class="img-fluid w-100" style="max-height: 75vh; object-fit: contain;">
                <button type="button" class="rn-round-btn position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-footer justify-content-between p-3">
                <div>
                    <h2 class="h6 fw-bold mb-1" id="modalCustomerName"></h2>
                    <div class="rn-red small fw-semibold" id="modalCustomerVehicle"></div>
                    <p class="rn-muted small fst-italic mb-0 mt-1" id="modalCustomerStory"></p>
                </div>
                <button type="button" class="rn-btn rn-btn--ghost rn-btn--sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================= BRANDS ================= --}}
<section class="rn-section--tight" aria-labelledby="brands-title">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h2 id="brands-title" class="rn-eyebrow m-0">Shop by brand</h2>
            <a href="{{ url('/cars') }}" class="rn-muted text-decoration-none small">All brands <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="rn-marquee">
        <div class="rn-marquee__track">
            @foreach(array_merge($brands, $brands) as $i => $brand)
                <a href="{{ url('/cars?brand=' . urlencode($brand['name'])) }}" class="rn-brand" @if($i >= count($brands)) aria-hidden="true" tabindex="-1" @endif>
                    <span class="rn-brand__logo"><img src="{{ asset('images/brands/' . $brand['img']) }}" alt="{{ $brand['name'] }} logo" loading="lazy" onerror="this.style.display='none'"></span>
                    <strong>{{ ucfirst(strtolower($brand['name'])) }}</strong>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= FEATURED CARS ================= --}}
<section class="rn-section" aria-labelledby="featured-title">
    <div class="rn-glow" style="width: 520px; height: 520px; right: -200px; top: 0;"></div>
    <div class="container rn-relative">
        <div class="rn-section-head rn-section-head--split" data-reveal>
            <div>
                <span class="rn-eyebrow">In the showroom now</span>
                <h2 id="featured-title" class="rn-h2">Featured vehicles</h2>
                <p class="rn-lead mb-0">Hand-picked Japanese and European cars, in stock at RN Enterprises and ready for a test drive.</p>
            </div>
            <a href="{{ url('/cars') }}" class="rn-btn rn-btn--ghost">View full inventory <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4" data-reveal-group>
            @forelse($cars as $car)
                <div class="col-xl-4 col-md-6 col-12">
                    @include('partials.vehicle-card', ['car' => $car])
                </div>
            @empty
                <div class="col-12">
                    <div class="rn-empty">
                        <span class="rn-icon rn-icon--lg"><i class="bi bi-car-front"></i></span>
                        <h3 class="rn-h3">New stock arriving soon</h3>
                        <p class="rn-muted">Tell us what you're looking for and we'll find it for you.</p>
                        <a href="{{ url('/contact') }}" class="rn-btn rn-btn--primary mt-2">Contact the showroom</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= TICKER ================= --}}
<div class="rn-ticker-wrap" aria-hidden="true">
    <div class="rn-ticker">
        <div class="rn-ticker__track">
            @foreach(array_merge($tickerWords, $tickerWords) as $word)
                <span>{{ $word }}</span>
            @endforeach
        </div>
    </div>
</div>

{{-- ================= SERVICES ================= --}}
<section class="rn-section rn-section--alt rn-section--line" aria-labelledby="services-title">
    <div class="rn-grid-bg"></div>
    <div class="container rn-relative">
        <div class="rn-section-head rn-section-head--center" data-reveal>
            <span class="rn-eyebrow rn-eyebrow--center">Everything in one place</span>
            <h2 id="services-title" class="rn-h2">Buy, import, finance or sell — <span class="rn-grad-text">we handle it</span></h2>
            <p class="rn-lead mb-0">From the first question to the day you get the keys.</p>
        </div>
        <div class="row g-4" data-reveal-group>
            @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ $service['url'] }}" class="rn-card rn-card--pad rn-card--hover rn-feature text-decoration-none" data-reveal>
                        <span class="rn-icon"><i class="bi {{ $service['icon'] }}"></i></span>
                        <h3 class="rn-card__title">{{ $service['title'] }}</h3>
                        <p class="rn-card__text">{{ $service['text'] }}</p>
                        <span class="rn-tool__go mt-3">{{ $service['cta'] }} <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= PERSONAL IMPORT SERVICE ================= --}}
<section class="rn-section rn-band" aria-labelledby="import-service-title">
    <div class="rn-band__bg" style="background-image: url('{{ asset('images/car2.png') }}');"></div>
    <div class="container">
        <div class="rn-panel rn-panel--bare" data-reveal>
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="rn-badge rn-badge--red mb-3"><i class="bi bi-airplane-engines"></i> Direct vehicle import · since 2025</span>
                    <h2 id="import-service-title" class="rn-h2">Import your dream car <span class="rn-grad-text">under your own name</span></h2>
                    <p class="rn-lead">
                        We handle the whole journey from Japanese and European auctions: live bidding, pre-shipment inspection,
                        LC, customs clearance and doorstep delivery.
                    </p>
                    <ul class="rn-checks rn-checks--grid mb-4">
                        <li><i class="bi bi-check-circle-fill"></i> Live auction bidding</li>
                        <li><i class="bi bi-check-circle-fill"></i> Genuine auction sheets</li>
                        <li><i class="bi bi-check-circle-fill"></i> Full customs &amp; LC support</li>
                        <li><i class="bi bi-check-circle-fill"></i> No hidden costs</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <button type="button" class="rn-btn rn-btn--primary" data-bs-toggle="modal" data-bs-target="#personalImportModal">
                            <i class="bi bi-info-circle"></i> How it works
                        </button>
                        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I am interested in your Personal Vehicle Import service. Please share more details.') }}"
                           target="_blank" rel="noopener noreferrer" class="rn-btn rn-btn--ghost">
                            <i class="bi bi-whatsapp" style="color: var(--rn-whatsapp)"></i> Inquire via WhatsApp
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rn-counter mb-4">
                        <span class="rn-pulse"></span>
                        <strong><span id="importCounter" data-count="200">200</span>+</strong>
                        <span>Vehicles<br>imported</span>
                    </div>
                    <div class="rn-steps" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                        @foreach($importSteps as $step)
                            <div class="rn-step">
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['text'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Personal Import Service Modal --}}
<div class="modal fade" id="personalImportModal" tabindex="-1" aria-labelledby="personalImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rn-icon rn-icon--sm"><i class="bi bi-airplane-engines"></i></span>
                    <div>
                        <h2 class="modal-title h5 fw-bold mb-0" id="personalImportModalLabel">Personal Vehicle Import Service</h2>
                        <small class="rn-muted">Step by step: importing your car through RN Enterprises</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="rn-muted mb-4">
                    Importing directly lets you hand-pick the specification, genuine mileage, colour and condition from premier
                    auction houses in Japan and the UK, with complete peace of mind.
                </p>
                <div class="rn-steps">
                    @foreach($importSteps as $step)
                        <div class="rn-step">
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="rn-card rn-card--pad mt-4 text-center" style="border-color: var(--rn-red-line);">
                    <h3 class="h6 fw-bold mb-1">Ready to import your vehicle?</h3>
                    <p class="rn-muted small mb-3">Speak with our import specialists today for a free price calculation.</p>
                    <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I want to discuss importing a personal vehicle.') }}"
                       target="_blank" rel="noopener noreferrer" class="rn-btn rn-btn--whatsapp">
                        <i class="bi bi-whatsapp"></i> Chat with an import specialist
                    </a>
                </div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="rn-btn rn-btn--ghost rn-btn--sm" data-bs-dismiss="modal">Close</button>
                <a href="{{ url('/contact') }}" class="rn-btn rn-btn--primary rn-btn--sm">Contact office</a>
            </div>
        </div>
    </div>
</div>

{{-- ================= PERSONAL IMPORT VEHICLES ================= --}}
@if(isset($importVehicles) && $importVehicles->count() > 0)
<section class="rn-section rn-section--alt rn-section--line" aria-labelledby="import-vehicles-title">
    <div class="container">
        <div class="rn-section-head rn-section-head--split" data-reveal>
            <div>
                <span class="rn-eyebrow">Direct auction &amp; permit orders</span>
                <h2 id="import-vehicles-title" class="rn-h2">Personal import vehicles</h2>
                <p class="rn-lead mb-0">Import these Japanese and European vehicles directly under your personal permit.</p>
            </div>
            <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I would like to inquire about personal import vehicle orders.') }}"
               target="_blank" rel="noopener noreferrer" class="rn-btn rn-btn--ghost">
                <i class="bi bi-whatsapp" style="color: var(--rn-whatsapp)"></i> Ask for a custom model
            </a>
        </div>

        <div class="row g-4" data-reveal-group>
            @foreach($importVehicles as $iv)
                @php
                    $ivImages = $iv->images->count() ? $iv->images->pluck('image_url')->toArray() : [$iv->featured_image_url];
                @endphp
                <div class="col-xl-4 col-md-6 col-12">
                    <article class="rn-vcard" data-reveal>
                        <div class="rn-vcard__media">
                            <img src="{{ $iv->featured_image_url }}" alt="{{ $iv->title }}" loading="lazy" decoding="async">
                            <div class="rn-vcard__badges">
                                <div>
                                    <span class="rn-badge rn-badge--red">{{ $iv->year }}</span>
                                    <span class="rn-badge rn-badge--glass">{{ $iv->condition }}</span>
                                </div>
                                @if($iv->auction_grade)
                                    <span class="rn-badge rn-badge--gold"><i class="bi bi-award-fill"></i> {{ $iv->auction_grade }}</span>
                                @endif
                            </div>
                            <div class="rn-vcard__overlay">
                                <button type="button" class="rn-badge rn-badge--glass border-0" style="position: relative; z-index: 3; cursor: zoom-in;"
                                        data-bs-toggle="modal" data-bs-target="#importVehicleImageModal"
                                        data-img="{{ $iv->featured_image_url }}"
                                        data-title="{{ $iv->title }}"
                                        data-badge="{{ $iv->year }} &bull; {{ $iv->condition }}"
                                        data-grade="{{ $iv->auction_grade ? 'Grade: ' . $iv->auction_grade : '' }}"
                                        data-price="{{ $iv->formatted_price }}"
                                        data-images="{{ json_encode($ivImages) }}"
                                        aria-label="View photos of {{ $iv->title }}">
                                    <i class="bi bi-images"></i> {{ count($ivImages) }} {{ Str::plural('photo', count($ivImages)) }}
                                </button>
                                <span class="rn-badge rn-badge--glass"><i class="bi bi-globe2"></i> {{ $iv->country_source ?? 'Japan' }}</span>
                            </div>
                        </div>
                        <div class="rn-vcard__body">
                            <div>
                                <span class="rn-vcard__brand">{{ $iv->brand }} · {{ $iv->model }}</span>
                                <h3 class="rn-vcard__title" title="{{ $iv->title }}">
                                    <a href="{{ route('import-cars.show', $iv->id) }}">{{ Str::limit($iv->title, 48) }}</a>
                                </h3>
                            </div>
                            <div class="rn-vcard__specs">
                                <span class="rn-chip"><i class="bi bi-speedometer2"></i><span>{{ $iv->formatted_mileage }}</span></span>
                                <span class="rn-chip"><i class="bi bi-fuel-pump"></i><span>{{ $iv->fuel_type ?? 'Petrol' }}</span></span>
                                <span class="rn-chip"><i class="bi bi-award"></i><span>Grade {{ $iv->auction_grade ?? 'N/A' }}</span></span>
                                <span class="rn-chip"><i class="bi bi-airplane"></i><span>Direct {{ $iv->country_source ?? 'Japan' }}</span></span>
                            </div>
                            <div class="rn-vcard__foot">
                                <div>
                                    <span class="rn-vcard__price-label">Estimated price</span>
                                    <span class="rn-vcard__price">{{ $iv->formatted_price }}</span>
                                </div>
                                <div class="rn-vcard__actions">
                                    <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I am interested in Personal Import for: ' . $iv->title . ' (' . $iv->year . ' ' . $iv->condition . ' Grade ' . ($iv->auction_grade ?? 'N/A') . ') estimated at ' . $iv->formatted_price . '. Link: ' . route('import-cars.show', $iv->id)) }}"
                                       target="_blank" rel="noopener noreferrer" class="rn-btn rn-btn--whatsapp rn-btn--icon rn-btn--sm" style="--btn-h: 44px"
                                       aria-label="Inquire about {{ $iv->title }} on WhatsApp" title="Inquire via WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('import-cars.index') }}" class="rn-btn rn-btn--outline rn-btn--lg">Explore all import vehicles <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- Import vehicle photo viewer --}}
<div class="modal fade" id="importVehicleImageModal" tabindex="-1" aria-labelledby="modalImportVehicleTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-body p-0 position-relative d-flex align-items-center justify-content-center" style="background: #000; min-height: 320px;">
                <img id="modalImportVehicleImg" src="" alt="Vehicle photo" class="img-fluid w-100" style="max-height: 75vh; object-fit: contain;">
                <button type="button" id="modalImportPrevBtn" class="rn-gallery__nav rn-gallery__nav--prev" aria-label="Previous photo"><i class="bi bi-chevron-left"></i></button>
                <button type="button" id="modalImportNextBtn" class="rn-gallery__nav rn-gallery__nav--next" aria-label="Next photo"><i class="bi bi-chevron-right"></i></button>
                <span id="modalImportCounterBadge" class="rn-badge rn-badge--glass position-absolute bottom-0 start-50 translate-middle-x mb-3">1 / 1</span>
                <button type="button" class="rn-round-btn position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-footer justify-content-between p-3">
                <div>
                    <h2 class="h6 fw-bold mb-2" id="modalImportVehicleTitle"></h2>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="rn-badge rn-badge--red" id="modalImportVehicleBadge"></span>
                        <span class="rn-badge rn-badge--gold" id="modalImportVehicleGrade"></span>
                        <strong class="rn-red" id="modalImportVehiclePrice"></strong>
                    </div>
                </div>
                <button type="button" class="rn-btn rn-btn--ghost rn-btn--sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================= ABOUT PREVIEW ================= --}}
<section class="rn-section rn-section--alt rn-section--line" aria-labelledby="about-title">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-reveal="left">
                <span class="rn-eyebrow">About RN Enterprises</span>
                <h2 id="about-title" class="rn-h2 mt-3">Excellence in vehicle sales &amp; import solutions</h2>
                <p class="rn-lead">
                    RN Enterprises PVT LTD has built its name on integrity, reliability and quality in the Sri Lankan
                    automotive market. We specialise in Japanese and European brand new and reconditioned vehicles,
                    and in personal imports handled end to end.
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <div class="rn-contact-tile">
                            <span class="rn-icon rn-icon--sm"><i class="bi bi-shield-check"></i></span>
                            <div><strong>Certified quality</strong><span>Every car inspected</span></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rn-contact-tile">
                            <span class="rn-icon rn-icon--sm"><i class="bi bi-patch-check"></i></span>
                            <div><strong>Transparent deals</strong><span>Genuine auction sheets</span></div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ url('/about') }}" class="rn-btn rn-btn--primary">Learn more about us <i class="bi bi-arrow-right"></i></a>
                    <a href="{{ url('/contact') }}" class="rn-btn rn-btn--ghost"><i class="bi bi-geo-alt"></i> Visit the showroom</a>
                </div>
            </div>
            <div class="col-lg-6" data-reveal="right">
                <div class="rn-media" style="aspect-ratio: 5 / 4;">
                    <img src="https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=1000&q=80" alt="RN Enterprises showroom" loading="lazy">
                    <div class="rn-media__caption">
                        <span class="rn-icon rn-icon--sm"><i class="bi bi-geo-alt-fill"></i></span>
                        <div>
                            <h3>Akuressa showroom</h3>
                            <p>Visit us to test drive your preferred vehicle</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= OUR GROUP ================= --}}
<section class="rn-section--tight rn-section" aria-labelledby="group-title">
    <div class="container">
        <div class="rn-section-head rn-section-head--center" data-reveal>
            <span class="rn-eyebrow rn-eyebrow--center">Enterprise network</span>
            <h2 id="group-title" class="rn-h2">Our group</h2>
            <p class="rn-lead mb-0">A diversified and trusted group of businesses.</p>
        </div>
        <div class="rn-group" data-reveal-group>
            @foreach($groups as $group)
                <div class="rn-group__item" data-reveal>
                    <span class="rn-group__logo"><img src="{{ asset('images/brands/' . $group['img']) }}" alt="{{ $group['name'] }} logo" loading="lazy" onerror="this.style.display='none'"></span>
                    <span>{{ $group['name'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="pb-5 mb-4">
    <div class="container">
        <div class="rn-cta" data-reveal="zoom">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <h2 class="rn-h2 mb-2">Know the full cost before you import</h2>
                    <p class="mb-0 fs-5">Our free calculator shows customs duty, excise, VAT and every other line — then we'll get you a firm quote.</p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('tax-calculator') }}" class="rn-btn rn-btn--light rn-btn--lg"><i class="bi bi-calculator"></i> Calculate tax</a>
                    <a href="tel:+94774884304" class="rn-btn rn-btn--ghost rn-btn--lg"><i class="bi bi-telephone"></i> Call</a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Happy customers: endless auto-slide (the list is rendered twice, so it
    // wraps seamlessly), arrows, drag/swipe, pauses on hover and focus.
    const track = document.getElementById('customerSliderTrack');
    const viewport = track?.parentElement;
    if (track && viewport) {
        const cards = () => [...track.children];
        const half = () => track.scrollWidth / 2;
        const stepSize = () => (cards()[0]?.getBoundingClientRect().width || 300) + 22;
        let offset = 0, paused = false, resumeTimer = null, glide = null;

        const render = () => {
            const h = half();
            if (h > 0) offset = ((offset % h) + h) % h;
            track.style.transform = 'translate3d(' + (-offset) + 'px,0,0)';
        };
        const pauseFor = (ms) => { paused = true; clearTimeout(resumeTimer); resumeTimer = setTimeout(() => { paused = false; }, ms); };
        const slideBy = (dx) => {
            pauseFor(5000);
            const from = offset, start = performance.now();
            cancelAnimationFrame(glide);
            const anim = (now) => {
                const t = Math.min(1, (now - start) / 650);
                offset = from + dx * (1 - Math.pow(1 - t, 3));
                render();
                if (t < 1) glide = requestAnimationFrame(anim);
            };
            glide = requestAnimationFrame(anim);
        };
        document.getElementById('custSlidePrev')?.addEventListener('click', () => slideBy(-stepSize()));
        document.getElementById('custSlideNext')?.addEventListener('click', () => slideBy(stepSize()));
        viewport.addEventListener('mouseenter', () => { paused = true; });
        viewport.addEventListener('mouseleave', () => { paused = false; });
        track.addEventListener('focusin', () => { paused = true; });
        track.addEventListener('focusout', () => { paused = false; });

        // Drag / swipe
        let dragX = null, dragOffset = 0, moved = 0;
        viewport.addEventListener('pointerdown', (e) => { dragX = e.clientX; dragOffset = offset; moved = 0; paused = true; cancelAnimationFrame(glide); });
        window.addEventListener('pointermove', (e) => {
            if (dragX === null) return;
            moved = Math.max(moved, Math.abs(e.clientX - dragX));
            offset = dragOffset - (e.clientX - dragX);
            render();
        });
        window.addEventListener('pointerup', () => { if (dragX !== null) { dragX = null; pauseFor(3000); } });
        track.addEventListener('click', (e) => { if (moved > 8) { e.stopPropagation(); e.preventDefault(); moved = 0; } }, true);
        track.addEventListener('dragstart', (e) => e.preventDefault());

        track.querySelectorAll('.rn-story').forEach(card => card.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); card.click(); }
        }));

        let last = performance.now();
        const loop = (now) => {
            const dt = Math.min(64, now - last); last = now;
            if (!paused && !reduceMotion && dragX === null) { offset += dt * 0.055; render(); }
            requestAnimationFrame(loop);
        };
        requestAnimationFrame(loop);
    }

    // Happy customer lightbox
    const customerModal = document.getElementById('customerImageModal');
    if (customerModal) {
        customerModal.addEventListener('show.bs.modal', function (event) {
            const card = event.relatedTarget;
            if (!card) return;
            const name = card.getAttribute('data-name');
            const vehicle = card.getAttribute('data-vehicle');
            const story = card.getAttribute('data-story');
            document.getElementById('modalCustomerImg').src = card.getAttribute('data-img');
            document.getElementById('modalCustomerName').textContent = name || 'Customer delivery';
            const vehicleEl = document.getElementById('modalCustomerVehicle');
            vehicleEl.textContent = vehicle || '';
            vehicleEl.style.display = vehicle ? 'block' : 'none';
            const storyEl = document.getElementById('modalCustomerStory');
            storyEl.textContent = story ? '“' + story + '”' : '';
            storyEl.style.display = story ? 'block' : 'none';
        });
    }

    // Import vehicle photo viewer
    const importModal = document.getElementById('importVehicleImageModal');
    if (importModal) {
        let list = [], idx = 0;
        const img = document.getElementById('modalImportVehicleImg');
        const prev = document.getElementById('modalImportPrevBtn');
        const next = document.getElementById('modalImportNextBtn');
        const counter = document.getElementById('modalImportCounterBadge');
        const render = () => {
            if (!list.length) return;
            img.src = list[idx];
            const many = list.length > 1;
            counter.textContent = (idx + 1) + ' / ' + list.length;
            counter.style.display = many ? '' : 'none';
            prev.style.display = next.style.display = many ? '' : 'none';
        };
        prev.addEventListener('click', e => { e.stopPropagation(); idx = (idx - 1 + list.length) % list.length; render(); });
        next.addEventListener('click', e => { e.stopPropagation(); idx = (idx + 1) % list.length; render(); });
        importModal.addEventListener('keydown', e => {
            if (e.key === 'ArrowLeft') prev.click();
            if (e.key === 'ArrowRight') next.click();
        });
        importModal.addEventListener('show.bs.modal', function (event) {
            const t = event.relatedTarget;
            if (!t) return;
            try { list = JSON.parse(t.getAttribute('data-images') || '[]'); } catch (err) { list = []; }
            if (!list.length) list = [t.getAttribute('data-img')];
            idx = 0;
            render();
            document.getElementById('modalImportVehicleTitle').textContent = t.getAttribute('data-title') || '';
            document.getElementById('modalImportVehicleBadge').textContent = (t.getAttribute('data-badge') || '').replace(/&bull;/g, '•');
            const grade = t.getAttribute('data-grade') || '';
            const gradeEl = document.getElementById('modalImportVehicleGrade');
            gradeEl.textContent = grade;
            gradeEl.style.display = grade.trim() ? '' : 'none';
            const price = t.getAttribute('data-price') || '';
            const priceEl = document.getElementById('modalImportVehiclePrice');
            priceEl.textContent = price;
            priceEl.style.display = price ? '' : 'none';
        });
    }
});
</script>
@endpush

@endsection
