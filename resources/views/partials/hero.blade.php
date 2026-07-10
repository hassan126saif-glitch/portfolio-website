<section id="hero" class="hero-section">
    @include('partials.floating-icon', ['name' => 'laravel', 'bottom' => '15%', 'left' => '8%', 'size' => '5.5rem', 'rotation' => '20deg'])
    @include('partials.floating-icon', ['name' => 'html', 'top' => '15%', 'right' => '12%', 'size' => '4.5rem', 'rotation' => '-10deg'])
    @include('partials.floating-icon', ['name' => 'git', 'bottom' => '40%', 'right' => '45%', 'size' => '3.5rem', 'rotation' => '-25deg'])
    @include('partials.floating-icon', ['name' => 'js', 'top' => '30%', 'left' => '15%', 'size' => '4rem', 'rotation' => '15deg'])
    @include('partials.floating-icon', ['name' => 'php', 'bottom' => '25%', 'right' => '15%', 'size' => '5rem', 'rotation' => '-15deg'])

    <div class="container hero-container">
        <!-- Hero Copy Content -->
        <div class="hero-content reveal-on-scroll">
            <span class="hero-eyebrow font-mono">> index.php</span>
            <h1 class="hero-name">{{ $profile['name'] }}</h1>
            <h2 class="hero-title">{{ $profile['title'] }}</h2>
            <p class="hero-pitch">{{ $profile['tagline'] }}</p>
            
            <div class="hero-ctas">
                <a href="#projects" class="btn btn-primary">View Projects</a>
                <a href="#contact" class="btn btn-secondary">Contact Me</a>
            </div>
        </div>
        
        <!-- Subtle Visual Code Snippet Panel -->
        <div class="hero-visual reveal-on-scroll">
            <div class="code-terminal">
                <!-- Terminal Titlebar -->
                <div class="terminal-header">
                    <div class="terminal-dots">
                        <span class="dot dot-close"></span>
                        <span class="dot dot-minimize"></span>
                        <span class="dot dot-expand"></span>
                    </div>
                    <span class="terminal-filename font-mono">HassanSaif.php</span>
                </div>
                <!-- Code Window -->
                <div class="terminal-body font-mono">
                    <pre><code><span class="code-keyword">namespace</span> <span class="code-class">App\Developer</span>;

<span class="code-keyword">class</span> <span class="code-class">HassanSaif</span> <span class="code-keyword">extends</span> <span class="code-class">FullStackLaravel</span> {
    <span class="code-keyword">public</span> <span class="code-keyword">function</span> <span class="code-method">__construct</span>() {
        <span class="code-variable">$this</span>-><span class="code-property">skills</span> = [
            <span class="code-string">'backend'</span>  => [<span class="code-string">'Laravel'</span>, <span class="code-string">'PHP'</span>, <span class="code-string">'Node'</span>],
            <span class="code-string">'database'</span> => [<span class="code-string">'MySQL'</span>, <span class="code-string">'SQLite'</span>],
            <span class="code-string">'frontend'</span> => [<span class="code-string">'JS'</span>, <span class="code-string">'Blade'</span>, <span class="code-string">'Tailwind'</span>]
        ];
    }

    <span class="code-keyword">public</span> <span class="code-keyword">function</span> <span class="code-method">getApproach</span>() {
        <span class="code-keyword">return</span> <span class="code-string">'production_ready_end_to_end'</span>;
    }
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</section>
