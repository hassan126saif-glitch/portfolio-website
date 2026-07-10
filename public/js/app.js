/**
 * Hassan Saif - Portfolio Core JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Toggle Logic
    const themeToggleBtn = document.getElementById('theme-toggle');
    
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            document.cookie = `theme=${newTheme}; path=/; max-age=31536000; SameSite=Lax`;
        });
    }

    // 2. Mobile Menu Navigation Logic
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileNavPanel = document.getElementById('mobile-nav-panel');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');

    if (mobileToggle && mobileNavPanel) {
        mobileToggle.addEventListener('click', () => {
            mobileNavPanel.classList.toggle('active');
            
            const spans = mobileToggle.querySelectorAll('span');
            if (mobileNavPanel.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            }
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileNavPanel.classList.remove('active');
                const spans = mobileToggle.querySelectorAll('span');
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
            });
        });
    }

    // 3. Screenshot Carousel Controller
    const indicatorDots = document.querySelectorAll('.indicator-dot');
    indicatorDots.forEach(dot => {
        dot.addEventListener('click', () => {
            const targetId = dot.getAttribute('data-target');
            const slideIndex = parseInt(dot.getAttribute('data-slide'));
            const container = document.getElementById(targetId);
            
            if (container) {
                const slides = container.querySelectorAll('.slide');
                slides.forEach((slide, idx) => {
                    if (idx === slideIndex) {
                        slide.classList.add('active');
                    } else {
                        slide.classList.remove('active');
                    }
                });
                
                const sisterDots = dot.parentElement.querySelectorAll('.indicator-dot');
                sisterDots.forEach((sDot, idx) => {
                    if (idx === slideIndex) {
                        sDot.classList.add('active');
                    } else {
                        sDot.classList.remove('active');
                    }
                });
            }
        });
    });

    // 4. Scroll Reveal Animations (IntersectionObserver)
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    
    if ('IntersectionObserver' in window) {
        const observerOptions = {
            root: null,
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        revealElements.forEach(el => revealObserver.observe(el));
    } else {
        revealElements.forEach(el => el.classList.add('is-visible'));
    }

    // 5. Contact Form — Real Submission Handler
    const contactForm = document.getElementById('portfolio-contact-form');
    const formStatus = document.getElementById('form-status');

    if (contactForm && formStatus) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const submitBtn = contactForm.querySelector('.btn-submit');
            const btnSpan = submitBtn.querySelector('span');
            const formData = new FormData(contactForm);

            // Loading state
            submitBtn.style.opacity = '0.7';
            submitBtn.style.pointerEvents = 'none';
            btnSpan.textContent = 'Sending...';
            formStatus.textContent = '';
            formStatus.className = 'form-status font-mono';

            fetch(contactForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': contactForm.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok) throw data;
                return data;
            })
            .then((data) => {
                formStatus.textContent = data.message || 'Message sent successfully!';
                formStatus.classList.add('success');
                contactForm.reset();
            })
            .catch((err) => {
                const msg = err.message || (err.errors ? Object.values(err.errors)[0][0] : 'Something went wrong. Please try again.');
                formStatus.textContent = msg;
                formStatus.classList.add('error');
            })
            .finally(() => {
                submitBtn.style.opacity = '1';
                submitBtn.style.pointerEvents = 'auto';
                btnSpan.textContent = 'Send Message';

                setTimeout(() => {
                    formStatus.textContent = '';
                    formStatus.className = 'form-status font-mono';
                }, 5000);
            });
        });
    }
});