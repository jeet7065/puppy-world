@props(['service'])

<article class="service-card stagger-item" data-tilt>
    <span class="service-card-sheen" aria-hidden="true"></span>
    <div class="service-card-media">
        <img src="{{ asset($service['image']) }}" alt="{{ $service['alt'] }}" loading="lazy">
        <span class="service-card-badge service-icon-{{ $service['icon'] }}" aria-hidden="true">
            @switch($service['icon'])
                @case('bath')
                    <svg class="svc-svg svc-bath" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1Z"/>
                        <path d="M6 12V6a2 2 0 0 1 2-2h1"/>
                        <circle class="bubble b1" cx="11" cy="7.5" r="1.2" fill="currentColor" stroke="none"/>
                        <circle class="bubble b2" cx="15" cy="5.5" r="1.4" fill="currentColor" stroke="none"/>
                        <circle class="bubble b3" cx="17.5" cy="8.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>
                    @break
                @case('scissors')
                    <svg class="svc-svg svc-scissors" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="6" cy="6" r="2.5"/>
                        <circle cx="6" cy="18" r="2.5"/>
                        <path class="blade-top" d="M8.2 7.8 19 16"/>
                        <path class="blade-bottom" d="M8.2 16.2 19 8"/>
                    </svg>
                    @break
                @case('wind')
                    <svg class="svc-svg svc-wind" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path class="wind-line w1" d="M3 8h11a2.5 2.5 0 1 0-2.5-2.5"/>
                        <path class="wind-line w2" d="M3 12h15a2.5 2.5 0 1 1-2.5 2.5"/>
                        <path class="wind-line w3" d="M3 16h8a2 2 0 1 1-2 2"/>
                    </svg>
                    @break
                @case('home')
                    <svg class="svc-svg svc-home" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5 12 3l9 7.5"/>
                        <path d="M5 9.5V20h14V9.5"/>
                        <path class="heart-pulse" d="M12 16.8s-3-1.9-3-3.9a1.7 1.7 0 0 1 3-1.1 1.7 1.7 0 0 1 3 1.1c0 2-3 3.9-3 3.9Z" fill="currentColor" stroke="none"/>
                    </svg>
                    @break
                @case('delivery')
                    <svg class="svc-svg svc-delivery" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7h11v9H3z"/>
                        <path d="M14 10h4l3 3v3h-7v-6z"/>
                        <circle class="wheel" cx="7.5" cy="17.5" r="1.8"/>
                        <circle class="wheel" cx="17.5" cy="17.5" r="1.8"/>
                    </svg>
                    @break
                @default
                    <svg class="svc-svg svc-paw" width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/>
                    </svg>
            @endswitch
        </span>
    </div>
    <div class="service-card-body">
        <h3 class="service-card-title">{{ $service['title'] }}</h3>
        <p class="service-card-desc">{{ $service['short'] }}</p>
        <a href="{{ route('services') }}#{{ $service['slug'] }}" class="service-card-link">
            <span>Explore Service</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
            </svg>
        </a>
    </div>
</article>
