@extends('layouts.app')

@section('content')
    <main class="position-relative overflow-hidden">

        <div class="background-animation">
            <div class="circle c1"></div>
            <div class="circle c2"></div>
        </div>

        <div class="container position-relative py-5" style="z-index: 2;">

            <div class="text-center mb-5 pb-3">
                <div class="icon-container d-inline-flex align-items-center justify-content-center mb-4">
                    <div class="icon-pulse-base">
                        <i class="bi bi-geo-alt-fill fs-2 text-primary"></i>
                    </div>
                    <div class="icon-pulse-ripple ripple-1"></div>
                    <div class="icon-pulse-ripple ripple-2"></div>
                </div>
                <h1 class="fw-bold mb-3 display-4 text-dark">Get In Touch</h1>
                <p class="text-muted fs-5 mb-0">We're here to help you with all your financial queries.</p>
            </div>

            <div class="row g-5 align-items-start">

                <div class="col-lg-8">

                    <div class="card-enhanced card-map mb-5">
                        <div class="card-header-enhanced bg-gradient-violet">
                            <i class="bi bi-map-fill"></i>
                            <h5 class="card-title-enhanced">Our Location</h5>
                        </div>
                        <div class="position-relative">
                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.810338871279!2d77.3110183!3d28.635445899999993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfbeb2ce4fed1%3A0xb711c13a0ff8b0da!2sMy%20ITR%20Online!5e0!3m2!1sen!2sin!4v1737437102575!5m2!1sen!2sin"
                                    style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            <div class="position-absolute top-0 end-0 m-3">
                                <button class="btn btn-light btn-sm rounded-pill shadow-sm" onclick="openInGoogleMaps()">
                                    <i class="bi bi-arrow-up-right-square me-1"></i>
                                    Open in Maps
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-enhanced">
                        <div class="card-header-enhanced bg-gradient-green">
                            <i class="bi bi-building"></i>
                            <h5 class="card-title-enhanced">Contact Information</h5>
                        </div>
                        <div class="card-body p-4 p-lg-5">
                            <div class="contact-item">
                                <div class="contact-icon bg-primary-soft">
                                    <i class="bi bi-building-fill text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">My ITR Online</h6>
                                    <p class="mb-0 text-muted small">Your trusted financial partner</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon bg-success-soft">
                                    <i class="bi bi-geo-alt-fill text-success"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-2">Office Address</h6>
                                    <address class="mb-0 text-muted lh-lg">
                                        305 3RD FLOOR PLOT NO 51,<br>
                                        Hasanpur, I.P.Extension,<br>
                                        Patparganj, Delhi, 110092
                                    </address>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon bg-info-soft">
                                    <i class="bi bi-telephone-fill text-info"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Phone Number</h6>
                                    <a href="tel:09971055886" class="contact-link">09971055886</a>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon bg-warning-soft">
                                    <i class="bi bi-envelope-fill text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Email Address</h6>
                                    <a href="mailto:info@myitronline.com" class="contact-link">info@myitronline.com</a>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon bg-danger-soft">
                                    <i class="bi bi-clock-fill text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Business Hours</h6>
                                    <p class="mb-0 text-muted"><strong>Mon - Sat:</strong> 10:30 AM to 6:30 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">

                    <div class="card-enhanced mb-4">
                        <div class="card-header-enhanced bg-gradient-violet">
                            <i class="bi bi-bell-fill"></i>
                            <h5 class="card-title-enhanced">Get Latest Updates</h5>
                        </div>
                        <div class="card-body p-4">
                            @if (session('success'))
                                <div class="alert alert-success d-flex align-items-center rounded-3" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <div>{{ session('success') }}</div>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger d-flex align-items-center rounded-3" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <div>{{ session('error') }}</div>
                                </div>
                            @endif

                            <form action="{{ route('subscribe.store') }}" method="POST" class="newsletter-form">
                                @csrf
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="Your best email"
                                        required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm">
                                    <i class="bi bi-send me-2"></i>Subscribe Now
                                </button>
                            </form>
                            <div class="mt-4 pt-3 border-top">
                                <small class="text-muted d-block mb-2">What you'll get:</small>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Weekly
                                        financial tips</li>
                                    <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Tax updates
                                        & alerts</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i>Investment insights</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-enhanced mb-4">
                        <div class="card-header-enhanced bg-gradient-orange">
                            <i class="bi bi-share-fill"></i>
                            <h5 class="card-title-enhanced">Follow Us</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-grid gap-3">
                                <a href="https://www.facebook.com/Apnokaca" target="_blank" class="social-link-detailed">
                                    <div class="social-icon-wrapper bg-primary-soft">
                                        <i class="bi bi-facebook text-primary"></i>
                                    </div>
                                    <div class="social-text-wrapper">
                                        <span class="fw-bold">Facebook</span>
                                        <small class="text-muted">Like our page</small>
                                    </div>
                                    <i class="bi bi-arrow-up-right ms-auto text-muted"></i>
                                </a>
                                <a href="https://x.com/ApnokaCA" target="_blank" class="social-link-detailed">
                                    <div class="social-icon-wrapper bg-info-soft">
                                        <i class="bi bi-twitter-x text-info"></i>
                                    </div>
                                    <div class="social-text-wrapper">
                                        <span class="fw-bold">Twitter</span>
                                        <small class="text-muted">Follow for updates</small>
                                    </div>
                                    <i class="bi bi-arrow-up-right ms-auto text-muted"></i>
                                </a>
                                <a href="https://www.instagram.com/apno.ka.ca/" target="_blank"
                                    class="social-link-detailed">
                                    <div class="social-icon-wrapper bg-danger-soft">
                                        <i class="bi bi-instagram text-danger"></i>
                                    </div>
                                    <div class="social-text-wrapper">
                                        <span class="fw-bold">Instagram</span>
                                        <small class="text-muted">Visual content</small>
                                    </div>
                                    <i class="bi bi-arrow-up-right ms-auto text-muted"></i>
                                </a>
                                <a href="https://www.youtube.com/@myitronlineIndia" target="_blank"
                                    class="social-link-detailed">
                                    <div class="social-icon-wrapper bg-danger-soft">
                                        <i class="bi bi-youtube text-danger"></i>
                                    </div>
                                    <div class="social-text-wrapper">
                                        <span class="fw-bold">YouTube</span>
                                        <small class="text-muted">Video tutorials</small>
                                    </div>
                                    <i class="bi bi-arrow-up-right ms-auto text-muted"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-enhanced">
                        <div class="card-header-enhanced bg-gradient-yellow">
                            <i class="bi bi-megaphone-fill"></i>
                            <h5 class="card-title-enhanced">Featured Service</h5>
                        </div>
                        <a href="https://clarityefiling.com/hire-eca-now" class="featured-service-link">
                            <img src="{{ asset('storage/img/eca.png') }}" alt="ECA Service Advertisement"
                                class="img-fluid">
                            <div class="overlay">
                                <span>Professional ECA Services</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const newsletterForm = document.querySelector('.newsletter-form');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function() {
                    const button = this.querySelector('button[type="submit"]');
                    button.innerHTML =
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Subscribing...`;
                    button.disabled = true;
                });
            }

            window.openInGoogleMaps = function() {
                const url =
                    'https://www.google.com/maps/place/My+ITR+Online/@28.635446,77.3110183,17z/data=!3m1!4b1!4m6!3m5!1s0x390cfbeb2ce4fed1:0xb711c13a0ff8b0da!8m2!3d28.635446!4d77.3135932!16s%2F%2Fg%2F11c1qx8qx8';
                window.open(url, '_blank', 'noopener,noreferrer');
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.card-enhanced').forEach(card => observer.observe(card));
        });
    </script>
@endsection
