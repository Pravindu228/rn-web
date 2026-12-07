@extends('layout')

@section('title', 'Contact RN Enterprises | Vehicle Showroom in Paraduwa, Akuressa')
@section('meta_description', 'Contact RN Enterprises PVT LTD, Paraduwa, Akuressa, Sri Lanka. Call +94 77 488 4304 or +94 77 254 5144, WhatsApp us, or email for vehicle sales, imports and tax quotations. Open daily 8:30 AM – 6:00 PM.')

@section('content')

<!-- =========================================
     CONTACT HERO
========================================= -->
<section class="about-hero contact-hero">
    <div class="container">
        <div class="about-hero-content">
            <span class="about-label">GET IN TOUCH</span>
            <h1>
                Connect With Us.<br>
                <span>We're Here For You.</span>
            </h1>
            <p>
                Whether you have questions about purchasing a vehicle, selling your current car, or scheduling a consultation, our dedicated team is ready to assist you.
            </p>
        </div>
    </div>
</section>

<!-- =========================================
     CONTACT DETAILS & INQUIRY FORM
========================================= -->
<section class="contact-section">
    <div class="container">
        <div class="row g-5">
            <!-- Left: Contact Information Cards -->
            <div class="col-lg-5">
                <span class="section-label">OUR DETAILS</span>
                <h2 class="about-heading mb-4">
                    Visit Or Reach Out
                    <span>To Our Showroom</span>
                </h2>
                <p class="about-text mb-4">
                    Have inquiries regarding vehicle pricing, inspection, or finance consultation? Contact us through any of our channels below.
                </p>

                <div class="contact-cards-wrapper">
                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-geo-alt-fill">📍</i>
                        </div>
                        <div>
                            <h4>Showroom Address</h4>
                            <p>PARADUWA,AKURESSA,SRI LANKA</p>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-telephone-fill">📞</i>
                        </div>
                        <div>
                            <h4>Direct Phone Line</h4>
                            <p>+94 77 488 4304 <br>
                                 +94 77 254 5144</p>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-envelope-fill">✉️</i>
                        </div>
                        <div>
                            <h4>Email Support</h4>
                            <p>rnenterprisespvtltdofficial@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-clock-fill">🕒</i>
                        </div>
                        <div>
                            <h4>Working Hours</h4>
                            <p>Mon - sun: 8:30 AM - 6:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form-card">
                    <h3 class="form-title">Send Us A Message</h3>
                    <p class="form-subtitle">Fill in the form below and an RN Enterprises automotive specialist will get back to you shortly.</p>

                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Thank you for reaching out! We will get back to you soon.');">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Your Name *</label>
                                <input type="text" class="form-control custom-input" placeholder="e.g. John Doe" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Email Address *</label>
                                <input type="email" class="form-control custom-input" placeholder="john@example.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Phone Number *</label>
                                <input type="tel" class="form-control custom-input" placeholder="+94 7X XXX XXXX" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-dark fw-semibold">Subject / Interest</label>
                                <select class="form-select custom-input">
                                    <option selected>Vehicle Purchase Inquiry</option>
                                    <option>Sell My Vehicle</option>
                                    <option>Vehicle Valuation</option>
                                    <option>General Inquiries</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-dark fw-semibold">Your Message *</label>
                                <textarea class="form-control custom-input" rows="5" placeholder="Write your requirements or questions here..." required></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="contact-submit-btn">
                                    Send Message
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
