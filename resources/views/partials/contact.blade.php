<section id="contact" class="section contact-section">
    @include('partials.floating-icon', ['name' => 'laravel', 'top' => '15%', 'left' => '10%', 'size' => '4.5rem', 'rotation' => '-10deg'])
    @include('partials.floating-icon', ['name' => 'git', 'bottom' => '15%', 'right' => '12%', 'size' => '5rem', 'rotation' => '25deg'])
    @include('partials.floating-icon', ['name' => 'php', 'top' => '25%', 'right' => '15%', 'size' => '4rem', 'rotation' => '15deg'])
    @include('partials.floating-icon', ['name' => 'js', 'bottom' => '30%', 'left' => '8%', 'size' => '3.5rem', 'rotation' => '-15deg'])

    <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        
        <div class="contact-grid">
            <div class="contact-info reveal-on-scroll">
                <p class="contact-desc">
                    I'm currently open to new opportunities, collaborations, or discussing projects. 
                    Feel free to reach out via the form, or connect directly through my email, phone, or LinkedIn profile.
                </p>
                
                <div class="contact-details-list font-mono">
                    <div class="detail-item">
                        <span class="detail-label">Email:</span>
                        <a href="mailto:{{ $profile['email'] }}" class="detail-value">{{ $profile['email'] }}</a>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Phone:</span>
                        <a href="tel:{{ str_replace(' ', '', $profile['phone']) }}" class="detail-value">{{ $profile['phone'] }}</a>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">LinkedIn:</span>
                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="detail-value">hassan-saif</a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper reveal-on-scroll">
                <form id="portfolio-contact-form" class="contact-form" action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="form-name" class="form-label font-mono">name</label>
                        <input type="text" id="form-name" name="name" required class="form-input" placeholder="Your Name">
                    </div>
                    <div class="form-group">
                        <label for="form-email" class="form-label font-mono">email</label>
                        <input type="email" id="form-email" name="email" required class="form-input" placeholder="name@domain.com">
                    </div>
                    <div class="form-group">
                        <label for="form-message" class="form-label font-mono">message</label>
                        <textarea id="form-message" name="message" required class="form-input form-textarea" placeholder="Hello! I'd like to talk about..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-submit" id="submit-btn">
                        <span>Send Message</span>
                        <svg class="send-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                    <div id="form-status" class="form-status font-mono"></div>
                </form>
            </div>
        </div>
    </div>
</section>

