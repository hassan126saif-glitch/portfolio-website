<section id="experience" class="section experience-section">
    @include('partials.floating-icon', ['name' => 'laravel', 'top' => '15%', 'right' => '8%', 'size' => '5.5rem', 'rotation' => '-15deg'])
    @include('partials.floating-icon', ['name' => 'mysql', 'bottom' => '20%', 'left' => '6%', 'size' => '4rem', 'rotation' => '20deg'])
    @include('partials.floating-icon', ['name' => 'js', 'top' => '30%', 'left' => '10%', 'size' => '4rem', 'rotation' => '15deg'])
    @include('partials.floating-icon', ['name' => 'html', 'bottom' => '15%', 'right' => '12%', 'size' => '3.5rem', 'rotation' => '-25deg'])

    <div class="container">
        <!-- Section Title -->
        <h2 class="section-title">Work Experience</h2>
        
        <!-- Timeline Container -->
        <div class="timeline">
            @foreach($experience as $job)
                <div class="timeline-item reveal-on-scroll">
                    <!-- Marker Dot -->
                    <div class="timeline-marker"></div>
                    
                    <!-- Content Card -->
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <h3 class="job-role">{{ $job['role'] }}</h3>
                            <span class="job-company font-mono">{{ $job['company'] }}</span>
                        </div>
                        <div class="timeline-meta font-mono">
                            <span class="job-dates">{{ $job['dates'] }}</span>
                            <span class="job-location">{{ $job['location'] }}</span>
                        </div>
                        <ul class="job-points">
                            @foreach($job['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
