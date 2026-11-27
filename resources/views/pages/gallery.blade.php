@extends('layouts.app')

@section('title', "Gallery — PUPPY'S WORLD | Pet Grooming & Studio Moments")
@section('meta_description', "Browse real photographs of happy pets, grooming sessions, and our Subhash Nagar, Delhi studio at PUPPY'S WORLD.")

@section('content')
    {{-- GALLERY HERO --}}
    <section class="pw-page-hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow eyebrow-light hero-animate-eyebrow">Studio Gallery</span>
                    <h1 class="hero-title hero-animate-title">
                        Real Companions, <span class="accent-italic">Real Smiles.</span>
                    </h1>
                    <p class="hero-subtitle hero-animate-sub mb-0">
                        A glimpse inside PUPPY'S WORLD in Subhash Nagar, Delhi — featuring the puppies, pets, and pet parents who brighten our studio every day.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- FILTER & MASONRY GALLERY --}}
    <section class="section-pad bg-cream">
        <div class="container">
            @php
                $categories = collect($business['gallery'])->pluck('category')->unique()->values()->prepend('All');
            @endphp

            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 reveal-up" role="group" aria-label="Filter gallery by category">
                @foreach ($categories as $idx => $cat)
                    <button type="button"
                            class="gallery-filter-btn {{ $idx === 0 ? 'is-active' : '' }}"
                            data-filter="{{ $cat }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <div class="gallery-masonry stagger-grid">
                @foreach ($business['gallery'] as $item)
                    @php
                        $spanClass = match ($item['span']) {
                            'tall' => 'is-tall',
                            'wide' => 'is-wide',
                            default => '',
                        };
                    @endphp
                    <div class="gallery-item stagger-item {{ $spanClass }}"
                         role="button"
                         tabindex="0"
                         aria-label="Open {{ $item['title'] }} in lightbox"
                         data-category="{{ $item['category'] }}"
                         data-src="{{ asset($item['image']) }}"
                         data-alt="{{ $item['alt'] }}"
                         data-title="{{ $item['title'] }}">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" loading="lazy">
                        <div class="gallery-overlay">
                            <span class="gallery-overlay-cat">{{ $item['category'] }}</span>
                            <h2 class="gallery-overlay-title">{{ $item['title'] }}</h2>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- LIGHTBOX MODAL --}}
    <div class="pw-lightbox" id="pwLightbox" role="dialog" aria-modal="true" aria-label="Image Lightbox">
        <button type="button" class="pw-lightbox-btn pw-lightbox-close" id="pwLightboxClose" aria-label="Close lightbox">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        </button>

        <button type="button" class="pw-lightbox-btn pw-lightbox-prev" id="pwLightboxPrev" aria-label="Previous image">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>

        <div class="pw-lightbox-dialog">
            <img src="" alt="" class="pw-lightbox-img" id="pwLightboxImg">
            <div class="pw-lightbox-caption">
                <span class="text-champagne small text-uppercase fw-semibold" style="letter-spacing: 0.16em;" id="pwLightboxCat"></span>
                <h3 class="h4 text-white mt-1 mb-0" id="pwLightboxTitle"></h3>
            </div>
        </div>

        <button type="button" class="pw-lightbox-btn pw-lightbox-next" id="pwLightboxNext" aria-label="Next image">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6"/>
            </svg>
        </button>
    </div>

    {{-- GALLERY CTA --}}
    <section class="section-pad-sm bg-cream-soft">
        <div class="container">
            <div class="pw-cta-box reveal-scale">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="eyebrow eyebrow-light">Book a Session</span>
                        <h2 class="section-title mb-2">Want to Treat Your Pet to a Grooming Day?</h2>
                        <p class="section-lead mb-0">Reach out to our team in Subhash Nagar, Delhi to schedule your visit.</p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-3">
                        <a href="{{ route('contact') }}#enquiry-form" class="btn-pw btn-gold">Book an Appointment</a>
                        <a href="{{ $business['phone_href'] }}" class="btn-pw btn-outline-champagne">Call Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
