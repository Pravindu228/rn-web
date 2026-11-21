@extends('layouts.admin')

@section('title', 'Edit Happy Customer')
@section('page_title', 'Edit Happy Customer')
@section('page_subtitle', 'Update customer handover photo and details for: ' . $customer->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card p-4 p-md-5">
            <form action="{{ route('admin.happy-customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Customer Name --}}
                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Customer Name (Optional)</label>
                    <input type="text" name="name" class="form-control form-control-admin @error('name') is-invalid @enderror" 
                           placeholder="e.g. Mr. Kasun Jayawardena (Optional)" value="{{ old('name', $customer->name) }}">
                    <small class="text-secondary">Optional: You can leave this blank if customer name is not required.</small>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Vehicle Name --}}
                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Vehicle Delivered / Model</label>
                    <input type="text" name="vehicle_name" class="form-control form-control-admin @error('vehicle_name') is-invalid @enderror" 
                           placeholder="e.g. Toyota Land Cruiser Prado TXL 2021" value="{{ old('vehicle_name', $customer->vehicle_name) }}">
                    <small class="text-secondary">Optional: Enter the vehicle they purchased or imported.</small>
                    @error('vehicle_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Current Photo & Upload New Photo --}}
                <div class="mb-4">
                    <label class="form-label text-white fw-semibold">Customer Photo</label>
                    
                    {{-- Current image --}}
                    <div class="mb-3">
                        <div class="text-secondary small mb-1">Current Photo:</div>
                        <div class="rounded-3 overflow-hidden border border-secondary border-opacity-50 d-inline-block" style="width: 200px; height: 150px;">
                            <img src="{{ $customer->image_url }}" alt="{{ $customer->name }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    </div>

                    <label class="form-label text-white fw-semibold">Replace Photo (Optional)</label>
                    <input type="file" name="image" id="customerImageInput" 
                           class="form-control form-control-admin @error('image') is-invalid @enderror" 
                           accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewCustomerPhoto(this)">
                    <small class="text-secondary">Leave empty to keep current photo. Supported: JPEG, PNG, WebP (Max: 10MB).</small>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    {{-- New Image Preview --}}
                    <div id="imagePreviewContainer" class="mt-3 d-none">
                        <div class="text-secondary small mb-1">New Photo Preview:</div>
                        <div class="position-relative d-inline-block rounded-3 overflow-hidden border border-danger" style="max-width: 320px; max-height: 240px;">
                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid object-fit-cover" style="width: 100%; height: 220px;">
                        </div>
                    </div>
                </div>

                {{-- Customer Story / Feedback --}}
                <div class="mb-3">
                    <label class="form-label text-white fw-semibold">Short Review / Story (Optional)</label>
                    <textarea name="story" rows="3" class="form-control form-control-admin @error('story') is-invalid @enderror" 
                              placeholder="e.g. Delighted with the seamless auction import and direct delivery to our doorstep!">{{ old('story', $customer->story) }}</textarea>
                    @error('story')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Sort Order & Active --}}
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label text-white fw-semibold">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-admin" 
                               value="{{ old('sort_order', $customer->sort_order) }}" min="0">
                        <small class="text-secondary">Lower numbers appear first in the slider.</small>
                    </div>

                    <div class="col-sm-6 d-flex align-items-center pt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActiveSwitch" {{ $customer->is_active ? 'checked' : '' }}>
                            <label class="form-check-label text-white ms-2" for="isActiveSwitch">
                                Active (Show on Public Website)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary border-opacity-25">
                    <a href="{{ route('admin.happy-customers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Changes
                    </button>
                </div>
            </form>
        </div>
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
</script>
@endpush
