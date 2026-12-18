@extends('layouts.admin')

@section('title', 'Edit Happy Customer')
@section('page_title', 'Edit Happy Customer')
@section('page_subtitle', 'Update customer handover photo and details for: ' . $customer->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-xxl-10">

        <div class="adm-page-head">
            <div>
                <span class="adm-page-head__eyebrow"><i class="bi bi-pencil-square"></i> Editing story</span>
                <h2 class="adm-page-head__title">{{ $customer->name ?: 'Happy Customer' }}</h2>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <span class="adm-pill adm-pill--{{ $customer->is_active ? 'success' : 'muted' }}">{{ $customer->is_active ? 'Active' : 'Hidden' }}</span>
                    @if($customer->vehicle_name)
                        <span class="adm-chip"><i class="bi bi-car-front-fill text-danger"></i> {{ $customer->vehicle_name }}</span>
                    @endif
                </div>
            </div>
            <a href="{{ route('admin.happy-customers.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back to Customers</a>
        </div>

        <form action="{{ route('admin.happy-customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data" id="customerForm">
            @csrf
            @method('PUT')

            <div class="row g-4">
                {{-- Photo --}}
                <div class="col-lg-5 order-lg-2">
                    <section class="adm-card adm-section h-100 mb-0">
                        <header class="adm-section__head">
                            <span class="adm-section__num"><i class="bi bi-camera-fill"></i></span>
                            <div>
                                <h3 class="adm-section__title">Customer Photo</h3>
                                <p class="adm-section__sub">Leave empty to keep the current photo.</p>
                            </div>
                        </header>
                        <div class="adm-section__body">
                            {{-- Current image --}}
                            <div class="mb-4">
                                <div class="adm-photo mx-auto">
                                    <img src="{{ $customer->image_url }}" alt="{{ $customer->name }}">
                                    <span class="adm-media__badge adm-media__badge--dark adm-photo__label">Current Photo</span>
                                </div>
                            </div>

                            <label class="form-label" for="customerImageInput">Replace Photo (Optional)</label>
                            <div class="adm-dropzone adm-dropzone--compact @error('image') is-invalid @enderror" data-dropzone>
                                <input type="file" name="image" id="customerImageInput"
                                       class="@error('image') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewCustomerPhoto(this)">
                                <span class="adm-dropzone__icon"><i class="bi bi-arrow-repeat"></i></span>
                                <span class="adm-dropzone__title">Drop a new photo, or <span>browse</span></span>
                                <span class="adm-dropzone__hint">Supported: JPEG, PNG, WebP (Max: 10MB)</span>
                                <span class="adm-dropzone__files" data-dropzone-files></span>
                            </div>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- New Image Preview --}}
                            <div id="imagePreviewContainer" class="mt-3 d-none">
                                <div class="adm-photo adm-photo--new mx-auto">
                                    <img id="imagePreview" src="#" alt="Preview">
                                    <span class="adm-media__badge adm-photo__label">New Photo Preview</span>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Details --}}
                <div class="col-lg-7 order-lg-1">
                    <section class="adm-card adm-section h-100 mb-0">
                        <header class="adm-section__head">
                            <span class="adm-section__num"><i class="bi bi-person-heart"></i></span>
                            <div>
                                <h3 class="adm-section__title">Customer Details</h3>
                                <p class="adm-section__sub">All text fields are optional.</p>
                            </div>
                        </header>
                        <div class="adm-section__body">
                            {{-- Customer Name --}}
                            <div class="mb-4">
                                <label class="form-label" for="hc_name">Customer Name (Optional)</label>
                                <input type="text" name="name" id="hc_name" class="form-control form-control-admin @error('name') is-invalid @enderror"
                                       placeholder="e.g. Mr. Kasun Jayawardena (Optional)" value="{{ old('name', $customer->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="adm-hint">Optional: You can leave this blank if customer name is not required.</small>
                            </div>

                            {{-- Vehicle Name --}}
                            <div class="mb-4">
                                <label class="form-label" for="hc_vehicle">Vehicle Delivered / Model</label>
                                <input type="text" name="vehicle_name" id="hc_vehicle" class="form-control form-control-admin @error('vehicle_name') is-invalid @enderror"
                                       placeholder="e.g. Toyota Land Cruiser Prado TXL 2021" value="{{ old('vehicle_name', $customer->vehicle_name) }}">
                                @error('vehicle_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="adm-hint">Optional: Enter the vehicle they purchased or imported.</small>
                            </div>

                            {{-- Customer Story / Feedback --}}
                            <div class="mb-4">
                                <label class="form-label" for="hc_story">Short Review / Story (Optional)</label>
                                <textarea name="story" id="hc_story" rows="4" class="form-control form-control-admin @error('story') is-invalid @enderror"
                                          placeholder="e.g. Delighted with the seamless auction import and direct delivery to our doorstep!">{{ old('story', $customer->story) }}</textarea>
                                @error('story')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Sort Order & Active --}}
                            <div class="row g-3">
                                <div class="col-sm-5">
                                    <label class="form-label" for="hc_sort">Display Sort Order</label>
                                    <input type="number" name="sort_order" id="hc_sort" class="form-control form-control-admin"
                                           value="{{ old('sort_order', $customer->sort_order) }}" min="0">
                                    <small class="adm-hint">Lower numbers appear first in the slider.</small>
                                </div>
                                <div class="col-sm-7">
                                    <span class="form-label">Visibility</span>
                                    <div class="adm-toggle">
                                        <label for="isActiveSwitch" class="mb-0">
                                            <span class="adm-toggle__title">Active</span>
                                            <span class="adm-toggle__sub">Show on Public Website</span>
                                        </label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="isActiveSwitch" {{ $customer->is_active ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <div class="adm-savebar">
                <div class="adm-savebar__info"><i class="bi bi-pencil-fill"></i> Editing <strong class="text-white">{{ $customer->name ?: 'customer' }}</strong></div>
                <div class="adm-savebar__actions">
                    <a href="{{ route('admin.happy-customers.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-rn" id="customerSubmitBtn">
                        <i class="bi bi-check-circle-fill"></i> Update Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewCustomerPhoto(input) {
        const container = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            container.classList.add('d-none');
        }
    }

    (function () {
        const f = document.getElementById('customerForm');
        const b = document.getElementById('customerSubmitBtn');
        if (f && b) {
            f.addEventListener('submit', function () {
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Saving...';
            });
        }
    })();
</script>
@endpush
