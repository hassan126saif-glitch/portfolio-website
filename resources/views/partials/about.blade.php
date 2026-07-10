<section id="about" class="section about-section">
    @include('partials.floating-icon', ['name' => 'php', 'top' => '25%', 'right' => '8%', 'size' => '5rem', 'rotation' => '15deg'])
    @include('partials.floating-icon', ['name' => 'js', 'bottom' => '20%', 'left' => '5%', 'size' => '4rem', 'rotation' => '-15deg'])
    @include('partials.floating-icon', ['name' => 'mysql', 'top' => '10%', 'left' => '12%', 'size' => '4.5rem', 'rotation' => '-10deg'])
    @include('partials.floating-icon', ['name' => 'git', 'bottom' => '15%', 'right' => '15%', 'size' => '3.5rem', 'rotation' => '25deg'])

    <div class="container">
        <!-- Section Title -->
        <h2 class="section-title">About Me</h2>
        
        <div class="about-grid">
            <!-- Bio Copy -->
            <div class="about-content reveal-on-scroll">
                <p class="about-bio">{{ $profile['bio'] }}</p>
                
                <!-- Metadata items with terminal styling -->
                <div class="about-meta font-mono">
                    <div class="meta-item">
                        <span class="meta-label">Location:</span>
                        <span class="meta-value">{{ $profile['location'] }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Email:</span>
                        <span class="meta-value"><a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Phone:</span>
                        <span class="meta-value"><a href="tel:{{ str_replace(' ', '', $profile['phone']) }}">{{ $profile['phone'] }}</a></span>
                    </div>
                </div>
            </div>
            
            <!-- Headshot Frame / Placeholder -->
            <div class="about-image-wrapper reveal-on-scroll">
                @if(file_exists(public_path($profile['profileImage'])))
                    <div class="profile-image-frame">
                        <img src="{{ asset($profile['profileImage']) }}" alt="{{ $profile['name'] }}" class="profile-img">
                    </div>
                @else
                    <div class="profile-image-placeholder">
                        <div class="placeholder-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <span class="placeholder-text">Headshot Image</span>
                        <span class="placeholder-desc">Save as: <code>{{ $profile['profileImage'] }}</code></span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
