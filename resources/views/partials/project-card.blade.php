<div class="project-card reveal-on-scroll" id="project-card-{{ $project['id'] }}">
    <!-- Project Text Content -->
    <div class="project-details">
        <h3 class="project-card-title">{{ $project['title'] }}</h3>
        <p class="project-card-desc">{{ $project['description'] }}</p>
        
        <!-- Technology Badges -->
        <div class="project-tech-tags">
            @foreach($project['tech'] as $tech)
                <span class="tech-tag">{{ $tech }}</span>
            @endforeach
        </div>
    </div>
    
    <!-- Project Screenshot Browser Mockup Frame -->
    <div class="project-showcase">
        @include('partials.screenshot-gallery', [
            'id' => $project['id'],
            'title' => $project['title'],
            'screenshots' => $project['screenshots']
        ])
    </div>
</div>
