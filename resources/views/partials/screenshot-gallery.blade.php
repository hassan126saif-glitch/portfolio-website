@php
    $hasScreenshots = false;
    foreach($screenshots as $screenshot) {
        if (file_exists(public_path($screenshot))) {
            $hasScreenshots = true;
            break;
        }
    }
@endphp

<div class="browser-mockup-carousel" data-project-id="{{ $id }}">
    <!-- Browser Header Bar -->
    <div class="browser-header">
        <div class="browser-dots">
            <span class="dot dot-close"></span>
            <span class="dot dot-minimize"></span>
            <span class="dot dot-expand"></span>
        </div>
        <div class="browser-address-bar">
            <svg class="lock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span class="address-text">https://{{ $id }}.local</span>
        </div>
    </div>
    
    <!-- Browser Screen Content Area -->
    <div class="browser-window">
        <div class="slides-container" id="slides-{{ $id }}">
            @foreach($screenshots as $index => $screenshot)
                <div class="slide {{ $index === 0 ? 'active' : '' }}" data-slide-index="{{ $index }}">
                    @if(file_exists(public_path($screenshot)))
                        <img src="{{ asset($screenshot) }}" alt="{{ $title }} Screenshot {{ $index + 1 }}" class="screenshot-img">
                    @else
                        <div class="screenshot-placeholder">
                            <div class="placeholder-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                            <span class="placeholder-main-text">Screenshot coming soon</span>
                            <span class="placeholder-sub-text">Save image in: <code>{{ $screenshot }}</code></span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Carousel Controls (Dot indicators) -->
    <div class="carousel-indicators">
        @foreach($screenshots as $index => $screenshot)
            <button class="indicator-dot {{ $index === 0 ? 'active' : '' }}" 
                    data-target="slides-{{ $id }}" 
                    data-slide="{{ $index }}" 
                    aria-label="Go to slide {{ $index + 1 }}"></button>
        @endforeach
    </div>
</div>
