@extends('layout')

@section('title', 'Vehicle Import Tax Calculator Sri Lanka ' . now()->year . ' – Excise, Customs & VAT | RN Enterprises')
@section('canonical', route('tax-calculator'))
@section('meta_description', 'Free Sri Lanka vehicle import tax calculator. Enter the CIF value in Yen, Rupees or USD and see Customs Duty, Excise Duty per cc / kW and the new 10% on value, Luxury Tax, VAT and SSCL for petrol, hybrid and e-POWER vehicles.')

@php
    $q = fn ($key, $default = null) => request()->query($key, $default);
    $currency = $q('currency', 'JPY');
    $examples = [
        'petrol' => 'e.g. Wagon R, Swift, Vitz',
        'hybrid' => 'e.g. Aqua, Prius, Vezel e:HEV',
        'ev' => 'e.g. Nissan Note / Serena e-POWER',
    ];
@endphp

@section('body_class', 'rn-calc-page')

@section('content')

<section class="rn-page-hero rn-calc-hero">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                <li><a href="{{ route('calculator') }}">Calculators</a></li>
                <li aria-current="page">Import Tax Calculator</li>
            </ol>
            <span class="rn-eyebrow">Sri Lanka vehicle import tax calculator</span>
            <h1 class="rn-h1">How much tax will <span class="rn-grad-text">my car cost?</span></h1>
            <p class="rn-lead mb-0">Three quick steps. Get the full Sri Lanka vehicle import tax breakdown instantly – Customs Duty, Excise Duty, Luxury Tax, VAT and SSCL – in Yen, Rupees or Dollars.</p>
        </div>
    </div>
</section>

<section class="tx-section">
    <div class="container">
        <div class="row g-4 align-items-start">

            {{-- ================= FORM ================= --}}
            <div class="col-lg-6">
                <form method="GET" action="{{ route('tax-calculator') }}#taxResult" class="tx-card" id="taxForm" novalidate
                      data-result-url="{{ route('tax-calculator.result') }}">

                    {{-- Step 1 --}}
                    <fieldset class="tx-step">
                        <legend class="tx-step-title"><span class="tx-num">1</span> What type of vehicle is it?</legend>
                        <div class="tx-types">
                            @foreach($classes as $class)
                                <label class="tx-type">
                                    <input type="radio" name="fuel_class" value="{{ $class->key }}"
                                           data-basis="{{ $class->basis }}" data-age="{{ $class->requires_age ? 1 : 0 }}"
                                           data-desc="{{ $class->description }}"
                                           @checked($selected && $selected->key === $class->key)>
                                    <span class="tx-type-card">
                                        <i class="bi {{ $class->icon ?? 'bi-car-front-fill' }}"></i>
                                        <span class="tx-type-name">{{ $class->label }}</span>
                                        <span class="tx-type-eg">{{ $examples[$class->key] ?? 'taxed per ' . $class->unit }}</span>
                                        <i class="bi bi-check-circle-fill tx-type-check"></i>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="tx-note" id="typeDesc" @if(!$selected?->description) hidden @endif><i class="bi bi-info-circle"></i> <span>{{ $selected?->description }}</span></p>
                        <div class="tx-err" data-err="fuel_class">@error('fuel_class') {{ $message }} @enderror</div>
                    </fieldset>

                    {{-- Step 2 --}}
                    <fieldset class="tx-step">
                        <legend class="tx-step-title"><span class="tx-num">2</span> Engine size</legend>

                        <div id="ccField">
                            <label class="tx-label" for="cc">Engine capacity</label>
                            <div class="tx-input">
                                <input type="text" inputmode="numeric" autocomplete="off" id="cc" name="cc" data-num
                                       value="{{ $q('cc') }}" placeholder="1,496">
                                <span>cc</span>
                            </div>
                            <div class="tx-hint">Shown on the export certificate. A few cc can change the tax band.</div>
                            <div class="tx-err" data-err="cc">@error('cc') {{ $message }} @enderror</div>
                        </div>

                        <div id="kwField">
                            <label class="tx-label" for="kw">Motor power</label>
                            <div class="tx-input">
                                <input type="text" inputmode="numeric" autocomplete="off" id="kw" name="kw" data-num
                                       value="{{ $q('kw') }}" placeholder="120">
                                <span>kW</span>
                            </div>
                            <div class="tx-hint">Electric motor output, from the spec sheet.</div>
                            <div class="tx-err" data-err="kw">@error('kw') {{ $message }} @enderror</div>
                        </div>

                        <div id="ageField" class="mt-3">
                            <label class="tx-label">How old will it be when it clears customs?</label>
                            <div class="tx-pills">
                                @foreach(['le_1yr' => 'Under 1 year', 'yr1_to_3' => '1 – 3 years', 'over_3yr' => 'Over 3 years'] as $key => $label)
                                    <label>
                                        <input type="radio" name="age_band" value="{{ $key }}" @checked($q('age_band', 'le_1yr') === $key)>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="tx-hint">Count from the manufacture month. For these vehicles the tax rate goes up with age.</div>
                            <div class="tx-err" data-err="age_band">@error('age_band') {{ $message }} @enderror</div>
                        </div>
                    </fieldset>

                    {{-- Step 3 --}}
                    <fieldset class="tx-step">
                        <legend class="tx-step-title"><span class="tx-num">3</span> CIF value</legend>

                        <details class="tx-what">
                            <summary><i class="bi bi-question-circle"></i> What is CIF?</summary>
                            <p>CIF = <strong>C</strong>ost of the vehicle + <strong>I</strong>nsurance + <strong>F</strong>reight (shipping) to Colombo. It is the total value your taxes are calculated on.</p>
                        </details>

                        <label class="tx-label">Currency</label>
                        <div class="tx-pills tx-currency">
                            @foreach($currencies as $code => $c)
                                <label>
                                    <input type="radio" name="currency" value="{{ $code }}" data-symbol="{{ $c['symbol'] }}" @checked($currency === $code)>
                                    <span><b>{{ $c['symbol'] }}</b> {{ $code }}</span>
                                </label>
                            @endforeach
                        </div>

                        <label class="tx-label mt-3" for="cif_amount">CIF amount</label>
                        <div class="tx-input tx-input-lg">
                            <span id="cifSymbol">{{ $currencies[$currency]['symbol'] ?? '¥' }}</span>
                            <input type="text" inputmode="decimal" autocomplete="off" id="cif_amount" name="cif_amount" data-num
                                   value="{{ $q('cif_amount') }}" placeholder="3,000,000" required>
                        </div>
                        <div class="tx-err" data-err="cif_amount">@error('cif_amount') {{ $message }} @enderror</div>

                        <div id="rateField" class="mt-3">
                            <label class="tx-label" for="exchange_rate">Exchange rate</label>
                            <div class="tx-rate">
                                <span>1 <b id="rateCode">{{ $currency }}</b> =</span>
                                <div class="tx-input">
                                    <span>Rs.</span>
                                    <input type="text" inputmode="decimal" autocomplete="off" id="exchange_rate" name="exchange_rate" data-num
                                           value="{{ $q('exchange_rate') }}" placeholder="2.11">
                                </div>
                            </div>
                            <div class="tx-hint">Use your bank's selling rate for today.</div>
                            <div class="tx-err" data-err="exchange_rate">@error('exchange_rate') {{ $message }} @enderror</div>
                        </div>

                        <div class="tx-converted" id="lkrPreview" hidden>
                            <i class="bi bi-arrow-left-right"></i> CIF in rupees: <strong id="lkrValue"></strong>
                        </div>
                    </fieldset>

                    <div class="tx-actions">
                        <button type="submit" class="tx-btn"><i class="bi bi-calculator-fill"></i> Calculate tax</button>
                        <a href="{{ route('tax-calculator') }}" class="tx-btn-ghost">Start over</a>
                    </div>
                </form>
            </div>

            {{-- ================= RESULT ================= --}}
            <div class="col-lg-6 tx-sticky">
                <div class="tx-card tx-result-card" id="taxResult" aria-live="polite">
                    @include('partials.tax-result')
                </div>

                @if($disclaimer)
                    <p class="tx-disclaimer">
                        <i class="bi bi-shield-check"></i>
                        <span>{{ $disclaimer }}
                            @if($gazette || $ratesDate)
                                <br><small>Rates: {{ $gazette ? 'Gazette ' . $gazette : '' }}{{ $gazette && $ratesDate ? ' · ' : '' }}{{ $ratesDate ? 'updated ' . $ratesDate : '' }}</small>
                            @endif
                        </span>
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ================= RATES & FAQ (also what search engines read) ================= --}}
<section class="tx-info">
    <div class="container">
        @if(count($rateTables))
            <h2 class="tx-info-title">Sri Lanka vehicle excise duty rates {{ now()->year }}</h2>
            <p class="tx-info-lead">Excise duty is usually the largest import tax. These are the excise rates{{ $gazette ? ' from Gazette ' . $gazette : '' }}{{ $xavRate ? ', plus ' . $xavRate . ' of the vehicle value on every vehicle' : '' }}.</p>
            <div class="row g-4">
                @foreach($rateTables as $t)
                    <div class="{{ count($t['columns']) > 1 ? 'col-12' : 'col-lg-6' }}">
                        <div class="tx-rate-table">
                            <h3>{{ $t['label'] }} – excise duty per {{ $t['unit'] }}</h3>
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">{{ $t['unit'] === 'kW' ? 'Motor power' : 'Engine capacity' }}</th>
                                            @foreach($t['columns'] as $col)<th scope="col" class="text-end">{{ $col }}</th>@endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($t['rows'] as [$range, $values])
                                            <tr>
                                                <td>{{ $range }}</td>
                                                @foreach($values as $v)<td class="text-end">{{ $v }}</td>@endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($xavRate)
                                <p class="tx-rate-note"><i class="bi bi-plus-circle"></i> Plus {{ $xavRate }} of the vehicle value, added to the excise duty on every vehicle (Gazette 2521/43, from 1 January 2027).</p>
                            @endif
                            @unless($t['verified'])
                                <p class="tx-rate-note"><i class="bi bi-exclamation-circle"></i> Not yet confirmed against the gazette – contact us before relying on these rates.</p>
                            @endunless
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="tx-info-title mt-5">Frequently asked questions</h2>
        <div class="tx-faq">
            @foreach($faqs as $faq)
                <details @if($loop->first) open @endif>
                    <summary>{{ $faq['q'] }} <i class="bi bi-plus-lg"></i></summary>
                    <p>{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@push('structured_data')
{!! \App\Support\Seo::jsonLd([
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'Sri Lanka Vehicle Import Tax Calculator',
    'url' => route('tax-calculator'),
    'applicationCategory' => 'FinanceApplication',
    'operatingSystem' => 'Any',
    'description' => 'Estimate Customs Duty, Excise Duty (including the 2027 10% on value), Luxury Tax, VAT and SSCL for importing a petrol, hybrid or e-POWER vehicle to Sri Lanka from the CIF value in JPY, LKR or USD.',
    'offers' => ['@type' => 'Offer', 'price' => 0, 'priceCurrency' => 'LKR'],
    'provider' => ['@id' => url('/') . '#business'],
]) !!}
{!! \App\Support\Seo::jsonLd([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $faqs),
]) !!}
{!! \App\Support\Seo::jsonLd(\App\Support\Seo::breadcrumbs(['Home' => url('/'), 'Vehicle Import Tax Calculator' => null])) !!}
@endpush

{{-- Mobile: keep the total in view while scrolling the form --}}
<button type="button" class="tx-mobile-total" id="mobileTotal" hidden>
    <span>Estimated tax</span>
    <strong id="mobileTotalValue"></strong>
    <i class="bi bi-chevron-up"></i>
</button>

@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('taxForm');
    if (!form) return;
    const $ = (id) => document.getElementById(id);
    const panel = $('taxResult');
    const checked = (name) => form.querySelector('input[name="' + name + '"]:checked');
    const plain = (v) => (v || '').replace(/[,\s]/g, '');

    // ----- thousand separators while typing -----
    function formatNum(input) {
        const raw = plain(input.value);
        if (raw === '' || isNaN(raw)) return;
        const [int, dec] = raw.split('.');
        const pos = input.value.length - input.selectionStart;
        input.value = Number(int).toLocaleString('en-US') + (dec !== undefined ? '.' + dec : '');
        const p = Math.max(0, input.value.length - pos);
        try { input.setSelectionRange(p, p); } catch (e) {}
    }
    form.querySelectorAll('[data-num]').forEach(i => {
        i.addEventListener('input', () => { i.value = i.value.replace(/[^0-9.,]/g, ''); formatNum(i); });
        formatNum(i);
    });

    // ----- show the right fields -----
    function syncType() {
        const t = checked('fuel_class');
        if (!t) return;
        const kw = t.dataset.basis === 'kw';
        const age = t.dataset.age === '1';
        $('ccField').hidden = kw;  $('cc').disabled = kw;
        $('kwField').hidden = !kw; $('kw').disabled = !kw;
        $('ageField').hidden = !age;
        form.querySelectorAll('input[name=age_band]').forEach(i => i.disabled = !age);
        $('typeDesc').querySelector('span').textContent = t.dataset.desc || '';
        $('typeDesc').hidden = !t.dataset.desc;
    }

    function syncCurrency() {
        const c = checked('currency');
        if (!c) return;
        const lkr = c.value === 'LKR';
        $('cifSymbol').textContent = c.dataset.symbol;
        $('rateCode').textContent = c.value;
        $('rateField').hidden = lkr;
        $('exchange_rate').disabled = lkr;
        preview();
    }

    function preview() {
        const c = checked('currency');
        const amt = parseFloat(plain($('cif_amount').value));
        const rate = parseFloat(plain($('exchange_rate').value));
        const show = c && c.value !== 'LKR' && amt > 0 && rate > 0;
        $('lkrPreview').hidden = !show;
        if (show) $('lkrValue').textContent = 'Rs. ' + Math.round(amt * rate).toLocaleString('en-US');
    }

    // ----- live results -----
    function ready() {
        const t = checked('fuel_class'), c = checked('currency');
        if (!t || !c) return false;
        const cap = t.dataset.basis === 'kw' ? $('kw') : $('cc');
        if (!(parseFloat(plain(cap.value)) > 0)) return false;
        if (!(parseFloat(plain($('cif_amount').value)) > 0)) return false;
        if (c.value !== 'LKR' && !(parseFloat(plain($('exchange_rate').value)) > 0)) return false;
        return true;
    }

    function clearErrors() { form.querySelectorAll('[data-err]').forEach(e => e.textContent = ''); }

    let timer, seq = 0;
    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(update, 350);
    }

    async function update() {
        if (!ready()) return;
        const params = new URLSearchParams(new FormData(form));
        ['cc', 'kw', 'cif_amount', 'exchange_rate'].forEach(k => params.has(k) && params.set(k, plain(params.get(k))));
        const id = ++seq;
        panel.classList.add('is-loading');
        try {
            const res = await fetch(form.dataset.resultUrl + '?' + params, {
                headers: { 'Accept': 'application/json, text/html', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (id !== seq) return;
            clearErrors();
            if (res.status === 422) {
                const body = await res.json();
                Object.entries(body.errors || {}).forEach(([k, v]) => {
                    const el = form.querySelector('[data-err="' + k + '"]');
                    if (el) el.textContent = v[0];
                });
                return;
            }
            if (!res.ok) return;
            panel.innerHTML = await res.text();
            history.replaceState(null, '', form.action.split('#')[0] + '?' + params);
            syncMobileTotal();
        } catch (e) {
            // network hiccup: the Calculate button still works
        } finally {
            if (id === seq) panel.classList.remove('is-loading');
        }
    }

    // ----- mobile total bar -----
    const bar = $('mobileTotal');
    let panelVisible = true;
    function syncMobileTotal() {
        const r = panel.querySelector('[data-total]');
        bar.hidden = !r || panelVisible || window.innerWidth >= 992;
        if (r) $('mobileTotalValue').textContent = r.dataset.total;
    }
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([e]) => { panelVisible = e.isIntersecting; syncMobileTotal(); }, { threshold: 0.15 }).observe(panel);
    }
    bar.addEventListener('click', () => panel.scrollIntoView({ behavior: 'smooth', block: 'start' }));
    window.addEventListener('resize', syncMobileTotal);

    // ----- wire up -----
    form.querySelectorAll('input[name=fuel_class]').forEach(i => i.addEventListener('change', () => { syncType(); schedule(); }));
    form.querySelectorAll('input[name=currency]').forEach(i => i.addEventListener('change', () => { syncCurrency(); schedule(); }));
    form.querySelectorAll('input[name=age_band]').forEach(i => i.addEventListener('change', schedule));
    ['cc', 'kw', 'cif_amount', 'exchange_rate'].forEach(id => $(id).addEventListener('input', () => { preview(); schedule(); }));
    form.addEventListener('submit', (e) => {
        form.querySelectorAll('[data-num]').forEach(i => i.value = plain(i.value));
    });

    syncType();
    syncCurrency();
    syncMobileTotal();
})();
</script>
@endpush
