@extends('layout')

@section('title', 'Happy Customers | RN Enterprises PVT LTD, Sri Lanka')
@section('meta_description', 'Vehicle handovers and reviews from happy RN Enterprises PVT LTD customers across Sri Lanka – brand new, reconditioned and directly imported vehicles.')

@section('content')
{{-- Page Header --}}
<div class="py-5 bg-dark border-bottom border-danger border-opacity-50">
    <div class="container text-center">
        <span class="badge bg-danger text-uppercase px-3 py-2 mb-2 rounded-pill fw-semibold">
            <i class="bi bi-heart-fill me-1"></i> Customer Deliveries
        </span>
        <h1 class="text-white fw-bold display-5">Our Happy Customers</h1>
        <p class="text-secondary mx-auto mb-0" style="max-width: 650px;">
            Proud vehicle handover moments with our valued customers across Sri Lanka. Every smile represents our commitment to honesty, genuine mileage, and unmatched service.
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($customers as $c)
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="happy-customer-card h-100 rounded-4 overflow-hidden border border-secondary border-opacity-25 shadow-sm d-flex flex-column"
                     role="button" tabindex="0"
                     data-bs-toggle="modal" data-bs-target="#customerImageModal"
                     data-img="{{ $c->image_url }}"
                     data-name="{{ $c->name }}"
                     data-vehicle="{{ $c->vehicle_name ?? '' }}"
                     data-story="{{ $c->story ?? '' }}"
                     style="cursor: pointer;">
                    <div class="happy-customer-img-wrapper position-relative" style="height: 250px; background: #000;">
                        <img src="{{ $c->image_url }}" alt="{{ $c->name }}" 
                             class="w-100 h-100 object-fit-cover" 
                             loading="lazy">
                        <div class="happy-customer-badge-overlay">
                            <span class="badge bg-danger text-white rounded-pill px-3 py-1 shadow-sm">
                                <i class="bi bi-patch-check-fill me-1"></i> Verified Handover
                            </span>
                        </div>
                    </div>

                    <div class="p-3 bg-dark d-flex flex-column flex-grow-1">
                        @if($c->name)
                            <h5 class="text-white fw-bold mb-1">{{ $c->name }}</h5>
                        @endif
                        @if($c->vehicle_name)
                            <div class="text-danger small fw-semibold mb-2">
                                <i class="bi bi-car-front-fill me-1"></i> {{ $c->vehicle_name }}
                            </div>
                        @endif

                        @if($c->story)
                            <p class="text-secondary small fst-italic mb-0 mt-1 flex-grow-1">
                                "{{ $c->story }}"
                            </p>
                        @endif
                        @if(!$c->name && !$c->vehicle_name && !$c->story)
                            <div class="text-white-50 small fw-semibold text-uppercase tracking-wider">
                                Customer Handover
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-emoji-smile display-3 text-secondary mb-3 d-block"></i>
                <h4 class="text-white">Customer Gallery Coming Soon</h4>
                <p class="text-secondary">We are currently updating our latest customer delivery stories.</p>
                <a href="{{ url('/') }}" class="btn btn-outline-danger rounded-pill px-4 mt-2">
                    Back to Home
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Lightbox Modal Popup --}}
<div class="modal fade" id="customerImageModal" tabindex="-1" aria-labelledby="customerImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border border-secondary border-opacity-50 position-relative" style="background: #0d1117; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.85);">
            <button type="button" class="customer-modal-close-btn" data-bs-dismiss="modal" aria-label="Close" title="Close" style="top: 15px; right: 15px; background: #e50914; color: #fff; width: 38px; height: 38px; border-radius: 50%; border: none; position: absolute; z-index: 1056; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.4); cursor: pointer;">
                <i class="bi bi-x-lg fw-bold"></i>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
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
    });
</script>
@endpush
@endsection
