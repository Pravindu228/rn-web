@extends('layout')

@section('title', 'Vehicle Leasing Calculator Sri Lanka | RN Enterprises')
@section('canonical', route('leasing-calculator'))
@section('meta_description', 'Free Sri Lanka vehicle leasing calculator by RN Enterprises PVT LTD. Estimate your monthly lease rental in LKR, total payments, and total interest.')

@php
    $q = fn ($key, $default = null) => request()->query($key, $default);
    $leasePeriod = (int) $q('lease_period', 60);
    $downPayments = (int) $q('down_payments', 0);
    $rawAmount = $q('lease_amount');
    $formattedAmount = $rawAmount !== null && $rawAmount !== ''
        ? number_format((float) str_replace([',', ' '], '', $rawAmount))
        : '';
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
                <li aria-current="page">Leasing Calculator</li>
            </ol>
            <span class="rn-eyebrow">Vehicle leasing rental estimator</span>
            <h1 class="rn-h1">Leasing <span class="rn-grad-text">Calculator</span></h1>
            <p class="rn-lead mb-0">Estimate your monthly vehicle lease rental in Sri Lankan Rupees (LKR) using lease amount, tenure, advance down payments and annual interest rate.</p>
            <a href="{{ route('calculator') }}" class="rn-btn rn-btn--ghost rn-btn--sm mt-4">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Calculators
            </a>
        </div>
    </div>
</section>

<section class="tx-section">
    <div class="container">
        <div class="row g-4 align-items-start">

            {{-- ================= INPUT FORM ================= --}}
            <div class="col-lg-6">
                <form method="GET" action="{{ route('leasing-calculator') }}#leasingResult"
                      class="tx-card" id="leasingForm" novalidate
                      data-result-url="{{ route('leasing-calculator.result') }}">

                    <div class="lc-form-header">
                        <h2>Enter Lease Details</h2>
                        <p>Fill in the fields below and click <strong>Calculate</strong> to estimate your monthly rental.</p>
                    </div>

                    {{-- 1. Lease Amount (LKR) --}}
                    <div class="lc-field">
                        <label class="tx-label" for="lease_amount">1. Lease Amount (LKR)</label>
                        <div class="tx-input">
                            <input type="text" inputmode="numeric" autocomplete="off"
                                   id="lease_amount" name="lease_amount"
                                   value="{{ $formattedAmount }}"
                                   placeholder="5,000,000"
                                   aria-describedby="leaseAmountHint leaseAmountErr">
                            <span>LKR</span>
                        </div>
                        <div class="tx-hint" id="leaseAmountHint">Enter the total amount you plan to finance (minimum LKR 10,000).</div>
                        <div class="tx-err" id="leaseAmountErr" data-err="lease_amount">
                            @if(!empty($validationErrors['lease_amount']))
                                {{ $validationErrors['lease_amount'][0] }}
                            @endif
                        </div>
                    </div>

                    {{-- 2. Lease Period (12 - 96 months) --}}
                    <div class="lc-field">
                        <label class="tx-label" for="lease_period">2. Lease Period (Months)</label>
                        <div class="tx-input lc-select-wrap">
                            <select id="lease_period" name="lease_period" class="lc-select" aria-describedby="leasePeriodHint leasePeriodErr">
                                @for($m = 12; $m <= 96; $m++)
                                    <option value="{{ $m }}" @selected($leasePeriod === $m)>
                                        {{ $m }} Months @if($m % 12 === 0) ({{ $m / 12 }} {{ $m === 12 ? 'Year' : 'Years' }}) @endif
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="tx-hint" id="leasePeriodHint">Select a repayment period between 12 and 96 months.</div>
                        <div class="tx-err" id="leasePeriodErr" data-err="lease_period">
                            @if(!empty($validationErrors['lease_period']))
                                {{ $validationErrors['lease_period'][0] }}
                            @endif
                        </div>
                    </div>

                    {{-- 3. Number of Down Payments (0 - 5 months) --}}
                    <div class="lc-field">
                        <label class="tx-label" for="down_payments">3. Number of Down Payments (Advance Rentals)</label>
                        <div class="tx-input lc-select-wrap">
                            <select id="down_payments" name="down_payments" class="lc-select" aria-describedby="downPaymentsHint downPaymentsErr">
                                @for($d = 0; $d <= 5; $d++)
                                    <option value="{{ $d }}" @selected($downPayments === $d)>
                                        {{ $d }} {{ $d === 1 ? 'Month' : 'Months' }} @if($d === 0) (No advance rental) @endif
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="tx-hint" id="downPaymentsHint">
                            Number of monthly lease rentals paid upfront at lease signing (0 to 5 months). Paying advance rentals reduces the remaining financed balance.
                        </div>
                        <div class="tx-err" id="downPaymentsErr" data-err="down_payments">
                            @if(!empty($validationErrors['down_payments']))
                                {{ $validationErrors['down_payments'][0] }}
                            @endif
                        </div>
                    </div>

                    {{-- 4. Annual Interest Rate (% p.a.) --}}
                    <div class="lc-field">
                        <label class="tx-label" for="interest_rate">4. Annual Interest Rate (% p.a.)</label>
                        <div class="tx-input">
                            <input type="text" inputmode="decimal" autocomplete="off"
                                   id="interest_rate" name="interest_rate"
                                   value="{{ $q('interest_rate') }}"
                                   placeholder="14.5"
                                   aria-describedby="interestRateHint interestRateErr">
                            <span>% p.a.</span>
                        </div>
                        <div class="tx-hint" id="interestRateHint">Enter the annual leasing interest rate (e.g. 14.5, or 0 for interest-free).</div>
                        <div class="tx-err" id="interestRateErr" data-err="interest_rate">
                            @if(!empty($validationErrors['interest_rate']))
                                {{ $validationErrors['interest_rate'][0] }}
                            @endif
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="lc-actions">
                        <button type="submit" class="lc-btn-calculate" id="lcCalculateBtn">
                            <i class="bi bi-calculator me-2"></i> Calculate
                        </button>
                        <button type="button" class="lc-btn-reset" id="lcResetBtn">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </button>
                    </div>
                </form>
            </div>

            {{-- ================= RESULT PANEL ================= --}}
            <div class="col-lg-6">
                <div class="tx-result-wrap" id="leasingResult" aria-live="polite">
                    <div class="tx-card" id="leasingResultBody">
                        @include('partials.leasing-result', ['result' => $result])
                    </div>

                    <div class="tx-disclaimer">
                        <i class="bi bi-shield-check"></i>
                        <span>
                            This calculator provides an estimated rental for planning purposes only. Actual leasing rentals may vary depending on lender terms, fees, insurance and other charges.
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('leasingForm');
    if (!form) return;

    const amountInput = document.getElementById('lease_amount');
    const periodSelect = document.getElementById('lease_period');
    const downSelect = document.getElementById('down_payments');
    const rateInput = document.getElementById('interest_rate');
    const resetBtn = document.getElementById('lcResetBtn');
    const resultBody = document.getElementById('leasingResultBody');
    const resultWrap = document.getElementById('leasingResult');

    const defaultEmptyHtml = resultBody.innerHTML;

    const parseRawNumber = (val) => {
        if (!val) return NaN;
        const cleaned = String(val).replace(/,/g, '').trim();
        if (cleaned === '') return NaN;
        return Number(cleaned);
    };

    const formatThousands = (val) => {
        const digits = String(val).replace(/[^\d]/g, '');
        if (!digits) return '';
        return Number(digits).toLocaleString('en-US');
    };

    amountInput.addEventListener('input', () => {
        const cursorFromEnd = amountInput.value.length - (amountInput.selectionStart || 0);
        const formatted = formatThousands(amountInput.value);
        amountInput.value = formatted;
        const newPos = Math.max(0, formatted.length - cursorFromEnd);
        amountInput.setSelectionRange(newPos, newPos);
        clearFieldError('lease_amount');
    });

    rateInput.addEventListener('input', () => {
        rateInput.value = rateInput.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
        clearFieldError('interest_rate');
    });

    periodSelect.addEventListener('change', () => clearFieldError('lease_period'));
    downSelect.addEventListener('change', () => clearFieldError('down_payments'));

    const clearFieldError = (field) => {
        const el = form.querySelector(`[data-err="${field}"]`);
        if (el) el.textContent = '';
    };

    const clearAllErrors = () => {
        form.querySelectorAll('[data-err]').forEach((el) => {
            el.textContent = '';
        });
    };

    const setErrors = (errors) => {
        clearAllErrors();
        Object.entries(errors).forEach(([field, msgs]) => {
            const el = form.querySelector(`[data-err="${field}"]`);
            if (el && Array.isArray(msgs) && msgs.length > 0) {
                el.textContent = msgs[0];
            }
        });
    };

    const validateClient = () => {
        const errors = {};
        const amount = parseRawNumber(amountInput.value);
        const period = parseInt(periodSelect.value, 10);
        const down = parseInt(downSelect.value, 10);
        const rate = parseRawNumber(rateInput.value);

        if (!Number.isFinite(amount)) {
            errors.lease_amount = ['Please enter a lease amount in LKR.'];
        } else if (amount < 10000) {
            errors.lease_amount = ['Lease amount must be at least LKR 10,000.'];
        } else if (amount > 1000000000) {
            errors.lease_amount = ['Lease amount cannot exceed LKR 1,000,000,000.'];
        }

        if (!Number.isInteger(period) || period < 12 || period > 96) {
            errors.lease_period = ['Please select a lease period between 12 and 96 months.'];
        }

        if (!Number.isInteger(down) || down < 0 || down > 5) {
            errors.down_payments = ['Number of down payments must be between 0 and 5 months.'];
        }

        if (!Number.isFinite(rate)) {
            errors.interest_rate = ['Please enter an annual interest rate (% p.a.).'];
        } else if (rate < 0) {
            errors.interest_rate = ['Annual interest rate cannot be negative.'];
        } else if (rate > 100) {
            errors.interest_rate = ['Annual interest rate cannot exceed 100%.'];
        }

        return errors;
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const errors = validateClient();
        if (Object.keys(errors).length > 0) {
            setErrors(errors);
            return;
        }

        clearAllErrors();
        const params = new URLSearchParams({
            lease_amount: String(parseRawNumber(amountInput.value)),
            lease_period: periodSelect.value,
            down_payments: downSelect.value,
            interest_rate: String(parseRawNumber(rateInput.value)),
        });

        try {
            const response = await fetch(`${form.dataset.resultUrl}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
            });
            const payload = await response.json();
            if (payload.errors && Object.keys(payload.errors).length > 0) {
                setErrors(payload.errors);
            }
            if (payload.html) {
                resultBody.innerHTML = payload.html;
            }
            if (window.innerWidth < 992 && payload.ok) {
                resultWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } catch (err) {
            form.submit();
        }
    });

    resetBtn.addEventListener('click', () => {
        amountInput.value = '';
        periodSelect.value = '60';
        downSelect.value = '0';
        rateInput.value = '';
        clearAllErrors();
        resultBody.innerHTML = defaultEmptyHtml;
        if (window.history && window.history.replaceState) {
            window.history.replaceState({}, '', window.location.pathname);
        }
    });
});
</script>
@endpush
