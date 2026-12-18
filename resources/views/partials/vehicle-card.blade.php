{{-- Showroom vehicle card. Expects $car (App\Models\Vehicle). --}}
<article class="rn-vcard" data-reveal>
    <div class="rn-vcard__media">
        <img src="{{ $car->featured_image_url }}" alt="{{ $car->title }}" loading="lazy" decoding="async">
        <div class="rn-vcard__badges">
            <div>
                <span class="rn-badge rn-badge--red">{{ $car->condition }}</span>
                @if($car->status && $car->status !== 'Active')
                    <span class="rn-badge rn-badge--warning">{{ $car->status }}</span>
                @endif
            </div>
            <span class="rn-badge rn-badge--glass">{{ $car->year }}</span>
        </div>
    </div>
    <div class="rn-vcard__body">
        <div>
            <span class="rn-vcard__brand">{{ $car->brand }} · {{ $car->model }}</span>
            <h3 class="rn-vcard__title" title="{{ $car->title }}">
                <a href="{{ route('cars.show', $car->id) }}">{{ Str::limit($car->title, 48) }}</a>
            </h3>
        </div>
        <div class="rn-vcard__specs">
            <span class="rn-chip"><i class="bi bi-speedometer2"></i><span>{{ $car->formatted_mileage }}</span></span>
            <span class="rn-chip"><i class="bi bi-fuel-pump"></i><span>{{ $car->fuel_type }}</span></span>
            <span class="rn-chip"><i class="bi bi-gear-wide-connected"></i><span>{{ $car->transmission }}</span></span>
            <span class="rn-chip"><i class="bi bi-geo-alt"></i><span>{{ $car->location }}</span></span>
        </div>
        <div class="rn-vcard__foot">
            <div>
                <span class="rn-vcard__price-label">Price</span>
                <span class="rn-vcard__price">{{ $car->formatted_price }}</span>
            </div>
            <span class="rn-vcard__go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
        </div>
    </div>
</article>
