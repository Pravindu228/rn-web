@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Vehicle Overview & Dashboard')

@section('content')

{{-- Metrics Row --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold">Total Vehicles</span>
                    <h2 class="text-white fw-bold mb-0 mt-1">{{ number_format($totalVehicles) }}</h2>
                </div>
                <div class="rounded-3 bg-secondary bg-opacity-25 p-3 text-secondary">
                    <i class="bi bi-car-front-fill fs-3"></i>
                </div>
            </div>
            <div class="small text-muted mt-2">
                <i class="bi bi-database me-1"></i> Recorded in MySQL
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold">Active Vehicles</span>
                    <h2 class="text-success fw-bold mb-0 mt-1">{{ number_format($activeVehicles) }}</h2>
                </div>
                <div class="rounded-3 bg-success bg-opacity-10 p-3 text-success">
                    <i class="bi bi-check-circle-fill fs-3"></i>
                </div>
            </div>
            <div class="small text-muted mt-2">
                <i class="bi bi-globe me-1"></i> Visible on Public Website
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold">Sold Vehicles</span>
                    <h2 class="text-warning fw-bold mb-0 mt-1">{{ number_format($soldVehicles) }}</h2>
                </div>
                <div class="rounded-3 bg-warning bg-opacity-10 p-3 text-warning">
                    <i class="bi bi-tag-fill fs-3"></i>
                </div>
            </div>
            <div class="small text-muted mt-2">
                <i class="bi bi-bag-check me-1"></i> Successfully Transacted
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-semibold">Inventory Value</span>
                    <h4 class="text-danger fw-bold mb-0 mt-1">Rs. {{ number_format($totalInventoryValue / 1000000, 1) }}M</h4>
                </div>
                <div class="rounded-3 bg-danger bg-opacity-10 p-3 text-danger">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
            </div>
            <div class="small text-muted mt-2">
                Active Showroom Valuation
            </div>
        </div>
    </div>
</div>

{{-- Vehicle Management Section --}}
<div class="admin-card overflow-hidden">
    <div class="p-3 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="text-white fw-bold mb-0">Vehicle Management Table</h5>
            <small class="text-muted">Manage active listings, specs, status, and Cloudinary media assets</small>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            {{-- Filter by status --}}
            <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm form-select-admin" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Sold" {{ request('status') === 'Sold' ? 'selected' : '' }}>Sold</option>
                    <option value="Hidden" {{ request('status') === 'Hidden' ? 'selected' : '' }}>Hidden</option>
                </select>

                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control form-control-admin" placeholder="Search title/model..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <a href="{{ route('admin.cars.create') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Quick Add Vehicle
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table admin-table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 70px;">Image</th>
                    <th>Vehicle Title</th>
                    <th>Brand & Model</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th class="text-end" style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $car)
                    <tr>
                        <td>
                            <div class="rounded-2 overflow-hidden border border-secondary border-opacity-25" style="width: 54px; height: 42px;">
                                <img src="{{ $car->featured_image_url }}" alt="{{ $car->title }}"
                                     class="w-100 h-100 object-fit-cover">
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $car->title }}</div>
                            <small class="text-muted">{{ $car->trim ?: $car->condition }} &bull; {{ $car->formatted_mileage }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-25 text-light">{{ $car->brand }}</span>
                            <span class="text-secondary small ms-1">{{ $car->model }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold text-light">{{ $car->year }}</span>
                        </td>
                        <td>
                            <span class="text-danger fw-bold">{{ $car->formatted_price }}</span>
                        </td>
                        <td>
                            {{-- Quick Status Toggle Form --}}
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
                                <a href="{{ route('cars.show', $car->id) }}" target="_blank" class="btn btn-outline-secondary" title="View on Website">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-outline-primary" title="Edit Vehicle & Images">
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
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            No vehicles found matching current criteria.
                            <div class="mt-2">
                                <a href="{{ route('admin.cars.create') }}" class="btn btn-danger btn-sm rounded-pill px-3">Add First Vehicle</a>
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
