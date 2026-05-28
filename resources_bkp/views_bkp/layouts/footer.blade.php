<footer class="bg-dark text-white pt-5">
    <div class="container">
        <div class="row gy-4">
            <!-- Logo & Description -->
            <div class="col-lg-3 col-md-6">
                <img src="{{ asset('img/logo/white-logo.svg') }}" alt="Logo" class="img-fluid mb-3" style="max-width: 160px;">
                <p class="small">
                    apnokaca.com provides valuable insights into personal finance and investments. Empower yourself with the knowledge to make informed financial decisions and stay ahead with the latest tips and news.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-semibold">Quick Links</h5>
                <hr class="border-danger border-2 opacity-100 w-25 mb-3">
                <ul class="list-unstyled">
                    <li><a href="{{ url('/Contact') }}" class="text-white text-decoration-none d-block py-1">Contact</a></li>
                    <li><a href="{{ url('/author') }}" class="text-white text-decoration-none d-block py-1">Auther</a></li>
                    <li><a href="{{ url('/privacy_policy') }}" class="text-white text-decoration-none d-block py-1">Privacy</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-semibold">Category</h5>
                <hr class="border-danger border-2 opacity-100 w-25 mb-3">
                <ul class="list-unstyled">
                    <li><a href="{{ url('/budget') }}" class="text-white text-decoration-none d-block py-1">Budget</a></li>
                    <li><a href="{{ url('/finance') }}" class="text-white text-decoration-none d-block py-1">Finance</a></li>
                    <li><a href="{{ url('/notice') }}" class="text-white text-decoration-none d-block py-1">Notice</a></li>
                    <li><a href="{{ url('/rbi') }}" class="text-white text-decoration-none d-block py-1">Rbi</a></li>
                </ul>
            </div>

            <!-- Social Links -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-semibold">Follow Us</h5>
                <hr class="border-danger border-2 opacity-100 w-25 mb-3">
                <div class="d-flex flex-column gap-2">
                    <a href="https://www.facebook.com/Apnokaca" class="btn btn-outline-light btn-sm w-100 text-start"><i class="fab fa-facebook-f me-2"></i>Facebook</a>
                    <a href="https://x.com/ApnokaCA" class="btn btn-outline-light btn-sm w-100 text-start"><i class="fab fa-x-twitter me-2"></i>Twitter</a>
                    <a href="https://www.instagram.com/apno.ka.ca/" class="btn btn-outline-light btn-sm w-100 text-start"><i class="fab fa-instagram me-2"></i>Instagram</a>
                    <a href="https://www.youtube.com/@myitronlineIndia" class="btn btn-outline-light btn-sm w-100 text-start"><i class="fab fa-youtube me-2"></i>You Tube</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="bg-black text-white-50 mt-5 py-3">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="mb-2 text-white mb-md-0">&copy; 2025 Myitronline. All rights reserved.</p>
            <div>
                <a href="{{ url('/privacy_policy') }}" class="text-white text-decoration-none mx-2">Privacy</a>
                <a href="{{ url('/Contact') }}" class="text-white text-decoration-none mx-2">Contact</a>
                <a href="{{ url('/author') }}" class="text-white text-decoration-none mx-2">Authors</a>
                 
            </div>
        </div>
    </div>
</footer>
