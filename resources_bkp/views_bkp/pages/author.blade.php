@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Profile Section -->
    <div class="d-flex flex-column flex-md-row align-items-start bg-primary bg-opacity-10 rounded p-4 mb-4">
        <div class="me-md-4 mb-3 mb-md-0 text-center">
            <img src="{{ asset('storage/img/Kg_Sir.jpg') }}" alt="avatar" class="rounded shadow" style="width: 250px; height: 250px; object-fit: cover;">
        </div>
        <div>
            <h3 class="text-dark fw-bold">Krishna Gopal Varshney</h3>
            <p class="text-muted mb-2">Founder & CEO | Myitronline Global Services Pvt. Ltd. | Delhi</p>
            <p>
                MyITROnline Global Services Private Limited, based in Delhi, is a committed expert in comprehensive tax filing and essential services for business and professional establishments. 
                With a relentless focus on client success, we offer seamless support tailored to your needs.
            </p>
            <!-- Social icons -->
            <div class="d-flex mt-2">
                <a href="https://www.facebook.com/Apnokaca" class="me-3 fs-5 text-dark"><i class="bi bi-facebook"></i></a>
                <a href="https://x.com/ApnokaCA" class="me-3 fs-5 text-dark"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.linkedin.com/company/apnokaca/" class="fs-5 text-dark"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <section class="pt-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold">About MyITROnline</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <p>
                    Founded in 2011, <strong>MyITROnline</strong> is India's leading platform dedicated to simplifying online Income Tax Return (ITR) preparation and filing. 
                    Headquartered in New Delhi, it’s a trusted name in tax compliance and financial assistance for individuals and businesses.
                </p>

                <h4 class="mt-4">Introducing APNOKACA</h4>
                <p>
                    Alongside our tax services, <strong>APNOKACA</strong> delivers the latest business and tax updates, helping users make informed financial decisions and stay ahead in compliance.
                </p>

                <h4 class="mt-4">Our Services</h4>
                <ul>
                    <li>Individual Income Tax Filing</li>
                    <li>Expat Tax Filing</li>
                    <li>Business Tax Preparation</li>
                    <li>GST Managed Services</li>
                </ul>

                <p>
                    With over 500,000 tax returns filed annually, we ensure a smooth and compliant experience for all clients.
                </p>

                <h4 class="mt-4">Our Commitment</h4>
                <p>
                    At MyITROnline and APNOKACA, we simplify tax compliance and deliver valuable financial insights tailored for your success.
                </p>

                <p class="fw-bold text-primary">
                    Stay informed. Stay compliant. Choose MyITROnline and APNOKACA—your trusted partners in tax and business success.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="pt-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Our Services</h3>
        </div>
        <div class="row g-4">
            <!-- Service 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <a href="https://clarityefiling.com/hire-eca-now">
                        <img src="{{ asset('storage/img/persnal.jpeg') }}" class="card-img-top rounded-top" alt="Book ECA">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">Book ECA</h5>
                        <p class="card-text">Book your dedicated eCA today for expert tax filing and personalized support. Click ‘Book Now’ to get started!</p>
                    </div>
                </div>
            </div>
            <!-- Service 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <a href="https://clarityefiling.com/rent-receipt">
                        <img src="{{ asset('storage/img/rentrecipt.jpeg') }}" class="card-img-top rounded-top" alt="Generate Rent Receipt Free">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">Generate Rent Receipt Free</h5>
                        <p class="card-text">Instantly generate your rent receipt—quick, easy, and free! Keep your records compliant with ease.</p>
                    </div>
                </div>
            </div>
            <!-- Service 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <a href="https://clarityefiling.com/itr-filing/form16">
                        <img src="{{ asset('storage/img/incom.jpeg') }}" class="card-img-top rounded-top" alt="File Your Income Tax Return">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">File Your Income Tax Return</h5>
                        <p class="card-text">Filing taxes is easy! Complete your return in 3 simple steps. Click ‘File ITR Now’ to begin.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
