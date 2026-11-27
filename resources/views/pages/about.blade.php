@extends('layouts.app')

@section('title', "About Us — PUPPY'S WORLD | Pet Grooming & Pet Care in Delhi")
@section('meta_description', "Discover the story, love for pets, and gentle grooming philosophy behind PUPPY'S WORLD in Subhash Nagar, Delhi.")

@section('content')
    {{-- 1. PREMIUM ABOUT HERO --}}
    <section class="pw-page-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="eyebrow eyebrow-light hero-animate-eyebrow">About PUPPY'S WORLD</span>
                    <h1 class="hero-title hero-animate-title">
                        Built on Patience, Affection &amp; <span class="accent-italic">Happy Tails.</span>
                    </h1>
                    <p class="hero-subtitle hero-animate-sub mb-0">
                        Located in Subhash Nagar, Delhi, PUPPY'S WORLD is a neighbourhood pet grooming and care studio where every companion is treated like a cherished member of the family.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="editorial-image-wrap hero-animate-visual" style="aspect-ratio: 4 / 3;">
                        <img src="{{ asset('assets/images/shop.jpeg') }}" alt="PUPPY'S WORLD Grooming Salon in Subhash Nagar, Delhi" style="object-position: center center;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. OUR STORY --}}
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal-left">
                    <div class="editorial-image-wrap" style="aspect-ratio: 4 / 5;">
                        <img src="{{ asset('assets/images/1.jpeg') }}" alt="Team members gently holding a Golden Retriever puppy at PUPPY'S WORLD" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 reveal-right">
                    <span class="eyebrow">Our Story</span>
                    <h2 class="section-title">A Studio Created for Pet Parents Who Want Better Care.</h2>
                    <p class="section-lead mb-3">
                        PUPPY'S WORLD began with a simple belief: pets deserve a calm, welcoming space where grooming feels like gentle pampering rather than a chore.
                    </p>
                    <p class="mb-4" style="color: rgba(48, 41, 35, 0.82);">
                        From our studio near Cambridge Foundation School in Subhash Nagar, we welcome dogs and pets of all personalities — from playful puppies experiencing their very first bath to regular companions who know our team by voice and touch.
                    </p>
                    <div class="p-4 rounded-4" style="background: var(--cream-soft); border-left: 3px solid var(--gold);">
                        <p class="mb-0 fst-italic text-espresso">
                            "Every gentle brush stroke, warm bath, and comforting word matters when a pet places their trust in us."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. OUR LOVE FOR PETS --}}
    <section class="section-pad bg-cream-soft">
        <div class="container">
            <div class="row align-items-center g-5 flex-lg-row-reverse">
                <div class="col-lg-6 reveal-right">
                    <div class="editorial-image-wrap" style="aspect-ratio: 4 / 5;">
                        <img src="{{ asset('assets/images/2.jpeg') }}" alt="Pet parents with a poodle puppy and Persian kitten at PUPPY'S WORLD" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 reveal-left">
                    <span class="eyebrow">Our Love for Pets</span>
                    <h2 class="section-title">Warmth First, Always.</h2>
                    <p class="section-lead mb-3">
                        Animals sense energy immediately. That is why we take time to greet every pet gently, let them settle in, and work at a pace that respects their comfort.
                    </p>
                    <p class="mb-4" style="color: rgba(48, 41, 35, 0.82);">
                        Whether it is a tiny Shih Tzu, a spirited German Shepherd puppy, a curly poodle, or a curious kitten visiting with their family, our studio is filled with genuine affection and attentive care.
                    </p>
                    <a href="{{ route('gallery') }}" class="btn-pw btn-espresso">
                        <span>See Our Happy Companions</span>
                        <span class="btn-arrow">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. OUR GROOMING PHILOSOPHY & 5. WHY PET PARENTS CHOOSE US --}}
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="text-center max-w-2xl mx-auto mb-5 reveal-up">
                <span class="eyebrow">Our Grooming Philosophy</span>
                <h2 class="section-title">How We Care for Your Companion</h2>
                <p class="section-lead mx-auto">
                    Cleanliness, comfort, and personal attention guide everything we do.
                </p>
            </div>

            @php
                $pillars = [
                    ['title' => 'Comfort-First Pace', 'desc' => 'We never rush a grooming session. Taking breaks and offering reassurance helps pets stay calm and happy.'],
                    ['title' => 'Thoughtful Coat Care', 'desc' => 'From refreshing baths to gentle blow drying and neat styling, every step is focused on keeping your pet comfortable.'],
                    ['title' => 'Honest Communication', 'desc' => 'We listen closely to pet parents about their companion’s habits, sensitivities, and styling preferences.'],
                    ['title' => 'Trusted Everyday Support', 'desc' => 'Beyond grooming, we support families with pet boarding and convenient pet food home delivery.'],
                ];
            @endphp

            <div class="row g-4 stagger-grid">
                @foreach ($pillars as $pillar)
                    <div class="col-md-6 col-lg-3 stagger-item">
                        <div class="feature-tile">
                            <div class="feature-icon-box" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                </svg>
                            </div>
                            <h3 class="h4 text-espresso mb-2">{{ $pillar['title'] }}</h3>
                            <p class="mb-0" style="color: rgba(48, 41, 35, 0.8); font-size: 0.94rem;">{{ $pillar['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. CTA --}}
    <section class="section-pad-sm bg-cream-soft">
        <div class="container">
            <div class="pw-cta-box reveal-scale">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="eyebrow eyebrow-light">Meet Our Team</span>
                        <h2 class="section-title mb-2">Come Say Hello at Our Subhash Nagar Studio</h2>
                        <p class="section-lead mb-0">{{ $business['address'] }}</p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-3">
                        <a href="{{ route('contact') }}#enquiry-form" class="btn-pw btn-gold">Book an Appointment</a>
                        <a href="{{ $business['phone_href'] }}" class="btn-pw btn-outline-champagne">{{ $business['phone'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
