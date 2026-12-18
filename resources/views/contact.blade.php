@extends('layout')

@section('title', 'Contact RN Enterprises | Vehicle Showroom in Paraduwa, Akuressa')
@section('meta_description', 'Contact RN Enterprises PVT LTD, Paraduwa, Akuressa, Sri Lanka. Call 0774884304, WhatsApp us, or email for vehicle sales, imports and tax quotations. Open daily 8:30 AM – 6:00 PM.')

@section('content')

{{-- ============ HERO ============ --}}
<section class="rn-page-hero rn-page-hero--center">
    <div class="rn-grid-bg"></div>
    <div class="container">
        <div class="rn-page-hero__inner" data-reveal>
            <ol class="rn-crumbs">
                <li><a href="{{ route('home') }}"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                <li aria-current="page">Contact</li>
            </ol>
            <span class="rn-eyebrow rn-eyebrow--center">Get in touch</span>
            <h1 class="rn-h1">Connect with us. <span class="rn-grad-text">We're here for you.</span></h1>
            <p class="rn-lead mb-0">
                Whether you have questions about purchasing a vehicle, selling your current car or scheduling a
                consultation, our team is ready to help.
            </p>
        </div>
    </div>
</section>

{{-- ============ QUICK CONTACT TILES ============ --}}
<section class="rn-section rn-section--tight">
    <div class="container">
        <div class="row g-3" data-reveal-group>
            <div class="col-xl-3 col-md-6">
                <a href="tel:0774884304" class="rn-card rn-card--pad rn-card--hover rn-contact-tile" data-reveal>
                    <span class="rn-icon"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                    <div>
                        <small>Direct phone line</small>
                        <strong>0774884304</strong>
                        <span>Tap to call our showroom</span>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6">
                <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I would like to inquire about your vehicles.') }}" target="_blank" rel="noopener" class="rn-card rn-card--pad rn-card--hover rn-contact-tile" data-reveal>
                    <span class="rn-icon rn-icon--wa"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                    <div>
                        <small>WhatsApp</small>
                        <strong>077 488 4304</strong>
                        <span>Photos, prices &amp; quick replies</span>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6">
                <a href="mailto:rnenterprisespvtltdofficial@gmail.com" class="rn-card rn-card--pad rn-card--hover rn-contact-tile" data-reveal>
                    <span class="rn-icon"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                    <div>
                        <small>Email support</small>
                        <strong class="rn-contact-tile__email">rnenterprisespvtltdofficial@gmail.com</strong>
                        <span>Quotations &amp; documents</span>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="rn-card rn-card--pad rn-contact-tile" data-reveal>
                    <span class="rn-icon"><i class="bi bi-clock-fill" aria-hidden="true"></i></span>
                    <div>
                        <small>Working hours</small>
                        <strong>Mon – Sun</strong>
                        <span>8:30 AM – 6:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ FORM + VISIT ============ --}}
<section class="rn-section pt-0">
    <div class="container">
        <div class="row g-4 g-xl-5">
            {{-- Visit us --}}
            <div class="col-lg-5" data-reveal="left">
                <span class="rn-eyebrow">Our details</span>
                <h2 class="rn-h2 mt-3 mb-3">Visit or reach out <span class="rn-grad-text">to our showroom</span></h2>
                <p class="rn-lead">
                    Have inquiries regarding vehicle pricing, inspection or finance consultation? Contact us through any
                    of our channels, or drop by the showroom.
                </p>

                <div class="rn-card rn-card--pad rn-contact-tile mb-3">
                    <span class="rn-icon"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span>
                    <div>
                        <small>Showroom address</small>
                        <strong>Paraduwa, Akuressa, Sri Lanka</strong>
                        <span>Southern Province</span>
                    </div>
                </div>

                <div class="rn-map rn-contact-map">
                    <iframe src="https://maps.google.com/maps?q={{ urlencode('Paraduwa, Akuressa, Sri Lanka') }}&z=14&output=embed"
                            title="Map showing Paraduwa, Akuressa, Sri Lanka" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('Paraduwa, Akuressa, Sri Lanka') }}" target="_blank" rel="noopener"
                   class="rn-btn rn-btn--ghost rn-btn--sm mt-3">
                    <i class="bi bi-sign-turn-right" aria-hidden="true"></i> Get directions
                </a>
            </div>

            {{-- Message form --}}
            <div class="col-lg-7" data-reveal="right">
                <div class="rn-card rn-card--pad rn-form-card">
                    <span class="rn-badge rn-badge--soft"><i class="bi bi-chat-dots" aria-hidden="true"></i> Inquiry form</span>
                    <h2 class="rn-h3 mt-3 mb-1">Send us a message</h2>
                    <p class="rn-muted mb-4">Fill in the form below and an RN Enterprises automotive specialist will get back to you shortly.</p>

                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Thank you for reaching out! We will get back to you soon.');">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contact-name" class="form-label">Your name <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="text" id="contact-name" name="name" class="form-control" placeholder="e.g. John Doe" autocomplete="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contact-email" class="form-label">Email address <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="email" id="contact-email" name="email" class="form-control" placeholder="john@example.com" autocomplete="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contact-phone" class="form-label">Phone number <span class="rn-red" aria-hidden="true">*</span></label>
                                <input type="tel" id="contact-phone" name="phone" class="form-control" placeholder="+94 7X XXX XXXX" autocomplete="tel" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contact-subject" class="form-label">Subject / interest</label>
                                <select id="contact-subject" name="subject" class="form-select">
                                    <option selected>Vehicle Purchase Inquiry</option>
                                    <option>Sell My Vehicle</option>
                                    <option>Vehicle Valuation</option>
                                    <option>General Inquiries</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="contact-message" class="form-label">Your message <span class="rn-red" aria-hidden="true">*</span></label>
                                <textarea id="contact-message" name="message" class="form-control" rows="5" placeholder="Write your requirements or questions here..." required></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="rn-btn rn-btn--primary rn-btn--lg rn-btn--block">
                                    <i class="bi bi-send-fill" aria-hidden="true"></i> Send message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
