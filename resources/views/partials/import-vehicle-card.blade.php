{{-- Personal import vehicle card. Expects $iv (App\Models\ImportVehicle). Optional $compact (bool) hides the description + actions. --}}
@php
    $compact = $compact ?? false;
    $detailUrl = route('import-cars.show', $iv->id);
@endphp
<article class="rn-vcard rn-ivcard" data-reveal>
    <div class="rn-vcard__media">
        <img src="{{ $iv->featured_image_url }}" alt="{{ $iv->title }}" loading="lazy" decoding="async">
        <div class="rn-vcard__badges">
            <div>
                <span class="rn-badge rn-badge--red">{{ $iv->year }}</span>
                <span class="rn-badge rn-badge--glass">{{ $iv->condition }}</span>
            </div>
            <span class="rn-badge rn-badge--glass" title="{{ $iv->images->count() }} photos">
                <i class="bi bi-images" aria-hidden="true"></i> {{ $iv->images->count() }}<span class="visually-hidden"> photos</span>
            </span>
        </div>
        <div class="rn-vcard__overlay">
            @if($iv->auction_grade)
                <span class="rn-badge rn-badge--gold"><i class="bi bi-award-fill" aria-hidden="true"></i> Grade {{ $iv->auction_grade }}</span>
            @else
                <span></span>
            @endif
            <span class="rn-badge rn-badge--glass"><i class="bi bi-airplane-engines" aria-hidden="true"></i> {{ $iv->country_source ?? 'Japan' }}</span>
        </div>
    </div>
    <div class="rn-vcard__body">
        <div>
            <span class="rn-vcard__brand">{{ $iv->brand }} · {{ $iv->model }}</span>
            <h3 class="rn-vcard__title" title="{{ $iv->title }}">
                <a href="{{ $detailUrl }}">{{ Str::limit($iv->title, 48) }}</a>
            </h3>
        </div>

        @unless($compact)
            <div class="rn-vcard__specs">
                <span class="rn-chip"><i class="bi bi-speedometer2" aria-hidden="true"></i><span>{{ $iv->formatted_mileage }}</span></span>
                <span class="rn-chip"><i class="bi bi-award" aria-hidden="true"></i><span>Grade {{ $iv->auction_grade ?? 'N/A' }}</span></span>
                <span class="rn-chip"><i class="bi bi-fuel-pump" aria-hidden="true"></i><span>{{ $iv->fuel_type ?? 'Petrol' }}</span></span>
                <span class="rn-chip"><i class="bi bi-globe" aria-hidden="true"></i><span>Direct {{ $iv->country_source ?? 'Japan' }}</span></span>
            </div>

            @if($iv->description)
                <p class="rn-ivcard__desc">{{ Str::limit($iv->description, 85) }}</p>
            @endif
        @endunless

        <div class="rn-vcard__foot">
            <div>
                <span class="rn-vcard__price-label">Estimated import cost</span>
                <span class="rn-vcard__price">{{ $iv->formatted_price }}</span>
            </div>
            @if($compact)
                <span class="rn-vcard__go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
            @endif
        </div>

        @unless($compact)
            <div class="rn-vcard__actions">
                <a href="{{ $detailUrl }}" class="rn-btn rn-btn--ghost rn-btn--sm">
                    <i class="bi bi-file-text" aria-hidden="true"></i> Full details
                </a>
                <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I am interested in Personal Import for: ' . $iv->title . ' (' . $iv->year . ' ' . $iv->condition . ' Grade ' . ($iv->auction_grade ?? 'N/A') . ') estimated at ' . $iv->formatted_price . '. Link: ' . route('import-cars.show', $iv->id)) }}"
                   target="_blank" rel="noopener"
                   class="rn-btn rn-btn--whatsapp rn-btn--sm rn-ivcard__wa"
                   aria-label="Inquire about {{ $iv->title }} on WhatsApp" title="Inquire via WhatsApp">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                </a>
            </div>
        @endunless
    </div>
</article>
