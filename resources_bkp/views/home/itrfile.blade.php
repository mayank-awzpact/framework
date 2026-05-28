<div class="services-section" role="region" aria-labelledby="services-heading">


    <div class="container py-5 fade-in-up">
        <div class="section-header">
            <span class="section-badge" role="banner">
                <i class="bi bi-gear-fill me-2" aria-hidden="true"></i>
                Service We Offer
            </span>
            <h2 id="services-heading" class="section-title">Effortless, Secure, and Reliable</h2>
            <h2 class="section-title-highlight">Tax Filing Solutions with Myitronline</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <article class="service-card" role="article" aria-labelledby="diy-service">
                    <div class="service-icon" aria-hidden="true">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="row g-0 h-100">
                        <div class="col-lg-5">
                            <div class="service-image">
                                <img src="{{ asset('img/new_upadte/itrfill.png') }}" alt="DIY Tax Filing illustration showing self-service tax preparation"
                                    class="img-fluid" loading="lazy">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="service-content">
                                <div>
                                    <span class="service-badge" role="badge">
                                        <i class="bi bi-lightning-fill me-1" aria-hidden="true"></i>
                                        Do it Yourself
                                    </span>
                                    <h3 id="diy-service" class="service-title">File ITR Yourself</h3>
                                    <p class="service-description">
                                        File taxes in minutes with maximum refunds. Simple, secure, and fast solution
                                        designed for everyone in India. Get started with our user-friendly interface.
                                    </p>
                                </div>
                                <a href="https://myitronline.com/application-form16" class="service-cta"
                                    role="button" aria-describedby="diy-service">
                                    <i class="bi bi-rocket-takeoff" aria-hidden="true"></i>
                                    File ITR Now
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-md-6">
                <article class="service-card" role="article" aria-labelledby="expert-service">
                    <div class="service-icon" aria-hidden="true">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="row g-0 h-100">
                        <div class="col-lg-5">
                            <div class="service-image">
                                <img src="{{ asset('img/new_upadte/hireeca.png') }}" alt="Expert CA Help illustration showing professional tax assistance"
                                    class="img-fluid" loading="lazy">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="service-content">
                                <div>
                                    <span class="service-badge" role="badge">
                                        <i class="bi bi-shield-check me-1" aria-hidden="true"></i>
                                        With Expert Help
                                    </span>
                                    <h3 id="expert-service" class="service-title">Hire eCA Now</h3>
                                    <p class="service-description">
                                        Get expert assistance with dedicated eCA support, complete transparency, and
                                        guaranteed error-free returns. Professional service you can trust.
                                    </p>
                                </div>
                                <a href="https://myitronline.com/services/e-filing-services" class="service-cta"
                                    role="button" aria-describedby="expert-service">
                                    <i class="bi bi-calendar-check" aria-hidden="true"></i>
                                    Book Now
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in-up');
                        // Unobserve after animation to improve performance
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '50px'
            });

            // Observe all service cards
            document.querySelectorAll('.service-card').forEach(card => {
                observer.observe(card);
            });

            // Enhanced click tracking with better analytics
            document.querySelectorAll('.service-cta').forEach(button => {
                button.addEventListener('click', function(e) {
                    const serviceName = this.closest('.service-card').querySelector('.service-title').textContent;
                    const serviceType = this.closest('.service-card').querySelector('.service-badge').textContent.trim();

                    console.log(`Service clicked: ${serviceName} (${serviceType})`);

                    // Add ripple effect
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Enhanced hover effects with better performance
            document.querySelectorAll('.service-card').forEach(card => {
                let hoverTimeout;

                card.addEventListener('mouseenter', function() {
                    clearTimeout(hoverTimeout);
                    this.style.willChange = 'transform, box-shadow';
                });

                card.addEventListener('mouseleave', function() {
                    hoverTimeout = setTimeout(() => {
                        this.style.willChange = 'auto';
                    }, 500);
                });
            });

            // Enhanced keyboard navigation
            document.querySelectorAll('.service-cta').forEach(button => {
                button.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.click();
                    }
                });
            });

            // Add smooth scroll behavior for better UX
            document.documentElement.style.scrollBehavior = 'smooth';
        });
    </script>
</div>
