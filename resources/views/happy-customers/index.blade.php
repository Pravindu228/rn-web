@extends('layout')

@section('title', 'Happy Customers | RN Enterprises PVT LTD, Sri Lanka')
@section('meta_description', 'Vehicle handovers and reviews from happy RN Enterprises PVT LTD customers across Sri Lanka – brand new, reconditioned and directly imported vehicles.')

@section('content')

<section class="rn-page-hero rn-page-hero--center">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                <li aria-current="page">Happy Customers</li>
            </ol>
            <span class="rn-eyebrow rn-eyebrow--center"><i class="bi bi-heart-fill" aria-hidden="true"></i> Customer deliveries</span>
            <h1 class="rn-h1">Our <span class="rn-grad-text">happy customers</span></h1>
            <p class="rn-lead mb-0">
                Proud vehicle handover moments with our valued customers across Sri Lanka. Every smile represents our
                commitment to honesty, genuine mileage and unmatched service.
            </p>
        </div>
    </div>
</section>

<section class="rn-section rn-section--tight">
<div class="container">
    <div class="row g-4" data-reveal-group>
        @forelse($customers as $c)
            <div class="col-xl-3 col-lg-4 col-sm-6 col-12">
                <article class="rn-story" data-reveal
                         role="button" tabindex="0"
                         aria-label="View handover photo{{ $c->name ? ' of ' . $c->name : '' }}{{ $c->vehicle_name ? ' – ' . $c->vehicle_name : '' }}"
                         data-bs-toggle="modal" data-bs-target="#customerImageModal"
                         data-img="{{ $c->image_url }}"
                         data-name="{{ $c->name }}"
                         data-vehicle="{{ $c->vehicle_name ?? '' }}"
                         data-story="{{ $c->story ?? '' }}">
                    <img src="{{ $c->image_url }}" alt="{{ $c->name ?: 'Customer vehicle handover' }}" loading="lazy" decoding="async">
                    <span class="rn-badge rn-badge--red rn-story__tag"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Verified handover</span>
                    <span class="rn-story__zoom" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                    <div class="rn-story__body">
                        @if($c->name)
                            <h2 class="rn-story__name">{{ $c->name }}</h2>
                        @endif
                        @if($c->vehicle_name)
                            <div class="rn-story__car"><i class="bi bi-car-front-fill" aria-hidden="true"></i> {{ $c->vehicle_name }}</div>
                        @endif
                        @if($c->story)
                            <p class="rn-story__quote">“{{ $c->story }}”</p>
                        @endif
                        @if(!$c->name && !$c->vehicle_name && !$c->story)
                            <div class="rn-story__car">Customer handover</div>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="rn-empty">
                    <span class="rn-icon rn-icon--lg"><i class="bi bi-emoji-smile" aria-hidden="true"></i></span>
                    <h2 class="rn-h3">Customer gallery coming soon</h2>
                    <p class="rn-muted">We are currently updating our latest customer delivery stories.</p>
                    <a href="{{ url('/') }}" class="rn-btn rn-btn--ghost mt-2">Back to home</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>
</div>
</section>

{{-- CTA --}}
<section class="rn-section pt-0">
    <div class="container">
        <div class="rn-cta" data-reveal="zoom">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="rn-h2 mb-2">Your handover could be next.</h2>
                    <p class="mb-0">Browse our showroom stock or ask us to import the exact model you want.</p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('cars.index') }}" class="rn-btn rn-btn--light">Browse cars <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('import-cars.index') }}" class="rn-btn rn-btn--ghost">Import a vehicle</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Lightbox modal --}}
<div class="modal fade rn-lightbox" id="customerImageModal" tabindex="-1" aria-labelledby="modalCustomerName" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <button type="button" class="rn-lightbox__close" data-bs-dismiss="modal" aria-label="Close" title="Close">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>

            <div class="modal-body p-0 text-center rn-lightbox__stage">
                <img id="modalCustomerImg" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="Customer photo" class="img-fluid w-100">
            </div>

            <div class="modal-footer rn-lightbox__footer">
                <div class="text-start">
                    <h2 class="rn-h3 mb-1" id="modalCustomerName"></h2>
                    <div class="rn-story__car" id="modalCustomerVehicle"></div>
                    <p class="rn-lightbox__story mb-0 mt-1" id="modalCustomerStory"></p>
                </div>
                <button type="button" class="rn-btn rn-btn--primary rn-btn--sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Let keyboard users open a story card with Enter / Space
        document.querySelectorAll('.rn-story[data-bs-toggle="modal"]').forEach(function (card) {
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    card.click();
                }
            });
        });

        const customerModal = document.getElementById('customerImageModal');
        if (customerModal) {
            customerModal.addEventListener('show.bs.modal', function (event) {
                const card = event.relatedTarget;
                if (!card) return;

                const imgUrl = card.getAttribute('data-img');
                const name = card.getAttribute('data-name');
                const vehicle = card.getAttribute('data-vehicle');
                const story = card.getAttribute('data-story');

                const img = document.getElementById('modalCustomerImg');
                img.src = imgUrl;
                img.alt = name ? 'Handover photo of ' + name : 'Customer handover photo';
                document.getElementById('modalCustomerName').textContent = name || '';

                const vehicleEl = document.getElementById('modalCustomerVehicle');
                if (vehicle) {
                    vehicleEl.innerHTML = '<i class="bi bi-car-front-fill me-1" aria-hidden="true"></i> ';
                    vehicleEl.appendChild(document.createTextNode(vehicle));
                    vehicleEl.style.display = 'block';
                } else {
                    vehicleEl.style.display = 'none';
                }

                const storyEl = document.getElementById('modalCustomerStory');
                if (story) {
                    storyEl.textContent = '“' + story + '”';
                    storyEl.style.display = 'block';
                } else {
                    storyEl.style.display = 'none';
                }
            });
        }
    });
</script>
@endpush
@endsection
