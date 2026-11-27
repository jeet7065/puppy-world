@extends('layouts.app')

@section('title', "Services — PUPPY'S WORLD | Pet Grooming, Boarding & Food Delivery")
@section('meta_description', "Explore Pet Bathing, Hair Cut & Styling, Blow Dry, Pet Boarding, Pigeon Drop, and Pet Food Home Delivery at PUPPY'S WORLD in Subhash Nagar, Delhi.")

@section('content')
    {{-- SERVICES HERO --}}
    <section class="pw-page-hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow eyebrow-light hero-animate-eyebrow">What We Offer</span>
                    <h1 class="hero-title hero-animate-title">
                        Thoughtful Services for <span class="accent-italic">Happy, Well-Cared-For Pets.</span>
                    </h1>
                    <p class="hero-subtitle hero-animate-sub mb-0">
                        From refreshing baths and stylish trims to pet boarding and doorstep pet food delivery, explore how PUPPY'S WORLD cares for your companion.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SIX SERVICES SHOWCASE --}}
    <section class="section-pad bg-cream">
        <div class="container">
            <div class="d-flex flex-column gap-5">
                @foreach ($business['services'] as $index => $service)
                    @php
                        $isReversed = $index % 2 === 1;
                    @endphp
                    <article id="{{ $service['slug'] }}" class="service-showcase-card p-4 p-lg-5 rounded-4 bg-white border {{ $isReversed ? 'reveal-right' : 'reveal-left' }}" style="border-color: rgba(184, 169, 154, 0.38) !important; box-shadow: var(--shadow-soft);">
                        <div class="row align-items-center g-4 g-lg-5 {{ $isReversed ? 'flex-lg-row-reverse' : '' }}">
                            <div class="col-lg-5">
                                <div class="editorial-image-wrap service-unveil-frame" style="aspect-ratio: 4 / 3;">
                                    <img src="{{ asset($service['image']) }}" alt="{{ $service['alt'] }}" loading="lazy">
                                    <span class="service-card-badge service-icon-{{ $service['icon'] }}" aria-hidden="true">
                                        @switch($service['icon'])
                                            @case('bath')
                                                <svg class="svc-svg svc-bath" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1Z"/><path d="M6 12V6a2 2 0 0 1 2-2h1"/><circle class="bubble b1" cx="11" cy="7.5" r="1.2" fill="currentColor" stroke="none"/><circle class="bubble b2" cx="15" cy="5.5" r="1.4" fill="currentColor" stroke="none"/><circle class="bubble b3" cx="17.5" cy="8.5" r="1" fill="currentColor" stroke="none"/>
                                                </svg>
                                                @break
                                            @case('scissors')
                                                <svg class="svc-svg svc-scissors" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="6" cy="6" r="2.5"/><circle cx="6" cy="18" r="2.5"/><path class="blade-top" d="M8.2 7.8 19 16"/><path class="blade-bottom" d="M8.2 16.2 19 8"/>
                                                </svg>
                                                @break
                                            @case('wind')
                                                <svg class="svc-svg svc-wind" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="wind-line w1" d="M3 8h11a2.5 2.5 0 1 0-2.5-2.5"/><path class="wind-line w2" d="M3 12h15a2.5 2.5 0 1 1-2.5 2.5"/><path class="wind-line w3" d="M3 16h8a2 2 0 1 1-2 2"/>
                                                </svg>
                                                @break
                                            @case('home')
                                                <svg class="svc-svg svc-home" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20h14V9.5"/><path class="heart-pulse" d="M12 16.8s-3-1.9-3-3.9a1.7 1.7 0 0 1 3-1.1 1.7 1.7 0 0 1 3 1.1c0 2-3 3.9-3 3.9Z" fill="currentColor" stroke="none"/>
                                                </svg>
                                                @break
                                            @case('delivery')
                                                <svg class="svc-svg svc-delivery" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7v-6z"/><circle class="wheel" cx="7.5" cy="17.5" r="1.8"/><circle class="wheel" cx="17.5" cy="17.5" r="1.8"/>
                                                </svg>
                                                @break
                                            @default
                                                <svg class="svc-svg svc-paw" width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                                                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                                                </svg>
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <span class="eyebrow">Service 0{{ $index + 1 }}</span>
                                <h2 class="section-title mb-3">{{ $service['title'] }}</h2>
                                <p class="section-lead mb-4">{{ $service['description'] }}</p>

                                <ul class="list-unstyled d-flex flex-wrap gap-2 mb-4">
                                    @foreach ($service['highlights'] as $highlight)
                                        <li class="px-3 py-1 rounded-pill small fw-medium" style="background: var(--cream-soft); color: var(--espresso); border: 1px solid rgba(185, 145, 80, 0.32);">
                                            {{ $highlight }}
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('contact', ['service' => $service['title']]) }}#enquiry-form" class="btn-pw btn-gold btn-magnetic">
                                        <span>Book / Enquire</span>
                                        <span class="btn-arrow">&rarr;</span>
                                    </a>
                                    <a href="{{ $business['phone_href'] }}" class="btn-pw btn-espresso">
                                        <span>Call {{ $business['phone'] }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
