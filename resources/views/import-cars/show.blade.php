@extends('layout')

@section('title', 'Import ' . $vehicle->title . ' to Sri Lanka – Japan Auction | RN Enterprises')
@section('meta_description', \App\Support\Seo::vehicleDescription($vehicle, 'Direct personal import to Sri Lanka by RN Enterprises PVT LTD. Auction grade, photos and price.'))
@section('og_type', 'product')
@section('og_image', $vehicle->featured_image_url)
@section('body_class', 'rn-has-mobile-bar')

@push('structured_data')
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::carSchema($vehicle, route('import-cars.show', $vehicle->id), 'https://schema.org/PreOrder')) !!}
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::breadcrumbs(['Home' => url('/'), 'Import Vehicles' => route('import-cars.index'), $vehicle->title => null])) !!}
@endpush

@php
    $gallery = $vehicle->images->isNotEmpty()
        ? $vehicle->images
        : collect([(object) [
            'id' => 0,
            'image_url' => $vehicle->featured_image_url,
            'is_primary' => true,
        ]]);
    $source = $vehicle->country_source ?? 'Japan';
    $waDiscuss = 'https://wa.me/94774884304?text=' . urlencode('Hello RN Enterprises, I want to discuss importing: ' . $vehicle->title . ' (' . $vehicle->year . ' ' . $vehicle->condition . ' Grade ' . ($vehicle->auction_grade ?? 'N/A') . '). Estimated price: ' . $vehicle->formatted_price);
    $waInquire = 'https://wa.me/94774884304?text=' . urlencode('Hello RN Enterprises, I am interested in Personal Import for: ' . $vehicle->title . ' (' . $vehicle->year . ' ' . $vehicle->condition . ' Grade ' . ($vehicle->auction_grade ?? 'N/A') . '). Estimated price: ' . $vehicle->formatted_price . '. Link: ' . url()->current());
@endphp

@section('content')

<div class="container pt-4">
    <nav aria-label="Breadcrumb">
        <ol class="rn-crumbs">
            <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
            <li><a href="{{ route('import-cars.index') }}">Personal Import Vehicles</a></li>
            <li><a href="{{ route('import-cars.index', ['brand' => $vehicle->brand]) }}">{{ $vehicle->brand }}</a></li>
            <li aria-current="page">{{ $vehicle->model }}</li>
        </ol>
    </nav>
</div>

<div class="container py-4 py-lg-5">

    {{-- Notice: this is a direct import order, not showroom stock --}}
    <div class="rn-notice mb-4" data-reveal>
        <span class="rn-icon"><i class="bi bi-airplane-engines" aria-hidden="true"></i></span>
        <div class="rn-notice__body">
            <span class="rn-badge rn-badge--soft mb-2">Direct import order</span>
            <h2 class="rn-notice__title">Personal import vehicle unit</h2>
            <p class="mb-0">
                Sourced directly from international auctions &amp; supplier stock in <strong>{{ $source }}</strong>
                for personal permit holders and custom orders.
            </p>
        </div>
        <a href="{{ $waDiscuss }}" target="_blank" rel="noopener" class="rn-btn rn-btn--primary">
            <i class="bi bi-whatsapp" aria-hidden="true"></i> Inquire direct import
        </a>
    </div>

    <div class="rn-detail">

        {{-- Gallery --}}
        <div class="rn-detail__gallery">
            <div class="rn-gallery" data-reveal>
                <div class="rn-gallery__main">
                    <button type="button" class="rn-gallery__zoom" data-bs-toggle="modal" data-bs-target="#importZoomModal" aria-label="Enlarge photo">
                        <img id="mainImportVehicleImg" src="{{ $gallery->first()->image_url }}" alt="{{ $vehicle->title }}" decoding="async">
                    </button>

                    <div class="rn-gallery__badges">
                        <span class="rn-badge rn-badge--red">{{ $vehicle->year }}</span>
                        <span class="rn-badge rn-badge--glass">{{ $vehicle->condition }}</span>
                        @if($vehicle->auction_grade)
                            <span class="rn-badge rn-badge--gold"><i class="bi bi-award-fill" aria-hidden="true"></i> Auction grade {{ $vehicle->auction_grade }}</span>
                        @endif
                    </div>

                    @if($gallery->count() > 1)
                        <button type="button" class="rn-gallery__nav rn-gallery__nav--prev" data-gallery-step="-1" aria-label="Previous photo"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
                        <button type="button" class="rn-gallery__nav rn-gallery__nav--next" data-gallery-step="1" aria-label="Next photo"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
                    @endif

                    <span class="rn-badge rn-badge--glass rn-gallery__count" id="importImgCounter" aria-live="polite">
                        <i class="bi bi-camera" aria-hidden="true"></i> 1 / {{ $gallery->count() }}
                    </span>
                </div>

                @if($gallery->count() > 1)
                    <div class="rn-gallery__thumbs" role="group" aria-label="Vehicle photos">
                        @foreach($gallery as $idx => $gImg)
                            <button type="button" class="rn-gallery__thumb {{ $idx === 0 ? 'active-thumb' : '' }}"
                                    data-gallery-index="{{ $idx }}" data-src="{{ $gImg->image_url }}"
                                    aria-label="Show photo {{ $idx + 1 }}" @if($idx === 0) aria-current="true" @endif>
                                <img src="{{ $gImg->image_url }}" alt="" loading="lazy" decoding="async">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Notes + process --}}
        <div class="rn-detail__desc">
            {{-- Auction notes --}}
            <div class="rn-card rn-card--pad" data-reveal>
                <h2 class="rn-h3 rn-card-head"><i class="bi bi-file-earmark-text" aria-hidden="true"></i> Auction notes &amp; specification summary</h2>
                @if($vehicle->description)
                    <div class="rn-prose">{{ $vehicle->description }}</div>
                @else
                    <p class="rn-muted mb-0">
                        This vehicle is sourced through our verified Japanese auction channels. Complete auction grading sheet translation,
                        physical pre-bidding inspection and chassis verification are provided to the buyer before commitment.
                    </p>
                @endif
            </div>

            {{-- Import process --}}
            <div class="rn-card rn-card--pad mt-4" data-reveal>
                <h2 class="rn-h3 rn-card-head mb-4"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i> How your personal import works</h2>
                @include('partials.import-steps')
            </div>
        </div>

        {{-- Buy box --}}
        <div class="rn-detail__buy">
            <aside class="rn-buybox" aria-label="Price and inquiry" data-reveal="right">
                <div class="rn-card rn-card--pad">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <span class="rn-vcard__brand">{{ $vehicle->brand }} · {{ $vehicle->model }}</span>
                        <span class="rn-badge">Ref #IMP-{{ str_pad($vehicle->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>

                    <h1 class="rn-h2 mt-2 mb-0">{{ $vehicle->title }}</h1>

                    <div class="rn-buybox__price">
                        <small>Estimated import cost</small>
                        <strong>{{ $vehicle->formatted_price }}</strong>
                        <span class="rn-buybox__note">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            Estimated CIF &amp; duty calculated based on current exchange rates and permit tariffs.
                        </span>
                    </div>

                    <h2 class="rn-buybox__label">Key import specifications</h2>
                    <div class="rn-specs mb-4">
                        <div class="rn-spec"><i class="bi bi-calendar3" aria-hidden="true"></i><div><small>Year</small><strong>{{ $vehicle->year }}</strong></div></div>
                        <div class="rn-spec"><i class="bi bi-stars" aria-hidden="true"></i><div><small>Condition</small><strong>{{ $vehicle->condition }}</strong></div></div>
                        <div class="rn-spec rn-spec--gold"><i class="bi bi-award-fill" aria-hidden="true"></i><div><small>Auction grade</small><strong>{{ $vehicle->auction_grade ?? 'Verified Genuine' }}</strong></div></div>
                        <div class="rn-spec"><i class="bi bi-speedometer2" aria-hidden="true"></i><div><small>Mileage</small><strong>{{ $vehicle->formatted_mileage }}</strong></div></div>
                        <div class="rn-spec"><i class="bi bi-fuel-pump" aria-hidden="true"></i><div><small>Fuel type</small><strong>{{ $vehicle->fuel_type ?? 'Petrol' }}</strong></div></div>
                        <div class="rn-spec"><i class="bi bi-gear-wide-connected" aria-hidden="true"></i><div><small>Transmission</small><strong>{{ $vehicle->transmission ?? 'Automatic' }}</strong></div></div>
                        <div class="rn-spec"><i class="bi bi-globe" aria-hidden="true"></i><div><small>Country of source</small><strong>{{ $source }}</strong></div></div>
                        <div class="rn-spec"><i class="bi bi-airplane" aria-hidden="true"></i><div><small>Import channel</small><strong title="Direct Permit / Auction Order">Direct Permit / Auction Order</strong></div></div>
                    </div>

                    <div class="rn-stack mb-4">
                        <a href="{{ $waInquire }}" target="_blank" rel="noopener" class="rn-btn rn-btn--whatsapp rn-btn--lg rn-btn--block">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Inquire via WhatsApp
                        </a>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="tel:0774884304" class="rn-btn rn-btn--ghost flex-fill">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i> Call import office
                            </a>
                            <a href="{{ route('tax-calculator') }}" class="rn-btn rn-btn--outline flex-fill">
                                <i class="bi bi-calculator-fill" aria-hidden="true"></i> Estimate import tax
                            </a>
                        </div>
                    </div>

                    <ul class="rn-checks rn-buybox__checks">
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> 100% genuine auction sheet translation</li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Transparent duty &amp; bank LC guidance</li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Handover inspection &amp; islandwide delivery</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>

    {{-- Similar import vehicles --}}
    @if(isset($similarVehicles) && $similarVehicles->count() > 0)
        <section class="rn-section rn-section--tight pb-0" aria-labelledby="similarImportsTitle">
            <div class="rn-section-head rn-section-head--split" data-reveal>
                <div>
                    <span class="rn-eyebrow">Alternative models</span>
                    <h2 class="rn-h2" id="similarImportsTitle">Other personal import vehicles</h2>
                </div>
                <a href="{{ route('import-cars.index') }}" class="rn-btn rn-btn--ghost">
                    View all imports <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="row g-4" data-reveal-group>
                @foreach($similarVehicles as $sim)
                    <div class="col-lg-4 col-md-6">
                        @include('partials.import-vehicle-card', ['iv' => $sim, 'compact' => true])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

{{-- Mobile action bar --}}
<div class="rn-mobile-bar">
    <div class="rn-mobile-bar__price">
        <small>Est. import cost</small>
        <strong>{{ $vehicle->formatted_price }}</strong>
    </div>
    <a href="tel:0774884304" class="rn-btn rn-btn--ghost rn-btn--icon" aria-label="Call import office"><i class="bi bi-telephone-fill" aria-hidden="true"></i></a>
    <a href="{{ $waInquire }}" target="_blank" rel="noopener" class="rn-btn rn-btn--whatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> Inquire</a>
</div>

{{-- Lightbox zoom modal --}}
<div class="modal fade rn-lightbox" id="importZoomModal" tabindex="-1" aria-label="Enlarged vehicle photo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <button type="button" class="rn-lightbox__close" data-bs-dismiss="modal" aria-label="Close">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
            <div class="modal-body p-0 text-center">
                <img id="zoomModalImg" src="{{ $gallery->first()->image_url }}" alt="{{ $vehicle->title }}" class="img-fluid">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainImg = document.getElementById('mainImportVehicleImg');
        const zoomImg = document.getElementById('zoomModalImg');
        const counter = document.getElementById('importImgCounter');
        const thumbs = Array.from(document.querySelectorAll('.rn-gallery__thumb[data-gallery-index]'));
        const total = {{ $gallery->count() }};
        let current = 0;

        function show(idx) {
            if (!thumbs.length) return;
            current = (idx + total) % total;
            const thumb = thumbs[current];
            mainImg.style.opacity = '0.35';
            const url = thumb.dataset.src;
            const swap = () => { mainImg.src = url; zoomImg.src = url; mainImg.style.opacity = '1'; };
            const pre = new Image();
            pre.onload = swap; pre.onerror = swap; pre.src = url;
            if (counter) counter.innerHTML = '<i class="bi bi-camera" aria-hidden="true"></i> ' + (current + 1) + ' / ' + total;
            thumbs.forEach((t) => { t.classList.remove('active-thumb'); t.removeAttribute('aria-current'); });
            thumb.classList.add('active-thumb');
            thumb.setAttribute('aria-current', 'true');
            thumb.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
        }

        thumbs.forEach((t) => t.addEventListener('click', () => show(parseInt(t.dataset.galleryIndex, 10))));
        document.querySelectorAll('[data-gallery-step]').forEach((btn) => {
            btn.addEventListener('click', () => show(current + parseInt(btn.dataset.galleryStep, 10)));
        });
        document.addEventListener('keydown', (e) => {
            if (!thumbs.length || ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
            if (e.key === 'ArrowLeft') show(current - 1);
            if (e.key === 'ArrowRight') show(current + 1);
        });
    });
</script>
@endpush

@endsection
