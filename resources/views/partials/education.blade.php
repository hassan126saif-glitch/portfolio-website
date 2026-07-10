<section id="education" class="section education-section">
    @include('partials.floating-icon', ['name' => 'php', 'top' => '20%', 'left' => '10%', 'size' => '4.5rem', 'rotation' => '10deg'])
    @include('partials.floating-icon', ['name' => 'html', 'bottom' => '15%', 'right' => '8%', 'size' => '5rem', 'rotation' => '-20deg'])
    @include('partials.floating-icon', ['name' => 'git', 'top' => '15%', 'right' => '12%', 'size' => '4rem', 'rotation' => '25deg'])
    @include('partials.floating-icon', ['name' => 'laravel', 'bottom' => '20%', 'left' => '12%', 'size' => '3.5rem', 'rotation' => '-15deg'])

    <div class="container">
        <!-- Section Title -->
        <h2 class="section-title">Education</h2>
        
        <!-- Timeline Container (Cohesive with Experience styling) -->
        <div class="timeline">
            @foreach($education as $edu)
                <div class="timeline-item reveal-on-scroll">
                    <!-- Marker Dot -->
                    <div class="timeline-marker"></div>
                    
                    <!-- Content Card -->
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <h3 class="edu-degree">{{ $edu['degree'] }}</h3>
                            <span class="edu-school font-mono">{{ $edu['school'] }}</span>
                        </div>
                        <div class="timeline-meta font-mono">
                            <span class="edu-dates">{{ $edu['dates'] }}</span>
                        </div>
                        <p class="edu-detail">{{ $edu['detail'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
