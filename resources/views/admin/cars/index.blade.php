@extends('layouts.admin')

@section('title', 'Manage Vehicles')
@section('page_title', 'All Vehicle Inventory')

@section('content')

{{-- Filter Toolbar --}}
<div class="admin-card p-3 mb-4">
    <form method="GET" action="{{ route('admin.cars.index') }}" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control form-control-admin" placeholder="Search by title, brand, or model..." value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-md-3 col-6">
            <select name="brand" class="form-select form-select-sm form-select-admin" onchange="this.form.submit()">
                <option value="">All Brands</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" {{ request('brand') === $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 col-6">
            <select name="status" class="form-select form-select-sm form-select-admin" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active (Public)</option>
                <option value="Sold" {{ request('status') === 'Sold' ? 'selected' : '' }}>Sold</option>
                <option value="Hidden" {{ request('status') === 'Hidden' ? 'selected' : '' }}>Hidden</option>
            </select>
        </div>

        <div class="col-md-2 text-md-end">
            <div class="d-flex gap-2 justify-content-md-end">
                @if(request()->hasAny(['search', 'brand', 'status']))
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">Reset</a>
                @endif
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Filter</button>
            </div>
        </div>
    </form>
</div>

{{-- Vehicle List Table --}}
<div class="admin-card overflow-hidden">
    <div class="p-3 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
        <span class="text-white fw-bold">Inventory Records ({{ $vehicles->total() }})</span>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-danger btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Add New Vehicle
        </a>
    </div>

    <div class="table-responsive">
        <table class="table admin-table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 70px;">Thumbnail</th>
                    <th>Vehicle Details</th>
                    <th>Brand & Model</th>
                    <th>Price (LKR)</th>
                    <th>Images</th>
                    <th>Status</th>
                    <th>Date Added</th>
                    <th class="text-end" style="width: 170px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $car)
                    <tr>
                        <td>
                            <div class="rounded-2 overflow-hidden border border-secondary border-opacity-25" style="width: 54px; height: 42px;">
                                <img src="{{ $car->featured_image_url }}" alt="{{ $car->title }}" class="w-100 h-100 object-fit-cover">
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $car->title }}</div>
                            <small class="text-muted">{{ $car->year }} &bull; {{ $car->formatted_mileage }} &bull; {{ $car->fuel_type }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-25 text-light">{{ $car->brand }}</span>
                            <span class="text-secondary small ms-1">{{ $car->model }}</span>
                        </td>
                        <td>
                            <span class="text-danger fw-bold">{{ $car->formatted_price }}</span>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-secondary">
                                <i class="bi bi-images me-1"></i> {{ $car->images->count() }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.cars.status', $car->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm form-select-admin py-0 px-2" style="font-size: 0.78rem; height: 26px;" onchange="this.form.submit()">
                                    <option value="Active" {{ $car->status === 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Sold" {{ $car->status === 'Sold' ? 'selected' : '' }}>Sold</option>
                                    <option value="Hidden" {{ $car->status === 'Hidden' ? 'selected' : '' }}>Hidden</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $car->created_at->format('M d, Y') }}</span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('cars.show', $car->id) }}" target="_blank" class="btn btn-outline-secondary" title="View on Site">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-outline-primary" title="Edit Vehicle">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger" title="Delete Vehicle"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-delete-url="{{ route('admin.cars.destroy', $car->id) }}"
                                        data-vehicle-title="{{ $car->title }} ({{ $car->brand }} {{ $car->model }} - {{ $car->year }})">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-car-front fs-2 d-block mb-2 text-secondary"></i>
                            No vehicles found.
                            <div class="mt-2">
                                <a href="{{ route('admin.cars.create') }}" class="btn btn-danger btn-sm rounded-pill px-3">Add Vehicle Now</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($vehicles->hasPages())
        <div class="p-3 border-top border-secondary border-opacity-25 d-flex justify-content-end">
            {{ $vehicles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
