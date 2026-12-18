@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Vehicle overview & inventory')

@section('content')
@php
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = \Illuminate\Support\Str::before(trim(auth()->user()->name ?? 'Admin'), ' ');
    $pct = fn ($n) => $totalVehicles > 0 ? round($n / $totalVehicles * 100) : 0;
@endphp

{{-- Welcome hero --}}
<section class="adm-hero">
    <div>
        <p class="adm-hero__hello">{{ $greeting }}, {{ $firstName }}</p>
        <h2 class="adm-hero__title">Vehicle Overview &amp; Dashboard</h2>
        <p class="adm-hero__sub">You have <strong class="text-white">{{ number_format($activeVehicles) }}</strong> vehicles live on the website right now. Keep your showroom fresh &mdash; add new stock, update prices and mark sales as they happen.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.cars.create') }}" class="btn btn-rn btn-lg"><i class="bi bi-plus-lg"></i> Add Vehicle</a>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-lg"><i class="bi bi-globe2"></i> View Site</a>
    </div>
</section>

{{-- KPI cards --}}
<div class="row g-3 g-xl-4 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="adm-stat adm-stat--info">
            <div class="adm-stat__top">
                <div>
                    <div class="adm-stat__label">Total Vehicles</div>
                    <p class="adm-stat__value">{{ number_format($totalVehicles) }}</p>
                </div>
                <span class="adm-stat__icon"><i class="bi bi-car-front-fill"></i></span>
            </div>
            <div class="adm-stat__meta"><i class="bi bi-eye-slash me-1"></i>{{ number_format($hiddenVehicles) }} hidden from website</div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="adm-stat adm-stat--success">
            <div class="adm-stat__top">
                <div>
                    <div class="adm-stat__label">Active Vehicles</div>
                    <p class="adm-stat__value">{{ number_format($activeVehicles) }}</p>
                </div>
                <span class="adm-stat__icon"><i class="bi bi-broadcast"></i></span>
            </div>
            <div class="adm-progress" role="progressbar" aria-label="Share of active vehicles" aria-valuenow="{{ $pct($activeVehicles) }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $pct($activeVehicles) }}%"></span></div>
            <div class="adm-stat__meta">{{ $pct($activeVehicles) }}% of stock visible on public website</div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="adm-stat adm-stat--warning">
            <div class="adm-stat__top">
                <div>
                    <div class="adm-stat__label">Sold Vehicles</div>
                    <p class="adm-stat__value">{{ number_format($soldVehicles) }}</p>
                </div>
                <span class="adm-stat__icon"><i class="bi bi-bag-check-fill"></i></span>
            </div>
            <div class="adm-progress" role="progressbar" aria-label="Share of sold vehicles" aria-valuenow="{{ $pct($soldVehicles) }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $pct($soldVehicles) }}%"></span></div>
            <div class="adm-stat__meta">{{ $pct($soldVehicles) }}% sell-through &middot; successfully transacted</div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="adm-stat">
            <div class="adm-stat__top">
                <div>
                    <div class="adm-stat__label">Inventory Value</div>
                    <p class="adm-stat__value"><small>Rs.</small> {{ number_format($totalInventoryValue / 1000000, 1) }}<small>M</small></p>
                </div>
                <span class="adm-stat__icon"><i class="bi bi-cash-stack"></i></span>
            </div>
            <div class="adm-stat__meta"><i class="bi bi-graph-up-arrow me-1"></i>Active showroom valuation</div>
        </div>
    </div>
</div>

{{-- Quick actions --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.cars.create') }}" class="adm-quick">
            <span class="adm-quick__icon"><i class="bi bi-plus-circle-fill"></i></span>
            <span><span class="adm-quick__title">Add showroom car</span><span class="adm-quick__sub">Upload photos &amp; specs</span></span>
            <i class="bi bi-arrow-right adm-quick__arrow"></i>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.import-cars.create') }}" class="adm-quick">
            <span class="adm-quick__icon"><i class="bi bi-airplane-engines-fill"></i></span>
            <span><span class="adm-quick__title">Add import vehicle</span><span class="adm-quick__sub">Auction &amp; permit stock</span></span>
            <i class="bi bi-arrow-right adm-quick__arrow"></i>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.happy-customers.create') }}" class="adm-quick">
            <span class="adm-quick__icon"><i class="bi bi-emoji-smile-fill"></i></span>
            <span><span class="adm-quick__title">Add happy customer</span><span class="adm-quick__sub">Handover photo &amp; review</span></span>
            <i class="bi bi-arrow-right adm-quick__arrow"></i>
        </a>
    </div>
    <div class="col-xl-3 col-sm-6">
        <a href="{{ route('admin.tax-rates.index') }}" class="adm-quick">
            <span class="adm-quick__icon"><i class="bi bi-calculator-fill"></i></span>
            <span><span class="adm-quick__title">Update tax rates</span><span class="adm-quick__sub">Duties &amp; excise bands</span></span>
            <i class="bi bi-arrow-right adm-quick__arrow"></i>
        </a>
    </div>
</div>

{{-- Vehicle Management Section --}}
<div class="adm-card overflow-hidden">
    <div class="adm-card__head">
        <div>
            <h2 class="adm-card__title">Vehicle Management Table</h2>
            <p class="adm-card__sub">Manage active listings, specs, status, and Cloudinary media assets</p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="adm-toolbar" role="search">
            <select name="status" class="form-select form-select-sm" aria-label="Filter by status" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Sold" {{ request('status') === 'Sold' ? 'selected' : '' }}>Sold</option>
                <option value="Hidden" {{ request('status') === 'Hidden' ? 'selected' : '' }}>Hidden</option>
            </select>
            <div class="adm-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search title/model..." value="{{ request('search') }}" aria-label="Search vehicles">
            </div>
            <button class="btn btn-ghost btn-sm" type="submit">Search</button>
            @if(request()->hasAny(['status', 'search']))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-link btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table adm-table align-middle">
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th class="d-none d-xxl-table-cell">Brand &amp; Model</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th class="d-none d-xxl-table-cell">Created Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $car)
                    @include('admin.partials.vehicle-row', ['car' => $car])
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="adm-empty">
                                <div class="adm-empty__icon"><i class="bi bi-inbox"></i></div>
                                <h3 class="adm-empty__title">No vehicles found</h3>
                                <p class="adm-empty__text">No vehicles found matching current criteria. Try clearing the filters or add a new car to your showroom.</p>
                                <a href="{{ route('admin.cars.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add First Vehicle</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($vehicles->hasPages())
        <div class="adm-card__foot adm-pager">
            {{ $vehicles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
