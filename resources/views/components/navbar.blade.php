@props(['business'])

<header class="pw-navbar" id="pwNavbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="pw-brand" aria-label="PUPPY'S WORLD Home">
            <img src="{{ asset('assets/images/logo.png') }}" alt="PUPPY'S WORLD Logo" class="pw-brand-logo">
            <span class="pw-brand-text">
                <span class="pw-brand-name">PUPPY'S WORLD</span>
                <span class="pw-brand-sub">Pet Grooming &amp; Care</span>
            </span>
        </a>

        <nav aria-label="Primary Navigation">
            <ul class="pw-nav-links">
                <li>
                    <a href="{{ route('home') }}" class="pw-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                </li>
                <li>
                    <a href="{{ route('about') }}" class="pw-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">About Us</a>
                </li>
                <li>
                    <a href="{{ route('services') }}" class="pw-nav-link {{ request()->routeIs('services') ? 'is-active' : '' }}">Services</a>
                </li>
                <li>
                    <a href="{{ route('gallery') }}" class="pw-nav-link {{ request()->routeIs('gallery') ? 'is-active' : '' }}">Gallery</a>
                </li>
                <li>
                    <a href="{{ route('contact') }}" class="pw-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact Us</a>
                </li>
            </ul>
        </nav>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('contact') }}#enquiry-form" class="btn-pw btn-gold pw-nav-cta">
                <svg class="btn-paw" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                </svg>
                <span>Book Appointment</span>
            </a>

            <button class="pw-hamburger" id="pwHamburger" type="button" aria-label="Toggle Menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<div class="pw-mobile-drawer" id="pwMobileDrawer" aria-label="Mobile Navigation">
    <div class="container">
        <a href="{{ route('home') }}" class="mobile-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
            <span>Home</span><span>&rarr;</span>
        </a>
        <a href="{{ route('about') }}" class="mobile-link {{ request()->routeIs('about') ? 'is-active' : '' }}">
            <span>About Us</span><span>&rarr;</span>
        </a>
        <a href="{{ route('services') }}" class="mobile-link {{ request()->routeIs('services') ? 'is-active' : '' }}">
            <span>Services</span><span>&rarr;</span>
        </a>
        <a href="{{ route('gallery') }}" class="mobile-link {{ request()->routeIs('gallery') ? 'is-active' : '' }}">
            <span>Gallery</span><span>&rarr;</span>
        </a>
        <a href="{{ route('contact') }}" class="mobile-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">
            <span>Contact Us</span><span>&rarr;</span>
        </a>

        <div class="mt-4 d-grid gap-2">
            <a href="{{ route('contact') }}#enquiry-form" class="btn-pw btn-gold w-100">Book Appointment</a>
            <a href="{{ $business['phone_href'] }}" class="btn-pw btn-outline-champagne w-100">Call {{ $business['phone'] }}</a>
        </div>
    </div>
</div>
