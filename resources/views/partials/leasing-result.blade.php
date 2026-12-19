@php
    $lkr = fn ($v) => 'LKR ' . number_format((float) $v, 2);
@endphp

@if(!empty($result))
    <div class="tx-result-card lc-result-card">
        <div class="lc-highlight-box">
            <span class="lc-highlight-label">Estimated Monthly Rental</span>
            <strong class="lc-highlight-amount">{{ $lkr($result['monthly_rental']) }}</strong>
            <span class="lc-highlight-sub">
                For {{ $result['lease_period'] }} months at {{ number_format($result['annual_interest_rate'], 2) }}% p.a.
                @if($result['down_payments'] > 0)
                    &middot; {{ $result['down_payments'] }} {{ $result['down_payments'] === 1 ? 'month' : 'months' }} advance rental
                @endif
            </span>
        </div>

        <div class="lc-summary-list">
            <div class="lc-summary-row">
                <span>Lease Amount</span>
                <strong>{{ $lkr($result['lease_amount']) }}</strong>
            </div>
            <div class="lc-summary-row">
                <span>Lease Period</span>
                <strong>{{ $result['lease_period'] }} Months</strong>
            </div>
            <div class="lc-summary-row">
                <span>Number of Down Payments</span>
                <strong>
                    {{ $result['down_payments'] }} {{ $result['down_payments'] === 1 ? 'Month' : 'Months' }}
                    @if($result['down_payments'] > 0)
                        <small class="text-muted fw-normal">({{ $lkr($result['upfront_payment']) }} upfront)</small>
                    @endif
                </strong>
            </div>
            <div class="lc-summary-row">
                <span>Annual Interest Rate</span>
                <strong>{{ number_format($result['annual_interest_rate'], 2) }}% p.a.</strong>
            </div>
            <div class="lc-summary-row">
                <span>Total Estimated Interest</span>
                <strong>{{ $lkr($result['total_interest']) }}</strong>
            </div>
            <div class="lc-summary-row lc-summary-row-total">
                <span>Total Estimated Payments</span>
                <strong>{{ $lkr($result['total_payments']) }}</strong>
            </div>
        </div>

        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I used your Leasing Calculator for ' . $lkr($result['lease_amount']) . ' over ' . $result['lease_period'] . ' months at ' . number_format($result['annual_interest_rate'], 2) . '% p.a. (Est. monthly rental: ' . $lkr($result['monthly_rental']) . '). Can you assist me with vehicle leasing options?') }}"
           target="_blank" rel="noopener noreferrer" class="tx-cta">
            <i class="bi bi-whatsapp"></i> Discuss Vehicle Leasing on WhatsApp
        </a>
    </div>
@else
    <div class="tx-empty">
        <div class="tx-empty-icon"><i class="bi bi-bank2"></i></div>
        <h3>Your estimated rental appears here</h3>
        <p>Enter your lease details on the left and click <strong>Calculate</strong> to view your estimated monthly rental.</p>
        <ol class="tx-empty-steps">
            <li><span>1</span> Enter the Lease Amount (LKR)</li>
            <li><span>2</span> Choose Lease Period (12–96 months)</li>
            <li><span>3</span> Select Down Payments &amp; Interest Rate</li>
        </ol>
    </div>
@endif
