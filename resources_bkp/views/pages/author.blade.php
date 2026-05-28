@extends('layouts.app')

@section('content')
    <main class="position-relative overflow-hidden">

        <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 30%, #f1f5f9 70%, #ffffff 100%);">
            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-30"
                style="background-image: radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
                                     radial-gradient(circle at 75% 75%, rgba(168, 85, 247, 0.05) 0%, transparent 50%);">
            </div>
        </div>

        <div class="container position-relative py-5" style="z-index: 2;">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-5 hover-lift profile-card">

                <div class="card-body p-5">
                    <div class="row align-items-center">

                        <div class="col-lg-4 text-center mb-4 mb-lg-0">
                            <div class="position-relative d-inline-block">
                                <img src="{{ asset('storage/img/Kg_Sir.jpg') }}" alt="Krishna Gopal Varshney"
                                    class="rounded-4 shadow-lg profile-image hover-glow"
                                    style="width: 280px; height: 280px; object-fit: cover;">

                                <div
                                    class="position-absolute bottom-0 end-0 bg-success rounded-circle p-2 border border-white border-3 shadow">
                                    <i class="bi bi-check-circle-fill text-white"></i>
                                </div>

                                <div
                                    class="position-absolute top-0 start-0 bg-primary text-white rounded-pill px-3 py-1 shadow-sm">
                                    <small class="fw-bold">25+ Years</small>
                                </div>
                            </div>

                            <div class="row g-2 mt-3">
                                <div class="col-4">
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-2 text-center">
                                        <div class="fw-bold text-primary fs-5">500K+</div>
                                        <small class="text-muted">Returns Filed</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-success bg-opacity-10 rounded-3 p-2 text-center">
                                        <div class="fw-bold text-success fs-5">25+</div>
                                        <small class="text-muted">Years Exp.</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="bg-warning bg-opacity-10 rounded-3 p-2 text-center">
                                        <div class="fw-bold text-warning fs-5">100%</div>
                                        <small class="text-muted">Accuracy</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="mb-4">
                                <h2 class="fw-bold text-dark mb-2 d-flex align-items-center">
                                    Krishna Gopal Varshney
                                    <span class="badge bg-primary ms-3 rounded-pill">
                                        <i class="bi bi-patch-check-fill me-1"></i>Verified
                                    </span>
                                </h2>
                                <p class="text-muted fs-5 mb-3">
                                    <i class="bi bi-building me-2 text-primary"></i>
                                    Founder & CEO | Myitronline Global Services Pvt. Ltd. | Delhi
                                </p>
                            </div>

                            <div class="bg-light rounded-3 p-4 mb-4">
                                <p class="mb-0 lh-lg">
                                    MyITROnline Global Services Private Limited, based in Delhi, is a committed expert in
                                    comprehensive tax filing and essential services for business and professional
                                    establishments.
                                    With a relentless focus on client success, we offer seamless support tailored to your
                                    needs.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-3 text-dark">Connect With Me</h6>

                            </div>

                            <div class="d-flex gap-3 flex-wrap">
                                <a href="mailto:hr@myitronline.com"
                                    class="btn btn-primary rounded-pill px-4 shadow-sm hover-lift">
                                    <i class="bi bi-envelope me-2"></i>Get In Touch
                                </a>
                                <a href="tel:09971055886" class="btn btn-success rounded-pill px-4 shadow-sm hover-lift">
                                    <i class="bi bi-telephone me-2"></i>Call Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="mb-5">
                <div class="text-center mb-5">
                    <div
                        class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle p-3 mb-3">
                        <i class="bi bi-info-circle fs-2 text-primary"></i>
                    </div>
                    <h2 class="fw-bold text-dark">About MyITROnline</h2>
                    <p class="text-muted fs-5">Your trusted partner in tax compliance and financial success</p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden hover-lift">
                            <div class="card-body p-5">
                                <!-- Company Overview -->
                                <div class="mb-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-building text-primary fs-5"></i>
                                        </div>
                                        <h4 class="fw-bold mb-0 text-primary">Company Overview</h4>
                                    </div>
                                    <p class="lh-lg">
                                        Founded in <strong class="text-primary">2011</strong>, <strong>MyITROnline</strong>
                                        is India's leading platform dedicated to simplifying online Income Tax Return (ITR)
                                        preparation and filing.
                                        Headquartered in New Delhi, it's a trusted name in tax compliance and financial
                                        assistance for individuals and businesses.
                                    </p>
                                </div>

                                <div class="mb-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-newspaper text-success fs-5"></i>
                                        </div>
                                        <h4 class="fw-bold mb-0 text-success">Introducing APNOKACA</h4>
                                    </div>
                                    <p class="lh-lg">
                                        Alongside our tax services, <strong>APNOKACA</strong> delivers the latest business
                                        and tax updates, helping users make informed financial decisions and stay ahead in
                                        compliance.
                                    </p>
                                </div>

                                <div class="mb-5">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-gear text-warning fs-5"></i>
                                        </div>
                                        <h4 class="fw-bold mb-0 text-warning">Our Services</h4>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                                <i class="bi bi-person-check text-primary me-3 fs-4"></i>
                                                <span class="fw-semibold">Individual Income Tax Filing</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                                <i class="bi bi-globe text-success me-3 fs-4"></i>
                                                <span class="fw-semibold">Expat Tax Filing</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                                <i class="bi bi-briefcase text-info me-3 fs-4"></i>
                                                <span class="fw-semibold">Business Tax Preparation</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                                <i class="bi bi-receipt text-warning me-3 fs-4"></i>
                                                <span class="fw-semibold">GST Managed Services</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 p-4 bg-primary bg-opacity-10 rounded-3 text-center">
                                        <h5 class="fw-bold text-primary mb-2">
                                            <i class="bi bi-graph-up me-2"></i>500,000+ Tax Returns Filed Annually
                                        </h5>
                                        <p class="mb-0 text-muted">We ensure a smooth and compliant experience for all
                                            clients.</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-5">
                <div class="text-center mb-5">
                    <div
                        class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle p-3 mb-3">
                        <i class="bi bi-grid-3x3-gap fs-2 text-success"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Our Featured Services</h3>
                    <p class="text-muted fs-5">Professional solutions for all your tax and compliance needs</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden hover-lift service-card">
                            <div class="position-relative">
                                <a href="https://myitronline.com/services/e-filing-services" class="d-block">
                                    <img src="{{ asset('img/offer/expert_Eca.svg') }}" class="card-img-top service-image"
                                        alt="Book ECA" style="height: 250px; object-fit: cover;">
                                </a>
                                <div
                                    class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-b from-transparent to-black opacity-50">
                                </div>
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                                        <i class="bi bi-star-fill me-1"></i>Popular
                                    </span>
                                </div>
                                <div class="position-absolute bottom-0 start-0 end-0 p-3">
                                    <div class="bg-white bg-opacity-90 rounded-3 p-2 text-center">
                                        <small class="fw-bold text-dark">Expert Tax Assistance</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-person-badge text-primary fs-5"></i>
                                    </div>
                                    <h5 class="card-title mb-0 fw-bold">Book ECA</h5>
                                </div>
                                <p class="card-text text-muted lh-lg">
                                    Book your dedicated eCA today for expert tax filing and personalized support. Click
                                    'Book Now' to get started!
                                </p>
                                <a href="https://myitronline.com/services/e-filing-services"
                                    class="btn btn-primary rounded-pill w-100 shadow-sm hover-lift">
                                    <i class="bi bi-calendar-check me-2"></i>Book Now
                                </a>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden hover-lift service-card">
                            <div class="position-relative">
                                <a href="https://myitronline.com/tools/generate/rent/receipt" class="d-block">
                                    <img src="{{ asset('img/offer/rent_resipt.svg') }}"
                                        class="card-img-top service-image" alt="Generate Rent Receipt Free"
                                        style="height: 250px; object-fit: cover;">
                                </a>
                                <div
                                    class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-b from-transparent to-black opacity-50">
                                </div>
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">
                                        <i class="bi bi-gift-fill me-1"></i>Free
                                    </span>
                                </div>
                                <div class="position-absolute bottom-0 start-0 end-0 p-3">
                                    <div class="bg-white bg-opacity-90 rounded-3 p-2 text-center">
                                        <small class="fw-bold text-dark">Instant Generation</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-receipt text-success fs-5"></i>
                                    </div>
                                    <h5 class="card-title mb-0 fw-bold">Generate Rent Receipt Free</h5>
                                </div>
                                <p class="card-text text-muted lh-lg">
                                    Instantly generate your rent receipt—quick, easy, and free! Keep your records compliant
                                    with ease.
                                </p>
                                <a href="https://myitronline.com/tools/generate/rent/receipt"
                                    class="btn btn-success rounded-pill w-100 shadow-sm hover-lift">
                                    <i class="bi bi-download me-2"></i>Generate Free
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden hover-lift service-card">
                            <div class="position-relative">
                                <a href="https://myitronline.com/application-form16" class="d-block">
                                    <img src="{{ asset('img/offer/tax_filing.svg') }}" class="card-img-top service-image"
                                        alt="File Your Income Tax Return" style="height: 250px; object-fit: cover;">
                                </a>
                                <div
                                    class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-b from-transparent to-black opacity-50">
                                </div>
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-warning px-3 py-2 rounded-pill shadow-sm">
                                        <i class="bi bi-lightning-fill me-1"></i>Quick
                                    </span>
                                </div>
                                <div class="position-absolute bottom-0 start-0 end-0 p-3">
                                    <div class="bg-white bg-opacity-90 rounded-3 p-2 text-center">
                                        <small class="fw-bold text-dark">3 Simple Steps</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-file-earmark-text text-warning fs-5"></i>
                                    </div>
                                    <h5 class="card-title mb-0 fw-bold">File Your Income Tax Return</h5>
                                </div>
                                <p class="card-text text-muted lh-lg">
                                    Filing taxes is easy! Complete your return in 3 simple steps. Click 'File ITR Now' to
                                    begin.
                                </p>
                                <a href="https://myitronline.com/application-form16"
                                    class="btn btn-warning rounded-pill w-100 shadow-sm hover-lift">
                                    <i class="bi bi-file-earmark-arrow-up me-2"></i>File ITR Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>



    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const profileImage = document.querySelector('.profile-image');
            if (profileImage) {
                profileImage.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05) rotate(2deg)';
                });

                profileImage.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                });
            }


            document.querySelectorAll('.social-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    const platform = this.textContent.trim();
                    console.log(`Social media click: ${platform}`);

                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            document.querySelectorAll('.service-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    const image = this.querySelector('.service-image');
                    if (image) {
                        image.style.filter = 'brightness(1.1) contrast(1.1)';
                    }
                });

                card.addEventListener('mouseleave', function() {
                    const image = this.querySelector('.service-image');
                    if (image) {
                        image.style.filter = 'brightness(1) contrast(1)';
                    }
                });
            });

            const observerOptions = {
                threshold: 0.5,
                rootMargin: '0px 0px -20px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const statsCards = entry.target.querySelectorAll('.col-4 > div');
                        statsCards.forEach((card, index) => {
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0) scale(1)';
                            }, index * 100);
                        });
                    }
                });
            }, observerOptions);

            const statsSection = document.querySelector('.row.g-2');
            if (statsSection) {

                statsSection.querySelectorAll('.col-4 > div').forEach(card => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px) scale(0.9)';
                    card.style.transition = 'all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                });

                observer.observe(statsSection);
            }


            document.querySelectorAll('a[href^="mailto:"], a[href^="tel:"]').forEach(link => {
                link.addEventListener('click', function() {
                    const type = this.href.startsWith('mailto:') ? 'Email' : 'Phone';
                    console.log(`Contact click: ${type}`);
                });
            });

            document.querySelectorAll('.service-card .btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const serviceName = this.closest('.card').querySelector('.card-title')
                        .textContent;
                    console.log(`Service click: ${serviceName}`);
                });
            });

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection
