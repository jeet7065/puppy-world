@props(['business'])

<footer class="pw-footer">
    <div class="container">
        <div class="row g-4 pb-5 border-bottom" style="border-color: rgba(220, 197, 155, 0.14) !important;">
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="pw-brand mb-3">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="PUPPY'S WORLD Logo" class="pw-brand-logo">
                    <span class="pw-brand-text">
                        <span class="pw-brand-name">PUPPY'S WORLD</span>
                        <span class="pw-brand-sub">{{ $business['category'] }}</span>
                    </span>
                </a>
                <p class="mt-3 mb-4" style="max-width: 36ch; color: rgba(249, 245, 237, 0.74);">
                    A warm, gentle pet grooming and care studio in Subhash Nagar, Delhi — dedicated to treating every companion like family.
                </p>
                <a href="{{ $business['maps_href'] }}" target="_blank" rel="noopener noreferrer" class="btn-pw btn-outline-champagne">
                    <span>Get Directions</span>
                    <span class="btn-arrow">&rarr;</span>
                </a>
            </div>

            <div class="col-lg-2 col-md-6">
                <h3 class="pw-footer-title">Quick Links</h3>
                <ul class="pw-footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h3 class="pw-footer-title">Our Services</h3>
                <ul class="pw-footer-links">
                    @foreach ($business['services'] as $service)
                        <li>
                            <a href="{{ route('services') }}#{{ $service['slug'] }}">{{ $service['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h3 class="pw-footer-title">Visit &amp; Contact</h3>
                <p class="mb-2">
                    <strong class="text-champagne d-block mb-1">Phone</strong>
                    <a href="{{ $business['phone_href'] }}">{{ $business['phone'] }}</a>
                </p>
                <p class="mb-3">
                    <strong class="text-champagne d-block mb-1">Address</strong>
                    <span>{{ $business['address'] }}</span>
                </p>
                <a href="{{ $business['whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="btn-pw btn-gold w-100">
                    <span>WhatsApp Enquiry</span>
                    <span class="btn-arrow">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between pt-4 gap-2" style="font-size: 0.86rem; color: rgba(249, 245, 237, 0.6);">
            <p class="mb-0">&copy; {{ date('Y') }} {{ $business['name'] }}. All rights reserved.</p>
            <p class="mb-0">{{ $business['category'] }} &bull; Subhash Nagar, Delhi</p>
        </div>
    </div>
</footer>
