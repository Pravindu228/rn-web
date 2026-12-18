@extends('layout')

@section('title', $vehicle->title . ' for Sale in Sri Lanka' . ($vehicle->price ? ' – Rs. ' . number_format($vehicle->price) : '') . ' | RN Enterprises')
@section('meta_description', \App\Support\Seo::vehicleDescription($vehicle, 'For sale at RN Enterprises PVT LTD, Akuressa. View photos, specs and price.'))
@section('og_type', 'product')
@section('og_image', $vehicle->featured_image_url)
@section('body_class', 'rn-has-mobile-bar')

@push('structured_data')
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::carSchema($vehicle, route('cars.show', $vehicle->id), 'https://schema.org/InStock')) !!}
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::breadcrumbs(['Home' => url('/'), 'Cars for Sale' => route('cars.index'), $vehicle->title => null])) !!}
@endpush

@section('content')
@php
    $galleryImages = $vehicle->images->isNotEmpty()
        ? $vehicle->images
        : collect([(object) [
            'id' => 0,
            'image_url' => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=1200&q=80',
            'is_primary' => true,
        ]]);
    $ref = 'RN-' . str_pad($vehicle->id, 5, '0', STR_PAD_LEFT);
    $waLink = 'https://wa.me/94774884304?text=' . urlencode('Hello RN Enterprises, I am interested in: ' . $vehicle->title . ' (Ref #' . $ref . ') listed at ' . $vehicle->formatted_price . '. Link: ' . url()->current());
    $specs = [
        ['bi-building', 'Brand', $vehicle->brand],
        ['bi-car-front', 'Model', $vehicle->model],
        ['bi-stars', 'Trim / Edition', $vehicle->trim ?: 'Standard Edition'],
        ['bi-calendar3', 'Year (YOM)', $vehicle->year],
        ['bi-gear-wide-connected', 'Transmission', $vehicle->transmission],
        ['bi-patch-check', 'Condition', $vehicle->condition],
        ['bi-fuel-pump', 'Fuel type', $vehicle->fuel_type],
        ['bi-truck-front', 'Body type', $vehicle->body_type],
        ['bi-speedometer2', 'Mileage', $vehicle->formatted_mileage],
        ['bi-cpu', 'Engine capacity', $vehicle->engine_capacity ?: 'N/A'],
        ['bi-geo-alt', 'Location', $vehicle->location],
        ['bi-upc-scan', 'Reference', '#' . $ref],
    ];
@endphp

<div class="container pt-4">
    <nav aria-label="Breadcrumb">
        <ol class="rn-crumbs">
            <li><a href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a></li>
            <li><a href="{{ route('cars.index') }}">Browse Cars</a></li>
            <li><a href="{{ route('cars.index', ['brand' => $vehicle->brand]) }}">{{ $vehicle->brand }}</a></li>
            <li aria-current="page">{{ $vehicle->model }}</li>
        </ol>
    </nav>
</div>

<div class="container py-4 py-lg-5">
    <div class="rn-detail">

        {{-- Gallery --}}
        <div class="rn-detail__gallery">
            <div class="rn-gallery" data-reveal>
                <div class="rn-gallery__main">
                    <img id="mainVehicleImage" src="{{ $galleryImages->first()->image_url }}" alt="{{ $vehicle->title }}">

                    <div class="rn-gallery__badges">
                        <span class="rn-badge rn-badge--red">{{ $vehicle->condition }}</span>
                        <span class="rn-badge rn-badge--glass">{{ $vehicle->year }}</span>
                        @if($vehicle->status !== 'Active')
                            <span class="rn-badge rn-badge--warning">{{ $vehicle->status }}</span>
                        @endif
                    </div>

                    @if($galleryImages->count() > 1)
                        <button type="button" class="rn-gallery__nav rn-gallery__nav--prev" id="prevGalleryBtn" aria-label="Previous image"><i class="bi bi-chevron-left"></i></button>
                        <button type="button" class="rn-gallery__nav rn-gallery__nav--next" id="nextGalleryBtn" aria-label="Next image"><i class="bi bi-chevron-right"></i></button>
                    @endif

                    <span class="rn-gallery__count rn-badge rn-badge--glass">
                        <i class="bi bi-camera"></i> <span id="currentImageIdx">1</span> / {{ $galleryImages->count() }}
                    </span>
                </div>

                @if($galleryImages->count() > 1)
                    <div class="rn-gallery__thumbs" role="list">
                        @foreach($galleryImages as $index => $img)
                            <button type="button" role="listitem"
                                    class="rn-gallery__thumb thumb-box {{ $index === 0 ? 'active-thumb' : '' }}"
                                    data-index="{{ $index }}" data-src="{{ $img->image_url }}"
                                    aria-label="Show photo {{ $index + 1 }}">
                                <img src="{{ $img->image_url }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Description --}}
        <div class="rn-detail__desc">
            <div class="rn-card rn-card--pad" data-reveal>
                <h2 class="rn-h3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-card-text rn-red"></i> Seller's description
                </h2>
                @if($vehicle->description)
                    <div class="rn-prose">{{ $vehicle->description }}</div>
                @else
                    <p class="rn-muted mb-0">No description yet. Contact the RN Enterprises showroom for the full history, inspection report and service records.</p>
                @endif
                <hr class="rn-divider">
                <div class="rn-trust">
                    <div><i class="bi bi-check2-circle"></i> Genuine mileage</div>
                    <div><i class="bi bi-file-earmark-check"></i> Clear legal title</div>
                    <div><i class="bi bi-truck"></i> Islandwide delivery</div>
                </div>
            </div>
        </div>

        {{-- Buy box --}}
        <div class="rn-detail__buy">
            <aside class="rn-buybox" data-reveal="right">
                <div class="rn-card rn-card--pad">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <span class="rn-badge rn-badge--soft">{{ $vehicle->brand }} · {{ $vehicle->model }}</span>
                        <button type="button" class="rn-round-btn" id="shareBtn" aria-label="Share this listing" title="Share listing">
                            <i class="bi bi-share"></i>
                        </button>
                    </div>

                    <h1 class="rn-h2 mt-3 mb-3" style="font-size: clamp(1.6rem, 2.6vw, 2.1rem);">{{ $vehicle->title }}</h1>

                    <div class="rn-buybox__meta">
                        <span><i class="bi bi-calendar3"></i>Listed {{ $vehicle->created_at->format('M d, Y') }}</span>
                        <span><i class="bi bi-geo-alt"></i>{{ $vehicle->location }}</span>
                        <span><i class="bi bi-upc-scan"></i>#{{ $ref }}</span>
                    </div>

                    <div class="rn-buybox__price">
                        <small>Expected price</small>
                        <strong>{{ $vehicle->formatted_price }}</strong>
                        <span class="rn-muted small">Negotiable after a physical inspection at the showroom</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="rn-btn rn-btn--whatsapp rn-btn--lg">
                            <i class="bi bi-whatsapp"></i> Inquire via WhatsApp
                        </a>
                        <a href="tel:0774884304" class="rn-btn rn-btn--primary rn-btn--lg">
                            <i class="bi bi-telephone-fill"></i> Call the showroom
                        </a>
                        <a href="{{ route('leasing-calculator') }}" class="rn-btn rn-btn--ghost">
                            <i class="bi bi-bank2"></i> Work out a lease
                        </a>
                    </div>

                    <hr class="rn-divider">

                    <h2 class="rn-h3 mb-3">Vehicle details</h2>
                    <div class="rn-specs">
                        @foreach($specs as [$icon, $label, $value])
                            <div class="rn-spec">
                                <i class="bi {{ $icon }}" aria-hidden="true"></i>
                                <div><small>{{ $label }}</small><strong title="{{ $value }}">{{ $value }}</strong></div>
                            </div>
                        @endforeach
                    </div>

                    <div class="rn-contact-tile mt-4 p-3" style="border-radius: 16px; background: rgba(255,255,255,0.03); border: 1px solid var(--rn-border);">
                        <span class="rn-icon rn-icon--sm"><i class="bi bi-building"></i></span>
                        <div>
                            <strong>RN Enterprises PVT LTD</strong>
                            <span>Open daily 8:30 AM – 6:00 PM. Test drives and inspections by appointment.</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    @if(isset($relatedVehicles) && $relatedVehicles->count() > 0)
        <section class="pt-5 mt-5" style="border-top: 1px solid var(--rn-border);">
            <div class="rn-section-head rn-section-head--split">
                <div>
                    <span class="rn-eyebrow">More options</span>
                    <h2 class="rn-h2">Similar vehicles</h2>
                </div>
                <a href="{{ route('cars.index') }}" class="rn-btn rn-btn--ghost">View all cars <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4" data-reveal-group>
                @foreach($relatedVehicles as $relCar)
                    <div class="col-xl-4 col-md-6 col-12">
                        @include('partials.vehicle-card', ['car' => $relCar])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

{{-- Mobile sticky action bar --}}
<div class="rn-mobile-bar">
    <div class="rn-mobile-bar__price">
        <small>Price</small>
        <strong>{{ $vehicle->formatted_price }}</strong>
    </div>
    <a href="tel:0774884304" class="rn-btn rn-btn--ghost rn-btn--icon" aria-label="Call the showroom"><i class="bi bi-telephone-fill"></i></a>
    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="rn-btn rn-btn--whatsapp"><i class="bi bi-whatsapp"></i> WhatsApp</a>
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

    // Share button
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
        shareBtn.addEventListener('click', function () {
            if (navigator.share) {
                navigator.share({
                    title: @json($vehicle->title),
                    text: @json('Check out this ' . $vehicle->title . ' available at RN Enterprises PVT LTD!'),
                    url: window.location.href,
                }).catch(() => {});
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    shareBtn.innerHTML = '<i class="bi bi-check2"></i>';
                    setTimeout(() => { shareBtn.innerHTML = '<i class="bi bi-share"></i>'; }, 1800);
                });
            }
        });
    }

    if (!mainImg || thumbs.length === 0) return;

    let currentIndex = 0;
    const imagesList = Array.from(thumbs).map(t => t.getAttribute('data-src'));

    function updateGallery(index) {
        if (index < 0) index = imagesList.length - 1;
        if (index >= imagesList.length) index = 0;
        currentIndex = index;
        mainImg.style.opacity = '0.35';
        setTimeout(() => {
            mainImg.src = imagesList[currentIndex];
            mainImg.style.opacity = '1';
        }, 150);
        thumbs.forEach((thumb, i) => {
            thumb.classList.toggle('active-thumb', i === currentIndex);
            if (i === currentIndex) thumb.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
        });
        if (counterBadge) counterBadge.textContent = currentIndex + 1;
    }

    thumbs.forEach(thumb => thumb.addEventListener('click', function () {
        updateGallery(parseInt(this.getAttribute('data-index'), 10));
    }));
    if (prevBtn) prevBtn.addEventListener('click', () => updateGallery(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => updateGallery(currentIndex + 1));

    document.addEventListener('keydown', function (e) {
        if (e.target.closest('input, textarea, select')) return;
        if (e.key === 'ArrowLeft') updateGallery(currentIndex - 1);
        if (e.key === 'ArrowRight') updateGallery(currentIndex + 1);
    });

    // Swipe on touch screens
    let startX = null;
    mainImg.parentElement.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
    mainImg.parentElement.addEventListener('touchend', e => {
        if (startX === null) return;
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 40) updateGallery(currentIndex + (dx < 0 ? 1 : -1));
        startX = null;
    });
});
</script>
@endpush
