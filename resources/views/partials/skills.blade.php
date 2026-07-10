<section id="skills" class="section skills-section">
    @include('partials.floating-icon', ['name' => 'laravel', 'top' => '15%', 'left' => '10%', 'size' => '4.5rem', 'rotation' => '-10deg'])
    @include('partials.floating-icon', ['name' => 'mysql', 'bottom' => '15%', 'right' => '12%', 'size' => '5rem', 'rotation' => '25deg'])
    @include('partials.floating-icon', ['name' => 'php', 'top' => '20%', 'right' => '15%', 'size' => '4rem', 'rotation' => '15deg'])
    @include('partials.floating-icon', ['name' => 'html', 'bottom' => '25%', 'left' => '8%', 'size' => '4rem', 'rotation' => '-20deg'])

    <div class="container">
        <!-- Section Title -->
        <h2 class="section-title">Technical Skills</h2>
        
        <div class="skills-grid">
            @foreach($skills as $group => $items)
                <!-- Individual Group Card styled as a code block -->
                <div class="skills-card reveal-on-scroll">
                    <div class="skills-card-header font-mono">
                        <span class="syntax-keyword">const</span> 
                        <span class="syntax-variable">{{ strtolower($group) }}</span> 
                        <span class="syntax-operator">=</span> 
                        <span class="syntax-bracket">[</span>
                    </div>
                    <div class="skills-card-body">
                        @foreach($items as $item)
                            <span class="skill-token" data-group="{{ strtolower($group) }}">{{ $item }}</span>
                        @endforeach
                    </div>
                    <div class="skills-card-footer font-mono">
                        <span class="syntax-bracket">];</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
