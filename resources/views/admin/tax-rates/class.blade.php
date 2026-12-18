@extends('layouts.admin')

@section('title', 'Tax Rates – ' . $class->label)
@section('page_title', 'Tax Rates · ' . $class->label)

@section('content')
<div class="adm-page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="adm-section__num" style="width:52px;height:52px;flex-basis:52px;font-size:1.35rem;border-radius:16px"><i class="bi {{ $class->icon ?: 'bi-car-front' }}"></i></span>
        <div>
            <span class="adm-page-head__eyebrow"><i class="bi bi-calculator-fill"></i> Vehicle type</span>
            <h2 class="adm-page-head__title">{{ $class->label }}</h2>
            <div class="d-flex flex-wrap gap-2 mt-2">
                <span class="adm-chip">per {{ $class->unit }}{{ $class->requires_age ? ' · by age' : '' }}</span>
                <span class="adm-pill {{ $class->is_public ? 'adm-pill--success' : 'adm-pill--muted' }}">{{ $class->is_public ? 'Shown on website' : 'Hidden' }}</span>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.tax-rates.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> All tax rates</a>
</div>

<div class="row g-4">
    <div class="col-xxl-4">
        <section class="adm-card adm-section mb-0">
            <header class="adm-section__head">
                <span class="adm-section__num"><i class="bi bi-sliders"></i></span>
                <div>
                    <h3 class="adm-section__title">Vehicle type</h3>
                    <p class="adm-section__sub">Name, help text, excise basis &amp; luxury tax.</p>
                </div>
            </header>
            <div class="adm-section__body">
                <form action="{{ route('admin.tax-rates.classes.update', $class) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="tc_label">Name on website</label>
                        <input type="text" name="label" id="tc_label" class="form-control form-control-admin" value="{{ old('label', $class->label) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tc_desc">Help text for customers</label>
                        <textarea name="description" id="tc_desc" rows="4" class="form-control form-control-admin">{{ old('description', $class->description) }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="tc_basis">Excise charged per</label>
                            <select name="basis" id="tc_basis" class="form-select form-select-admin">
                                <option value="cc" @selected($class->basis === 'cc')>cc</option>
                                <option value="kw" @selected($class->basis === 'kw')>kW</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="tc_icon">Icon (Bootstrap icon)</label>
                            <input type="text" name="icon" id="tc_icon" class="form-control form-control-admin" value="{{ old('icon', $class->icon) }}">
                        </div>
                    </div>

                    <div class="adm-toggle mb-2">
                        <label for="requires_age" class="mb-0">
                            <span class="adm-toggle__title">Age-based excise</span>
                            <span class="adm-toggle__sub">Excise rate depends on vehicle age (≤1 / 1–3 / &gt;3 years)</span>
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="requires_age" name="requires_age" value="1" @checked($class->requires_age)>
                        </div>
                    </div>
                    <div class="adm-toggle mb-3">
                        <label for="is_public" class="mb-0">
                            <span class="adm-toggle__title">Public</span>
                            <span class="adm-toggle__sub">Show this type on the website</span>
                        </label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_public" name="is_public" value="1" @checked($class->is_public)>
                        </div>
                    </div>

                    <hr class="adm-divider">
                    <div class="mb-3">
                        <label class="form-label" for="tc_xid_status">Excise table status</label>
                        <select name="xid_status" id="tc_xid_status" class="form-select form-select-admin">
                            @foreach($statuses as $s)<option @selected($class->xid_status === $s)>{{ $s }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tc_xid_source">Excise source / gazette</label>
                        <textarea name="xid_source" id="tc_xid_source" rows="2" class="form-control form-control-admin">{{ old('xid_source', $class->xid_source) }}</textarea>
                    </div>

                    <hr class="adm-divider">
                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label" for="tc_lxt_threshold">Luxury tax threshold (Rs.)</label>
                            <input type="number" step="any" min="0" name="lxt_threshold" id="tc_lxt_threshold" class="form-control form-control-admin" value="{{ old('lxt_threshold', $class->lxt_threshold) }}">
                        </div>
                        <div class="col-5">
                            <label class="form-label" for="tc_lxt_rate">Rate (%)</label>
                            <input type="number" step="any" min="0" name="lxt_rate" id="tc_lxt_rate" class="form-control form-control-admin" value="{{ old('lxt_rate', $class->lxt_rate) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tc_lxt_status">Luxury tax status</label>
                        <select name="lxt_status" id="tc_lxt_status" class="form-select form-select-admin">
                            @foreach($statuses as $s)<option @selected($class->lxt_status === $s)>{{ $s }}</option>@endforeach
                        </select>
                        <div class="form-text">Charged on the CIF amount above the threshold only.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="tc_sort">Display order</label>
                        <input type="number" name="sort_order" id="tc_sort" class="form-control form-control-admin" value="{{ old('sort_order', $class->sort_order) }}">
                    </div>
                    <button class="btn btn-rn w-100"><i class="bi bi-check2"></i> Save</button>
                </form>
            </div>
        </section>
    </div>

    <div class="col-xxl-8">
        <section class="adm-card overflow-hidden">
            <header class="adm-section__head align-items-start">
                <span class="adm-section__num"><i class="bi bi-table"></i></span>
                <div>
                    <h3 class="adm-section__title">Excise duty bands</h3>
                    <p class="adm-section__sub mb-0" style="line-height:1.55">
                        A band covers everything above the previous band's limit up to its own <strong class="text-white">max {{ $class->unit }}</strong> (blank = no limit).
                        @if($class->basis === 'cc') <strong class="text-white">Flat</strong> bands are checked first and charge a fixed amount for a {{ $class->unit }} range. @endif
                        Leave a rate blank if it is unknown – the calculator will then ask the customer to contact you instead of guessing.
                    </p>
                </div>
            </header>

            @php $inp = 'form-control form-control-admin form-control-sm'; @endphp
            <div class="table-responsive">
                <table class="table adm-table align-middle band-table">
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
                            <th class="text-end" style="width: 110px;"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bands as $band)
                            @php $fid = 'band-' . $band->id; @endphp
                            <tr>
                                <td>
                                    <select name="kind" form="{{ $fid }}" class="form-select form-select-admin form-select-sm" aria-label="Kind">
                                        <option value="per_unit" @selected($band->kind === 'per_unit')>per {{ $class->unit }}</option>
                                        @if($class->basis === 'cc')<option value="flat" @selected($band->kind === 'flat')>flat</option>@endif
                                    </select>
                                </td>
                                @if($class->basis === 'cc')
                                    <td><input type="number" name="min_capacity" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->min_capacity }}" placeholder="—" aria-label="Min {{ $class->unit }}"></td>
                                @endif
                                <td><input type="number" name="max_capacity" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->max_capacity }}" placeholder="no limit" aria-label="Max {{ $class->unit }}"></td>
                                <td><input type="number" step="any" name="rate" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->rate }}" placeholder="missing" aria-label="Rate"></td>
                                @if($class->requires_age)
                                    <td><input type="number" step="any" name="rate_1_3yr" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->rate_1_3yr }}" placeholder="missing" aria-label="Rate 1–3 years"></td>
                                    <td><input type="number" step="any" name="rate_over_3yr" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->rate_over_3yr }}" placeholder="missing" aria-label="Rate over 3 years"></td>
                                    <td><input type="text" name="hs_code" form="{{ $fid }}" class="{{ $inp }}" value="{{ $band->hs_code }}" aria-label="HS code"></td>
                                @endif
                                <td class="text-end text-nowrap">
                                    <div class="adm-actions">
                                        <form id="{{ $fid }}" action="{{ route('admin.tax-rates.bands.update', $band) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button class="btn btn-outline-success btn-icon btn-sm" data-tip="Save band" aria-label="Save band"><i class="bi bi-check2"></i></button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger btn-icon btn-sm" data-tip="Delete band" aria-label="Delete band"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteConfirmModal"
                                                data-delete-url="{{ route('admin.tax-rates.bands.destroy', $band) }}"
                                                data-delete-heading="Delete this band?"
                                                data-delete-message="Delete this excise duty band?"
                                                data-delete-note="The band is removed from the tax calculator immediately."
                                                data-delete-confirm="Yes, Delete Band">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        {{-- New band --}}
                        <tr class="table-active">
                            <td>
                                <select name="kind" form="band-new" class="form-select form-select-admin form-select-sm" aria-label="New band kind">
                                    <option value="per_unit">per {{ $class->unit }}</option>
                                    @if($class->basis === 'cc')<option value="flat">flat</option>@endif
                                </select>
                            </td>
                            @if($class->basis === 'cc')
                                <td><input type="number" name="min_capacity" form="band-new" class="{{ $inp }}" placeholder="flat only" aria-label="New band min {{ $class->unit }}"></td>
                            @endif
                            <td><input type="number" name="max_capacity" form="band-new" class="{{ $inp }}" placeholder="no limit" aria-label="New band max {{ $class->unit }}"></td>
                            <td><input type="number" step="any" name="rate" form="band-new" class="{{ $inp }}" placeholder="rate" aria-label="New band rate"></td>
                            @if($class->requires_age)
                                <td><input type="number" step="any" name="rate_1_3yr" form="band-new" class="{{ $inp }}" aria-label="New band rate 1–3 years"></td>
                                <td><input type="number" step="any" name="rate_over_3yr" form="band-new" class="{{ $inp }}" aria-label="New band rate over 3 years"></td>
                                <td><input type="text" name="hs_code" form="band-new" class="{{ $inp }}" aria-label="New band HS code"></td>
                            @endif
                            <td class="text-end">
                                <form id="band-new" action="{{ route('admin.tax-rates.bands.store', $class) }}" method="POST" class="m-0">
                                    @csrf
                                    <button class="btn btn-rn btn-sm"><i class="bi bi-plus-lg"></i>Add</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
