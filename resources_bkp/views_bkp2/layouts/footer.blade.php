<footer class="footer-enhanced pt-5">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4 col-md-6">
                <img src="{{ asset('img/logo/white-logo.svg') }}" alt="Logo" class="img-fluid mb-3"
                    style="max-width: 160px;">
                <p class="small pe-lg-3">
                    apnokaca.com provides valuable insights into personal finance and investments. Empower yourself with
                    knowledge to make informed financial decisions.
                </p>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="row">
                    <div class="col-sm-6">
                        <h5 class="footer-heading">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ url('/Contact') }}" class="footer-link">Contact</a></li>
                            <li class="mb-2"><a href="{{ url('/author') }}" class="footer-link">Author</a></li>
                            <li class="mb-2"><a href="{{ url('/privacy_policy') }}" class="footer-link">Privacy</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-sm-6">
                        <h5 class="footer-heading">Category</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ url('/budget') }}" class="footer-link">Budget</a></li>
                            <li class="mb-2"><a href="{{ url('/finance') }}" class="footer-link">Finance</a></li>
                            <li class="mb-2"><a href="{{ url('/notice') }}" class="footer-link">Notice</a></li>
                            <li class="mb-2"><a href="{{ url('/rbi') }}" class="footer-link">RBI</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 text-lg-end">
                <h5 class="fw-semibold text-white mb-4">Follow Us</h5>
                <p class="small mb-3">Stay connected with us on social media.</p>
                <div class="social-icons">
                    <a href="https://www.facebook.com/Apnokaca" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="https://x.com/ApnokaCA" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.instagram.com/apno.ka.ca/" class="social-icon"><i
                            class="bi bi-instagram"></i></a>
                    <a href="https://www.youtube.com/@myitronlineIndia" class="social-icon"><i
                            class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom-bar mt-5 py-3">
        <div class="container text-center text-md-start">
            <div class="row gy-2 align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 small">&copy; 2025 Myitronline. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ url('/privacy_policy') }}" class="text-decoration-none small mx-2">Privacy</a>
                    <a href="{{ url('/Contact') }}" class="text-decoration-none small mx-2">Contact</a>
                    <a href="{{ url('/author') }}" class="text-decoration-none small mx-2">Authors</a>
                </div>
            </div>
        </div>
    </div>
</footer>
