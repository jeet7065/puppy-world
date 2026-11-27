@extends('layouts.app')

@section('title', "PUPPY'S WORLD — Premium Pet Grooming & Pet Care in Subhash Nagar, Delhi")

@section('content')
    {{-- B. HERO SECTION --}}
    <section class="pw-hero paw-cursor-zone">
        {{-- Decorative Floating Paws --}}
        <svg class="paw-float" style="top: 14%; left: 6%; width: 54px;" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
        </svg>
        <svg class="paw-float delay-1" style="bottom: 12%; left: 42%; width: 42px;" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
        </svg>
        <svg class="paw-float delay-2" style="top: 20%; right: 4%; width: 64px;" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
        </svg>

        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="eyebrow eyebrow-light hero-animate-eyebrow">
                        <span class="dog-ear-wiggle" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M5 10c-1.5-2.5-1-6 1.5-7 1.8-.7 3.2 1 4 3h3c.8-2 2.2-3.7 4-3 2.5 1 3 4.5 1.5 7 .6 1.3 1 2.8 1 4.5 0 4.2-3.6 7.5-8 7.5s-8-3.3-8-7.5c0-1.7.4-3.2 1-4.5z"/>
                            </svg>
                        </span>
                        <span>Subhash Nagar, Delhi &bull; {{ $business['category'] }}</span>
                    </span>

                    <h1 class="hero-title hero-animate-title">
                        <span class="hero-line-mask"><span class="hero-line">Where Every Paw</span></span>
                        <span class="hero-line-mask"><span class="hero-line">Deserves a <span class="accent-italic">Little Luxury.</span></span></span>
                    </h1>

                    <p class="hero-subtitle hero-animate-sub">
                        From refreshing baths to stylish makeovers, we make every grooming experience special for your furry family members.
                    </p>

                    <div class="d-flex flex-wrap gap-3 hero-animate-actions">
                        <a href="{{ route('contact') }}#enquiry-form" class="btn-pw btn-gold btn-magnetic">
                            <svg class="btn-paw" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                            </svg>
                            <span>Book an Appointment</span>
                        </a>
                        <a href="{{ route('services') }}" class="btn-pw btn-outline-champagne">
                            <span>Explore Our Services</span>
                            <span class="btn-arrow">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual-stage">
                        <div class="hero-arch-frame hero-animate-visual">
                            <img src="{{ asset('assets/images/services/hair-cut-styling.jpg') }}" alt="Gentle hair cut and coat styling at PUPPY'S WORLD">
                        </div>

                        <div class="hero-floating-card hero-animate-float" data-depth="18">
                            <img src="{{ asset('assets/images/services/pet-bathing.jpg') }}" alt="Warm, soothing pet bath at PUPPY'S WORLD">
                            <div class="small fw-semibold text-espresso">Gentle &amp; Loving Care</div>
                            <div class="small text-muted" style="font-size: 0.76rem;">Calm, attentive sessions</div>
                        </div>

                        <div class="hero-floating-badge hero-animate-float" data-depth="-14">
                            <div class="dog-ear-wiggle text-champagne" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size: 0.86rem; color: var(--champagne);">PUPPY'S WORLD</div>
                                <div style="font-size: 0.76rem; color: rgba(249,245,237,0.8);">Delhi &bull; {{ $business['phone'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- C. BRAND INTRODUCTION --}}
    <section class="section-pad bg-cream paw-cursor-zone">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal-left">
                    <div class="editorial-image-wrap" style="aspect-ratio: 4 / 3;">
                        <img src="{{ asset('assets/images/shop.jpeg') }}" alt="PUPPY'S WORLD Grooming Salon storefront in Subhash Nagar, Delhi" class="parallax-img" style="object-position: center center;" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 reveal-right">
                    <span class="eyebrow">Welcome to PUPPY'S WORLD</span>
                    <h2 class="section-title">More Than Grooming. It's Love, Care &amp; Happiness.</h2>
                    <p class="section-lead mb-3">
                        At PUPPY'S WORLD in Subhash Nagar, Delhi, we believe grooming should never feel rushed or stressful. Every puppy, dog, and companion who walks through our doors is greeted with patience, warmth, and gentle hands.
                    </p>
                    <p class="mb-4" style="color: rgba(48, 41, 35, 0.82);">
                        Whether your furry friend is visiting for a refreshing bath, a tidy coat trim, a fluffy blow dry, pet boarding, or you need pet food delivered home, our team is dedicated to making every experience comfortable and trustworthy.
                    </p>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                        <a href="{{ route('about') }}" class="btn-pw btn-espresso">
                            <span>Our Story &amp; Philosophy</span>
                            <span class="btn-arrow">&rarr;</span>
                        </a>
                        <div class="paw-trail walking-paw-trail" aria-hidden="true">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="walking-paw" width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- D. SERVICES PREVIEW --}}
    <section class="section-pad bg-cream-soft paw-cursor-zone">
        <div class="container">
            <div class="row align-items-end mb-5 reveal-up">
                <div class="col-lg-7">
                    <span class="eyebrow">Tailored Care</span>
                    <h2 class="section-title mb-0">Our Grooming &amp; Pet Care Services</h2>
                </div>
                <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('services') }}" class="btn-pw btn-outline-espresso">
                        <span>View All Services</span>
                        <span class="btn-arrow">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="row g-4 stagger-grid">
                @foreach ($business['services'] as $service)
                    <div class="col-md-6 col-lg-4">
                        <x-service-card :service="$service" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- E. WHY CHOOSE US --}}
    <section class="section-pad trust-video-section paw-cursor-zone">
        <video class="trust-bg-video" loop playsinline preload="metadata" data-scroll-video aria-hidden="true">
            <source src="{{ asset('assets/videos/bg-video.mp4') }}" type="video/mp4">
        </video>
        <div class="container position-relative" style="z-index: 2;">
            <div class="text-center max-w-2xl mx-auto mb-5 reveal-up trust-header-pill">
                <span class="eyebrow">The PUPPY'S WORLD Promise</span>
                <h2 class="section-title">Why Pet Parents Trust Us</h2>
                <p class="section-lead mx-auto">
                    Thoughtful care built around your pet's comfort, mood, and individual needs.
                </p>
            </div>

            @php
                $reasons = [
                    ['title' => 'Gentle Pet Care', 'desc' => 'Calm, patient handling that helps nervous puppies and adult pets feel safe and relaxed.'],
                    ['title' => 'Professional Grooming', 'desc' => 'Careful bathing, coat trimming, and blow drying tailored to keep your pet neat and comfortable.'],
                    ['title' => 'Comfortable Experience', 'desc' => 'A welcoming, clean studio environment designed to make every visit pleasant for your pet.'],
                    ['title' => 'Personal Attention', 'desc' => 'Dedicated one-on-one focus so every companion receives unhurried, affectionate care.'],
                    ['title' => 'Quality Pet Products', 'desc' => 'Carefully selected grooming essentials and trusted pet food brands available in our studio.'],
                ];
            @endphp

            <div class="row g-4 justify-content-center stagger-grid">
                @foreach ($reasons as $reason)
                    <div class="col-md-6 col-lg-4 stagger-item">
                        <div class="feature-tile">
                            <div class="feature-icon-box" aria-hidden="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                </svg>
                            </div>
                            <h3 class="h4 text-espresso mb-2">{{ $reason['title'] }}</h3>
                            <p class="mb-0" style="color: rgba(48, 41, 35, 0.8); font-size: 0.95rem;">{{ $reason['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- F. GALLERY PREVIEW --}}
    <section class="section-pad bg-cream-soft paw-cursor-zone">
        <div class="container">
            <div class="row align-items-end mb-5 reveal-up">
                <div class="col-lg-8">
                    <span class="eyebrow">Happy Moments</span>
                    <h2 class="section-title mb-0">Inside Our Studio</h2>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="{{ route('gallery') }}" class="btn-pw btn-gold">
                        <span>View Full Gallery</span>
                        <span class="btn-arrow">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="gallery-masonry stagger-grid">
                @foreach (array_slice($business['gallery'], 0, 4) as $item)
                    <div class="gallery-item stagger-item {{ $item['span'] === 'tall' ? 'is-tall' : '' }}">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" loading="lazy">
                        <div class="gallery-overlay">
                            <span class="gallery-overlay-cat">{{ $item['category'] }}</span>
                            <h3 class="gallery-overlay-title">{{ $item['title'] }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- G. CALL TO ACTION --}}
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="pw-cta-box paw-cursor-zone reveal-scale">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="eyebrow eyebrow-light">Visit Us in Subhash Nagar, Delhi</span>
                        <h2 class="section-title mb-3">Ready to Give Your Furry Friend Some Extra Love?</h2>
                        <p class="section-lead mb-0">
                            Reach out to book a grooming session, enquire about pet boarding, or arrange pet food home delivery.
                        </p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-3 position-relative">
                        <div class="companion-cta-wrap">
                            <svg class="companion-peek" width="64" height="38" viewBox="0 0 80 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path class="companion-ear-l" d="M26 24c-4-7-10-8-12-2-1 4 2 9 6 10"/>
                                <path class="companion-ear-r" d="M52 24c4-7 10-8 12-2 1 4-2 9-6 10"/>
                                <path d="M22 36c0-10 7-17 17-17s17 7 17 17"/>
                                <circle cx="33" cy="29" r="1.6" fill="currentColor" stroke="none"/>
                                <circle cx="45" cy="29" r="1.6" fill="currentColor" stroke="none"/>
                                <ellipse cx="39" cy="34" rx="2.6" ry="1.8" fill="currentColor" stroke="none"/>
                                <path class="companion-tail" d="M58 36c6-2 11-8 10-14"/>
                            </svg>
                            <a href="{{ route('contact') }}#enquiry-form" class="btn-pw btn-gold btn-magnetic">
                                <svg class="btn-paw" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                </svg>
                                <span>Book an Appointment</span>
                            </a>
                        </div>
                        <a href="{{ $business['phone_href'] }}" class="btn-pw btn-outline-champagne">
                            <span>Call Us</span>
                            <span class="btn-arrow">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
