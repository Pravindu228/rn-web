@extends('layouts.admin')

@section('title', 'Tax Rates – ' . $class->label)
@section('page_title', 'Tax Rates · ' . $class->label)

@push('admin_styles')
<style>
    .band-table input { min-width: 115px; }
    .band-table select { min-width: 120px; }
</style>
@endpush

@section('content')
<a href="{{ route('admin.tax-rates.index') }}" class="btn btn-link text-secondary px-0 mb-3"><i class="bi bi-arrow-left me-1"></i> All tax rates</a>

<div class="row g-4">
    <div class="col-xxl-4">
        <div class="admin-card p-4">
            <h5 class="text-white fw-bold mb-3">Vehicle type</h5>
            <form action="{{ route('admin.tax-rates.classes.update', $class) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Name on website</label>
                    <input type="text" name="label" class="form-control form-control-admin" value="{{ old('label', $class->label) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Help text for customers</label>
                    <textarea name="description" rows="4" class="form-control form-control-admin">{{ old('description', $class->description) }}</textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small text-secondary mb-1">Excise charged per</label>
                        <select name="basis" class="form-select form-select-admin">
                            <option value="cc" @selected($class->basis === 'cc')>cc</option>
                            <option value="kw" @selected($class->basis === 'kw')>kW</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-secondary mb-1">Icon (Bootstrap icon)</label>
                        <input type="text" name="icon" class="form-control form-control-admin" value="{{ old('icon', $class->icon) }}">
                    </div>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="requires_age" name="requires_age" value="1" @checked($class->requires_age)>
                    <label class="form-check-label small" for="requires_age">Excise rate depends on vehicle age (≤1 / 1–3 / &gt;3 years)</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_public" name="is_public" value="1" @checked($class->is_public)>
                    <label class="form-check-label small" for="is_public">Show this type on the website</label>
                </div>

                <hr class="border-secondary">
                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Excise table status</label>
                    <select name="xid_status" class="form-select form-select-admin">
                        @foreach($statuses as $s)<option @selected($class->xid_status === $s)>{{ $s }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Excise source / gazette</label>
                    <textarea name="xid_source" rows="2" class="form-control form-control-admin">{{ old('xid_source', $class->xid_source) }}</textarea>
                </div>

                <hr class="border-secondary">
                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label small text-secondary mb-1">Luxury tax threshold (Rs.)</label>
                        <input type="number" step="any" min="0" name="lxt_threshold" class="form-control form-control-admin" value="{{ old('lxt_threshold', $class->lxt_threshold) }}">
                    </div>
                    <div class="col-5">
                        <label class="form-label small text-secondary mb-1">Rate (%)</label>
                        <input type="number" step="any" min="0" name="lxt_rate" class="form-control form-control-admin" value="{{ old('lxt_rate', $class->lxt_rate) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Luxury tax status</label>
                    <select name="lxt_status" class="form-select form-select-admin">
                        @foreach($statuses as $s)<option @selected($class->lxt_status === $s)>{{ $s }}</option>@endforeach
                    </select>
                    <div class="form-text text-secondary">Charged on the CIF amount above the threshold only.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-secondary mb-1">Display order</label>
                    <input type="number" name="sort_order" class="form-control form-control-admin" value="{{ old('sort_order', $class->sort_order) }}">
                </div>
                <button class="btn btn-danger rounded-pill px-4"><i class="bi bi-check2 me-1"></i> Save</button>
            </form>
        </div>
    </div>

    <div class="col-xxl-8">
        <div class="admin-card">
            <div class="p-4 pb-2">
                <h5 class="text-white fw-bold mb-1">Excise duty bands</h5>
                <p class="text-secondary small mb-0">
                    A band covers everything above the previous band's limit up to its own <strong>max {{ $class->unit }}</strong> (blank = no limit).
                    @if($class->basis === 'cc') <strong>Flat</strong> bands are checked first and charge a fixed amount for a {{ $class->unit }} range. @endif
                    Leave a rate blank if it is unknown – the calculator will then ask the customer to contact you instead of guessing.
                </p>
            </div>

            @php $inp = 'form-control form-control-admin form-control-sm'; @endphp
            <div class="table-responsive">
                <table class="table admin-table mb-0 align-middle band-table">
                    <thead>
                        <tr>
                            <th>Kind</th>
                            @if($class->basis === 'cc')<th>Min {{ $class->unit }}</th>@endif
                            <th>Max {{ $class->unit }}</th>
                            @if($class->requires_age)
                                <th>≤ 1 yr</th><th>1–3 yrs</th><th>&gt; 3 yrs</th><th>HS code</th>
                            @else
                                <th>Rate (Rs.)</th>
                            @endif
                            <th class="text-end" style="width: 150px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bands as $band)
                            @php $fid = 'band-' . $band->id; @endphp
                            <tr>
                                <td>
                                    <select name="kind" form="{{ $fid }}" class="form-select form-select-admin form-select-sm">
                                        <option value="per_unit" @selected($band->kind === 'per_unit')>per {{ $class->unit }}</option>
                                        @if($class->basis === 'cc')<option value="flat" @selected($band->kind === 'flat')>flat</option>@endif
                                    </select>
                                </td>
                                @if($class->basis === 'cc')
                                    <td><input type="number" name="min_capacity" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->min_capacity }}" placeholder="—"></td>
                                @endif
                                <td><input type="number" name="max_capacity" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->max_capacity }}" placeholder="no limit"></td>
                                <td><input type="number" step="any" name="rate" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->rate }}" placeholder="missing"></td>
                                @if($class->requires_age)
                                    <td><input type="number" step="any" name="rate_1_3yr" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->rate_1_3yr }}" placeholder="missing"></td>
                                    <td><input type="number" step="any" name="rate_over_3yr" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->rate_over_3yr }}" placeholder="missing"></td>
                                    <td><input type="text" name="hs_code" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->hs_code }}"></td>
                                @endif
                                <td class="text-end text-nowrap">
                                    <form id="{{ $fid }}" action="{{ route('admin.tax-rates.bands.update', $band) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-outline-success btn-sm rounded-pill px-2" title="Save"><i class="bi bi-check2"></i></button>
                                    </form>
                                    <form action="{{ route('admin.tax-rates.bands.destroy', $band) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this band?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm rounded-pill px-2" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        {{-- New band --}}
                        <tr class="table-active">
                            <td>
                                <select name="kind" form="band-new" class="form-select form-select-admin form-select-sm">
                                    <option value="per_unit">per {{ $class->unit }}</option>
                                    @if($class->basis === 'cc')<option value="flat">flat</option>@endif
                                </select>
                            </td>
                            @if($class->basis === 'cc')
                                <td><input type="number" name="min_capacity" form="band-new" class="{{ $inp }}" placeholder="flat only"></td>
                            @endif
                            <td><input type="number" name="max_capacity" form="band-new" class="{{ $inp }}" placeholder="no limit"></td>
                            <td><input type="number" step="any" name="rate" form="band-new" class="{{ $inp }}" placeholder="rate"></td>
                            @if($class->requires_age)
                                <td><input type="number" step="any" name="rate_1_3yr" form="band-new" class="{{ $inp }}"></td>
                                <td><input type="number" step="any" name="rate_over_3yr" form="band-new" class="{{ $inp }}"></td>
                                <td><input type="text" name="hs_code" form="band-new" class="{{ $inp }}"></td>
                            @endif
                            <td class="text-end">
                                <form id="band-new" action="{{ route('admin.tax-rates.bands.store', $class) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-danger btn-sm rounded-pill px-3"><i class="bi bi-plus-lg me-1"></i>Add</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
