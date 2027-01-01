@extends('layouts.admin')

@section('title', 'Tax Rates')
@section('page_title', 'Vehicle Import Tax Rates')

@php
    $badge = fn ($s) => match ($s) {
        'CONFIRMED', 'GAZETTE_VERIFIED' => 'adm-pill--success',
        'MISSING' => 'adm-pill--danger',
        default => 'adm-pill--warning',
    };
@endphp

@section('content')
<div class="adm-page-head">
    <div>
        <span class="adm-page-head__eyebrow"><i class="bi bi-calculator-fill"></i> Tax engine</span>
        <h2 class="adm-page-head__title">Import Tax Rates</h2>
        <p class="adm-page-head__sub">
            These rates drive the public <a href="{{ route('tax-calculator') }}" target="_blank" rel="noopener" class="text-danger fw-semibold">Tax Calculator <i class="bi bi-box-arrow-up-right small"></i></a>.
            Update them whenever a new gazette changes duties.
        </p>
    </div>
    <div class="adm-page-head__actions">
        <a href="{{ route('admin.tax-rates.export') }}" class="btn btn-ghost">
            <i class="bi bi-download"></i> Export rates.json
        </a>
        <button class="btn btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#importBox" aria-expanded="false" aria-controls="importBox">
            <i class="bi bi-upload"></i> Import rates.json
        </button>
    </div>
</div>

<div class="collapse" id="importBox">
    <div class="adm-card mb-4">
        <div class="adm-card__body">
            <form action="{{ route('admin.tax-rates.import') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center">
                @csrf
                <div class="col-md-8">
                    <div class="adm-dropzone adm-dropzone--compact" data-dropzone>
                        <input type="file" name="rates_file" accept=".json,application/json" required aria-label="rates.json file">
                        <span class="adm-dropzone__title"><i class="bi bi-filetype-json text-danger me-1"></i> Drop <code>rates.json</code> here, or <span>browse</span></span>
                        <span class="adm-dropzone__hint">Upload the <code>rates.json</code> from the VehicleSystem. Duties, excise bands and luxury tax are replaced; anything else in the file is ignored.</span>
                        <span class="adm-dropzone__files" data-dropzone-files></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-rn w-100 btn-lg" onclick="return confirm('Replace all tax rates with the uploaded file?')"><i class="bi bi-upload"></i> Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <section class="adm-card adm-section h-100 mb-0">
            <header class="adm-section__head">
                <span class="adm-section__num"><i class="bi bi-percent"></i></span>
                <div>
                    <h3 class="adm-section__title">Duties applied to every vehicle</h3>
                    <p class="adm-section__sub">CID, surcharge, VAT, SSCL and related settings.</p>
                </div>
            </header>
            <div class="adm-section__body">
                <form action="{{ route('admin.tax-rates.settings') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        @foreach($dutyFields as $key => $f)
                            <div class="col-sm-6 col-xl-12 col-xxl-6">
                                <label class="form-label" for="{{ $key }}">{{ $f['label'] }}</label>
                                <div class="input-group">
                                    <input type="number" step="any" min="0" class="form-control form-control-admin @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}"
                                           value="{{ old($key, $settings[$key] ?? '') }}" required>
                                    <span class="input-group-text">{{ $f['suffix'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="adm-divider">

                    <div class="row g-3 mb-3">
                        <div class="col-7">
                            <label class="form-label" for="gazette_reference">Gazette reference</label>
                            <input type="text" class="form-control form-control-admin" id="gazette_reference" name="gazette_reference" value="{{ old('gazette_reference', $settings['gazette_reference'] ?? '') }}">
                        </div>
                        <div class="col-5">
                            <label class="form-label" for="rates_last_updated">Rates updated</label>
                            <input type="date" class="form-control form-control-admin" id="rates_last_updated" name="rates_last_updated" value="{{ old('rates_last_updated', $settings['rates_last_updated'] ?? '') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="disclaimer">Disclaimer shown under the calculator</label>
                        <textarea class="form-control form-control-admin" id="disclaimer" name="disclaimer" rows="4">{{ old('disclaimer', $settings['disclaimer'] ?? '') }}</textarea>
                    </div>

                    <div class="adm-info mb-4">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Excise on value = ((CIF × (1 + excise uplift)) + CID × included %) × excise-on-value %. Gazette 2521/43 sets the 10%; the base (CIF + 15% + customs duty) is from Sri Lanka Customs' "Computation of Import Levies".<br>VAT &amp; SSCL base = (CIF × (1 + uplift)) + CID + SUR + both excise parts. Luxury tax is <strong>not</strong> in that base – this matches the verified CusDec.</span>
                    </div>

                    <button class="btn btn-rn"><i class="bi bi-check2"></i> Save duties</button>
                </form>
            </div>
        </section>
    </div>

    <div class="col-xl-7">
        <section class="adm-card h-100 overflow-hidden">
            <header class="adm-section__head">
                <span class="adm-section__num"><i class="bi bi-ev-front-fill"></i></span>
                <div>
                    <h3 class="adm-section__title">Vehicle types – Excise (XID) &amp; Luxury Tax (LXT)</h3>
                    <p class="adm-section__sub">Types marked <em>hidden</em> are not offered on the website. A type with a MISSING table shows "contact us" instead of a figure.</p>
                </div>
            </header>
            <div class="table-responsive">
                <table class="table adm-table align-middle">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Excise</th>
                            <th>Luxury tax</th>
                            <th>Website</th>
                            <th class="text-end"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $c)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="adm-section__num" style="width:36px;height:36px;flex-basis:36px;font-size:.95rem"><i class="bi {{ $c->icon ?: 'bi-car-front' }}"></i></span>
                                        <div>
                                            <a href="{{ route('admin.tax-rates.classes.edit', $c) }}" class="adm-vehicle__title">{{ $c->label }}</a>
                                            <div class="small text-secondary">per {{ $c->unit }}{{ $c->requires_age ? ' · by age' : '' }} · {{ $c->bands_count }} bands</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-pill {{ $badge($c->xid_status) }}">{{ $c->xid_status }}</span></td>
                                <td>
                                    <span class="adm-pill {{ $badge($c->lxt_status) }}">{{ $c->lxt_status }}</span>
                                    @if($c->lxt_threshold !== null)
                                        <div class="small text-secondary mt-1 text-nowrap">{{ rtrim(rtrim(number_format($c->lxt_rate, 2), '0'), '.') }}% over Rs. {{ number_format($c->lxt_threshold) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="adm-pill {{ $c->is_public ? 'adm-pill--success' : 'adm-pill--muted' }}">{{ $c->is_public ? 'Shown' : 'Hidden' }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.tax-rates.classes.edit', $c) }}" class="btn btn-ghost btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
