<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge bg-dark text-uppercase px-4 py-2 rounded-pill fw-semibold shadow-sm">
            Service We Offer
        </span>
        <h2 class="fw-bold mt-3">Effortless, Secure, and Reliable</h2>
        <h2 class="fw-bold text-primary">Tax Filing Solutions with Myitronline</h2>
    </div>

    <div class="row g-4">
        <!-- DIY Card -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden service-card transition">
                <div class="row g-0 h-100">
                    <div class="col-lg-5 bg-light bg-cover" style="
                        background-image: url('{{ asset('storage/img/apno-ka-ca-yourself.png') }}');
                        background-size: contain;
                        background-position: center;
                        background-repeat: no-repeat;
                        min-height: 220px;"></div>

                    <div class="col-lg-7 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-dark text-white text-uppercase mb-2 rounded-pill px-3 py-1 small shadow-sm">
                                Do it Yourself
                            </span>
                            <h5 class="fw-bold mb-2">File ITR Yourself</h5>
                            <p class="small text-muted mb-0">
                                File taxes in minutes with max refunds. Simple, secure, and fast for everyone in India.
                            </p>
                        </div>
                        <a href="https://clarityefiling.com/itr-filing/form16"
                            class="btn btn-warning btn-sm fw-bold rounded-pill mt-3 w-auto px-4 shadow-sm transition">
                            File ITR Now <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- eCA Card -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden service-card transition">
                <div class="row g-0 h-100">
                    <div class="col-lg-5 bg-light bg-cover" style="
                        background-image: url('{{ asset('storage/img/apnoka-ca--here-eca.png') }}');
                        background-size: contain;
                        background-position: center;
                        background-repeat: no-repeat;
                        min-height: 220px;"></div>

                    <div class="col-lg-7 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-dark text-white text-uppercase mb-2 rounded-pill px-3 py-1 small shadow-sm">
                                With Expert Help
                            </span>
                            <h5 class="fw-bold mb-2">Hire eCA Now</h5>
                            <p class="small text-muted mb-0">
                                Get expert help with dedicated eCA support, full transparency, and error-free returns.
                            </p>
                        </div>
                        <a href="https://clarityefiling.com/hire-eca-now"
                            class="btn btn-warning btn-sm fw-bold rounded-pill mt-3 w-auto px-4 shadow-sm transition">
                            Book Now <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .transition {
        transition: all 0.3s ease-in-out;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-warning:hover {
        background-color: #e3a500;
        color: #fff;
    }

    .bg-cover {
        background-size: contain !important;
    }
</style>
