@php
    $rs = fn ($v) => 'Rs. ' . number_format($v, 0);
@endphp

@if(!empty($result))
    @php
        $total = $result['total_tax'];
        $landed = $result['landed'];
        $cifPct = $landed > 0 ? $result['cif_lkr'] / $landed * 100 : 0;
        $capText = $selected->basis === 'kw' ? number_format($capacity) . ' kW' : number_format($capacity) . ' cc';
    @endphp
    <div class="tx-result" data-total="{{ $rs($total) }}">
        <div class="tx-total">
            <div class="tx-total-label">Estimated import tax</div>
            <div class="tx-total-value">{{ $rs($total) }}</div>
            <div class="tx-total-sub">
                {{ $selected->label }} · {{ $capText }}@if($selected->requires_age && $ageBand) · {{ $ageBands[$ageBand] }} old @endif
            </div>
        </div>

        <div class="tx-split">
            <div class="tx-split-bar" role="img" aria-label="CIF {{ round($cifPct) }} percent, taxes {{ 100 - round($cifPct) }} percent of total cost">
                <span class="tx-split-cif" style="width: {{ $cifPct }}%"></span>
                <span class="tx-split-tax" style="width: {{ 100 - $cifPct }}%"></span>
            </div>
            <div class="tx-split-legend">
                <div>
                    <span class="tx-dot cif"></span> Vehicle (CIF)
                    <strong>{{ $rs($result['cif_lkr']) }}</strong>
                    @if($cifInput && $cifInput['currency'] !== 'LKR')
                        <small>{{ $currencies[$cifInput['currency']]['symbol'] }}{{ number_format($cifInput['amount']) }} × {{ rtrim(rtrim(number_format($cifInput['rate'], 4), '0'), '.') }}</small>
                    @endif
                </div>
                <div>
                    <span class="tx-dot tax"></span> Taxes
                    <strong>{{ $rs($total) }}</strong>
                    <small>{{ $result['cif_lkr'] > 0 ? number_format($total / $result['cif_lkr'] * 100) : 0 }}% of the CIF value</small>
                </div>
                <div class="tx-split-total">
                    Total cost
                    <strong>{{ $rs($landed) }}</strong>
                    <small>before clearing charges</small>
                </div>
            </div>
        </div>

        <h3 class="tx-section-title">Where the tax goes</h3>
        <div class="tx-lines">
            @foreach($result['lines'] as $line)
                @php
                    $info = $lineInfo[$line['code']] ?? ['name' => $line['name'], 'hint' => ''];
                    $share = $total > 0 ? $line['amount'] / $total * 100 : 0;
                @endphp
                <details class="tx-line {{ $line['amount'] <= 0 ? 'is-zero' : '' }}">
                    <summary>
                        <span class="tx-line-name">
                            {{ $info['name'] }}
                            <span class="tx-code">{{ $line['code'] }}</span>
                        </span>
                        <span class="tx-line-amount">{{ $line['amount'] > 0 ? $rs($line['amount']) : 'Not applicable' }}</span>
                        <span class="tx-line-bar"><span style="width: {{ $share }}%"></span></span>
                        <i class="bi bi-chevron-down tx-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="tx-line-detail">
                        <p>{{ $info['hint'] }}</p>
                        @if(!empty($line['parts']))
                            @foreach($line['parts'] as $part)
                                <code>{{ $part }}</code>
                            @endforeach
                            <code>Excise Duty = {{ $line['formula'] }} = {{ $rs($line['amount']) }}</code>
                        @else
                            <code>{{ $line['formula'] }}</code>
                        @endif
                        @if($line['code'] === 'VAT' || $line['code'] === 'SSL')
                            <code>VAT base {{ $rs($result['vat_base']) }} = {{ $result['vat_base_formula'] }}</code>
                        @endif
                    </div>
                </details>
            @endforeach
        </div>
        <p class="tx-tip"><i class="bi bi-hand-index-thumb"></i> Tap any line for details, or see the full step-by-step working below.</p>

        @if(!empty($result['steps']))
            @php
                $cifMaths = $cifInput && $cifInput['currency'] !== 'LKR'
                    ? $currencies[$cifInput['currency']]['symbol'] . number_format($cifInput['amount']) . ' × ' . rtrim(rtrim(number_format($cifInput['rate'], 4), '0'), '.') . ' (exchange rate) = ' . $rs($result['cif_lkr'])
                    : $rs($result['cif_lkr']);
            @endphp
            <section class="tx-how" id="how-calculated" aria-labelledby="tx-how-title">
                <div class="tx-how-head">
                    <h3 id="tx-how-title"><i class="bi bi-calculator"></i> How your tax is calculated</h3>
                    <p>Each step shows the formula in words, then the same formula with your numbers.</p>
                </div>
                <ol class="tx-how-steps">
                    <li class="tx-how-step">
                        <span class="tx-how-num">1</span>
                        <div class="tx-how-body">
                            <div class="tx-how-top"><strong>Vehicle value (CIF)</strong><span class="tx-how-amt">{{ $rs($result['cif_lkr']) }}</span></div>
                            <div class="tx-how-words">CIF = vehicle price + insurance + freight to Sri Lanka, in rupees</div>
                            <div class="tx-how-maths">{{ $cifMaths }}</div>
                        </div>
                    </li>
                    @foreach($result['steps'] as $step)
                        <li class="tx-how-step">
                            <span class="tx-how-num">{{ $loop->iteration + 1 }}</span>
                            <div class="tx-how-body">
                                <div class="tx-how-top"><strong>{{ $step['title'] }}</strong><span class="tx-how-amt">{{ $rs($step['amount']) }}</span></div>
                                @foreach($step['rows'] as $row)
                                    @if(!empty($row['highlight']))
                                        <div class="tx-how-short">
                                            <div class="tx-how-words">{{ $row['words'] }}</div>
                                            <div class="tx-how-maths">{{ $row['maths'] }}</div>
                                        </div>
                                    @else
                                        <div class="tx-how-words">{{ $row['words'] }}</div>
                                        <div class="tx-how-maths">{{ $row['maths'] }}</div>
                                    @endif
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ol>
                <div class="tx-how-total">
                    <div>
                        <strong>Total import tax</strong>
                        <span>{{ collect($result['steps'])->pluck('title')->implode(' + ') }}</span>
                    </div>
                    <span class="tx-how-amt">{{ $rs($result['total_tax']) }}</span>
                </div>
            </section>
        @endif

        @foreach($result['warnings'] as $w)
            <div class="tx-alert"><i class="bi bi-exclamation-triangle-fill"></i> {{ $w }}</div>
        @endforeach

        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I used your tax calculator: ' . $selected->label . ', ' . $capText . ', CIF ' . $rs($result['cif_lkr']) . ', estimated tax ' . $rs($total) . '. Can you give me an exact quotation?') }}"
           target="_blank" rel="noopener" class="tx-cta">
            <i class="bi bi-whatsapp"></i> Get an exact quotation on WhatsApp
        </a>
    </div>

@elseif(!empty($missing))
    <div class="tx-empty">
        <div class="tx-empty-icon warn"><i class="bi bi-chat-square-text"></i></div>
        <h3>Let us calculate this one for you</h3>
        <p>We don't have confirmed rates for this vehicle yet, so we won't show a figure we can't stand behind.</p>
        <p class="tx-missing-reason">{{ $missing }}</p>
        <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I need an import tax estimate for a ' . ($selected?->label ?? 'vehicle') . '.') }}"
           target="_blank" rel="noopener" class="tx-cta">
            <i class="bi bi-whatsapp"></i> Ask us on WhatsApp
        </a>
    </div>

@else
    <div class="tx-empty">
        <div class="tx-empty-icon"><i class="bi bi-calculator"></i></div>
        <h3>Your tax estimate appears here</h3>
        <p>Fill in the three steps and the figures update as you type.</p>
        <ol class="tx-empty-steps">
            <li><span>1</span> Choose the vehicle type</li>
            <li><span>2</span> Enter the engine size</li>
            <li><span>3</span> Enter the CIF value</li>
        </ol>
    </div>
@endif
