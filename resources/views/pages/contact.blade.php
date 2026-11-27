@extends('layouts.app')

@section('title', "Contact Us — PUPPY'S WORLD | Subhash Nagar, Delhi")
@section('meta_description', "Contact PUPPY'S WORLD in Subhash Nagar, Delhi on +91 9711441767 or send an enquiry for pet grooming, pet boarding, and pet food home delivery.")

@section('content')
    {{-- 1. CONTACT HERO --}}
    <section class="pw-page-hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow eyebrow-light hero-animate-eyebrow">Get In Touch</span>
                    <h1 class="hero-title hero-animate-title">
                        We Would Love to Welcome <span class="accent-italic">You &amp; Your Pet.</span>
                    </h1>
                    <p class="hero-subtitle hero-animate-sub mb-0">
                        Book an appointment, ask about our services, or order pet food for home delivery — call us, message on WhatsApp, or send an enquiry below.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CONTACT DETAILS + ENQUIRY FORM --}}
    <section class="section-pad bg-cream" id="enquiry-form">
        <div class="container">
            <div class="row g-5">
                {{-- Left Column: Business Details & Map --}}
                <div class="col-lg-5 reveal-left">
                    <div class="p-4 p-lg-5 rounded-4 bg-espresso text-white h-100 d-flex flex-column justify-content-between" style="border: 1px solid rgba(220, 197, 155, 0.28); box-shadow: var(--shadow-elevated);">
                        <div>
                            <span class="eyebrow eyebrow-light">PUPPY'S WORLD</span>
                            <h2 class="section-title text-white mb-4">Visit Our Studio</h2>

                            <div class="mb-4 pb-3 border-bottom" style="border-color: rgba(220, 197, 155, 0.16) !important;">
                                <div class="small text-champagne text-uppercase fw-semibold mb-1" style="letter-spacing: 0.14em;">Phone</div>
                                <a href="{{ $business['phone_href'] }}" class="fs-4 font-display text-white d-inline-block">
                                    {{ $business['phone'] }}
                                </a>
                            </div>

                            <div class="mb-4 pb-3 border-bottom" style="border-color: rgba(220, 197, 155, 0.16) !important;">
                                <div class="small text-champagne text-uppercase fw-semibold mb-1" style="letter-spacing: 0.14em;">Address</div>
                                <p class="mb-0" style="color: rgba(249, 245, 237, 0.88);">
                                    {{ $business['address'] }}
                                </p>
                            </div>

                            <div class="d-grid gap-3 mb-4">
                                <a href="{{ $business['phone_href'] }}" class="btn-pw btn-gold w-100">
                                    <span>Call {{ $business['phone'] }}</span>
                                    <span class="btn-arrow">&rarr;</span>
                                </a>
                                <a href="{{ $business['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="btn-pw btn-outline-champagne w-100">
                                    <span>Chat on WhatsApp</span>
                                    <span class="btn-arrow">&rarr;</span>
                                </a>
                                <a href="{{ $business['maps_href'] }}" target="_blank" rel="noopener noreferrer" class="btn-pw btn-outline-champagne w-100">
                                    <span>Google Maps Directions</span>
                                    <span class="btn-arrow">&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <div class="rounded-3 overflow-hidden border" style="border-color: rgba(220, 197, 155, 0.25) !important;">
                            <iframe
                                title="PUPPY'S WORLD Location Map"
                                src="https://maps.google.com/maps?q={{ rawurlencode("6/12 Subhash Nagar, Near Cambridge Foundation School, Delhi 110027") }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                width="100%"
                                height="220"
                                style="border:0; display:block;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Laravel Contact Form --}}
                <div class="col-lg-7 reveal-right">
                    <div class="contact-card">
                        <span class="eyebrow">Send an Enquiry</span>
                        <h2 class="section-title mb-2">Book an Appointment</h2>
                        <p class="mb-4" style="color: rgba(48, 41, 35, 0.78);">
                            Fill in your details below and our team will get back to you promptly.
                        </p>

                        @if (session('success'))
                            <div class="alert alert-success rounded-3 border-0 shadow-sm mb-4" role="alert" style="background: rgba(185, 145, 80, 0.16); color: var(--espresso); border-left: 4px solid var(--gold) !important;">
                                <strong>Thank you!</strong> {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 mb-4" role="alert">
                                <strong>Please check the form:</strong>
                                <ul class="mb-0 mt-2 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" novalidate>
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="customer_name" class="pw-label">Customer Name <span class="text-gold">*</span></label>
                                    <input type="text"
                                           id="customer_name"
                                           name="customer_name"
                                           class="pw-input @error('customer_name') is-invalid @enderror"
                                           value="{{ old('customer_name') }}"
                                           placeholder="Your full name"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone_number" class="pw-label">Phone Number <span class="text-gold">*</span></label>
                                    <input type="tel"
                                           id="phone_number"
                                           name="phone_number"
                                           class="pw-input @error('phone_number') is-invalid @enderror"
                                           value="{{ old('phone_number') }}"
                                           placeholder="+91 98XXXXXXXX"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="pw-label">Email Address <span class="text-muted fw-normal">(optional)</span></label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           class="pw-input @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}"
                                           placeholder="you@example.com">
                                </div>

                                <div class="col-md-6">
                                    <label for="pet_name" class="pw-label">Pet Name <span class="text-muted fw-normal">(optional)</span></label>
                                    <input type="text"
                                           id="pet_name"
                                           name="pet_name"
                                           class="pw-input @error('pet_name') is-invalid @enderror"
                                           value="{{ old('pet_name') }}"
                                           placeholder="e.g. Coco, Bruno">
                                </div>

                                <div class="col-12">
                                    <label for="service_interested_in" class="pw-label">Service Interested In <span class="text-gold">*</span></label>
                                    @php
                                        $selectedService = old('service_interested_in', request('service'));
                                    @endphp
                                    <select id="service_interested_in"
                                            name="service_interested_in"
                                            class="pw-select @error('service_interested_in') is-invalid @enderror"
                                            required>
                                        <option value="" disabled {{ $selectedService ? '' : 'selected' }}>Select a service...</option>
                                        @foreach ($business['services'] as $service)
                                            <option value="{{ $service['title'] }}" {{ $selectedService === $service['title'] ? 'selected' : '' }}>
                                                {{ $service['title'] }}
                                            </option>
                                        @endforeach
                                        <option value="General Enquiry" {{ $selectedService === 'General Enquiry' ? 'selected' : '' }}>
                                            General Enquiry
                                        </option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="message" class="pw-label">Message <span class="text-gold">*</span></label>
                                    <textarea id="message"
                                              name="message"
                                              rows="4"
                                              class="pw-textarea @error('message') is-invalid @enderror"
                                              placeholder="Tell us about your pet's breed, coat, or preferred day..."
                                              required>{{ old('message') }}</textarea>
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn-pw btn-gold w-100">
                                        <svg class="btn-paw" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                        </svg>
                                        <span>Submit Enquiry</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. BUSINESS CTA --}}
    <section class="section-pad-sm bg-cream-soft">
        <div class="container">
            <div class="pw-cta-box reveal-scale">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="eyebrow eyebrow-light">Prefer to Talk Directly?</span>
                        <h2 class="section-title mb-2">Speak With Our Team Today</h2>
                        <p class="section-lead mb-0">
                            Call {{ $business['phone'] }} or visit us at {{ $business['address'] }}.
                        </p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-3">
                        <a href="{{ $business['phone_href'] }}" class="btn-pw btn-gold">Call Now</a>
                        <a href="{{ $business['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="btn-pw btn-outline-champagne">WhatsApp Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
