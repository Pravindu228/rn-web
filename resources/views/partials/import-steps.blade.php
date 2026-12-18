{{-- The four-step personal import process (used on import listing + detail pages). Optional $headingTag (default h3). --}}
@php $tag = $headingTag ?? 'h3'; @endphp
<div class="rn-steps" data-reveal-group>
    <div class="rn-step" data-reveal>
        <{{ $tag }}>Permit &amp; budget consultation</{{ $tag }}>
        <p>We calculate estimated total import costs including CIF, duties, taxes and port handling.</p>
    </div>
    <div class="rn-step" data-reveal>
        <{{ $tag }}>Live auction bidding &amp; inspection</{{ $tag }}>
        <p>Direct access to USS, CAA and TAA auctions with verified condition and genuine odometer reports.</p>
    </div>
    <div class="rn-step" data-reveal>
        <{{ $tag }}>LC opening &amp; freight shipping</{{ $tag }}>
        <p>We assist with banking documentation and track the vessel voyage directly to Colombo / Hambantota.</p>
    </div>
    <div class="rn-step" data-reveal>
        <{{ $tag }}>Customs clearance &amp; doorstep delivery</{{ $tag }}>
        <p>Hassle-free customs clearance, registration assistance, full detailing and doorstep handover.</p>
    </div>
</div>
