@extends('layouts.admin')

@section('title', 'Tax Rates')
@section('page_title', 'Vehicle Import Tax Rates')

@php
    $badge = fn ($s) => match ($s) {
        'CONFIRMED', 'GAZETTE_VERIFIED' => 'bg-success',
        'MISSING' => 'bg-danger',
        default => 'bg-warning text-dark',
    };
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <p class="text-secondary mb-0 small">
        These rates drive the public <a href="{{ route('tax-calculator') }}" target="_blank" class="text-danger">Tax Calculator</a>.
        Update them whenever a new gazette changes duties.
    </p>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.tax-rates.export') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
            <i class="bi bi-download me-1"></i> Export rates.json
        </a>
        <button class="btn btn-outline-danger btn-sm rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#importBox">
            <i class="bi bi-upload me-1"></i> Import rates.json
        </button>
    </div>
</div>

<div class="collapse mb-4" id="importBox">
    <div class="admin-card p-3">
        <form action="{{ route('admin.tax-rates.import') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-center">
            @csrf
            <div class="col-md-8">
                <input type="file" name="rates_file" accept=".json,application/json" class="form-control form-control-admin" required>
                <div class="form-text text-secondary">Upload the <code>rates.json</code> from the VehicleSystem. Duties, excise bands and luxury tax are replaced; anything else in the file is ignored.</div>
            </div>
            <div class="col-md-4">
                <button class="btn btn-danger w-100 rounded-pill" onclick="return confirm('Replace all tax rates with the uploaded file?')">Import</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="admin-card p-4 h-100">
            <h5 class="text-white fw-bold mb-3"><i class="bi bi-percent text-danger me-2"></i>Duties applied to every vehicle</h5>
            <form action="{{ route('admin.tax-rates.settings') }}" method="POST">
                @csrf
                @method('PUT')
                @foreach($dutyFields as $key => $f)
                    <div class="mb-3">
                        <label class="form-label small text-secondary mb-1" for="{{ $key }}">{{ $f['label'] }}</label>
                        <div class="input-group">
                            <input type="number" step="any" min="0" class="form-control form-control-admin" id="{{ $key }}" name="{{ $key }}"
                                   value="{{ old($key, $settings[$key] ?? '') }}" required>
                            <span class="input-group-text bg-dark border-secondary text-secondary small">{{ $f['suffix'] }}</span>
                        </div>
                    </div>
                @endforeach

                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label small text-secondary mb-1">Gazette reference</label>
                        <input type="text" class="form-control form-control-admin" name="gazette_reference" value="{{ old('gazette_reference', $settings['gazette_reference'] ?? '') }}">
                    </div>
                    <div class="col-5">
                        <label class="form-label small text-secondary mb-1">Rates updated</label>
                        <input type="date" class="form-control form-control-admin" name="rates_last_updated" value="{{ old('rates_last_updated', $settings['rates_last_updated'] ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Disclaimer shown under the calculator</label>
                    <textarea class="form-control form-control-admin" name="disclaimer" rows="4">{{ old('disclaimer', $settings['disclaimer'] ?? '') }}</textarea>
                </div>

                <div class="small text-secondary mb-3">
                    VAT &amp; SSCL base = (CIF × (1 + uplift)) + CID + SUR + XID. Luxury tax is <strong>not</strong> in that base – this matches the verified CusDec.
                </div>

                <button class="btn btn-danger rounded-pill px-4"><i class="bi bi-check2 me-1"></i> Save duties</button>
            </form>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="admin-card h-100">
            <div class="p-4 pb-2">
                <h5 class="text-white fw-bold mb-1"><i class="bi bi-ev-front text-danger me-2"></i>Vehicle types – Excise (XID) &amp; Luxury Tax (LXT)</h5>
                <p class="text-secondary small mb-0">Types marked <em>hidden</em> are not offered on the website. A type with a MISSING table shows "contact us" instead of a figure.</p>
            </div>
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Excise</th>
                            <th>Luxury tax</th>
                            <th>Website</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $c)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $c->label }}</div>
                                    <div class="small text-secondary">per {{ $c->unit }}{{ $c->requires_age ? ' · by age' : '' }} · {{ $c->bands_count }} bands</div>
                                </td>
                                <td><span class="badge {{ $badge($c->xid_status) }}">{{ $c->xid_status }}</span></td>
                                <td>
                                    <span class="badge {{ $badge($c->lxt_status) }}">{{ $c->lxt_status }}</span>
                                    @if($c->lxt_threshold !== null)
                                        <div class="small text-secondary mt-1">{{ rtrim(rtrim(number_format($c->lxt_rate, 2), '0'), '.') }}% over Rs. {{ number_format($c->lxt_threshold) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $c->is_public ? 'bg-success' : 'bg-secondary' }}">{{ $c->is_public ? 'Shown' : 'Hidden' }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.tax-rates.classes.edit', $c) }}" class="btn btn-outline-light btn-sm rounded-pill px-3">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
