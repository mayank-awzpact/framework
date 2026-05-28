@extends('layouts.app')

@section('content')
    <main>

        <div class="container my-5">
            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="ratio ratio-16x9 mb-4">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.810338871279!2d77.3110183!3d28.635445899999993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfbeb2ce4fed1%3A0xb711c13a0ff8b0da!2sMy%20ITR%20Online!5e0!3m2!1sen!2sin!4v1737437102575!5m2!1sen!2sin"
                            style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>


                    <h3> Contact us directly related </h3>
                    <h5 class="fw-bold">My ITR Online</h5>
                    <address>305 3RD FLOOR PLOT NO 51, Hasanpur, I.P.Extension, Patparganj, Delhi, 110092</address>
                    <p>Call: <a href="tel:09971055886" class="text-reset"><u>09971055886</u></a></p>
                    <p>Email: <a href="mailto:hr@myitronline.com?subject=From%20Myitronline.com%20Job%20Opening%20Support"
                            class="text-reset"><u>hr@myitronline.com</u></a></p>
                    <p>Support time: Monday to Saturday
                        <br>
                        10:30 am to 6:30 pm
                    </p>
                </div>


                <div class="col-lg-4">

                    <div class="bg-dark text-white p-4 mb-4">
                        <h6 class="text-uppercase">Get Latest Updates</h6>
                        <p class="mb-2 small">Newsletter Subscribe</p>
                    
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    
                        <form action="{{ route('subscribe.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                            </div>
                            <button type="submit" class="btn btn-light w-100">Subscribe</button>
                        </form>
                    </div>
                    

                    <!-- Social Media -->
                    <div class="mb-4">
                        <h6 class="text-uppercase mb-3">Follow Me On</h6>
                        <div class="d-grid gap-2">
                            <a href="https://www.facebook.com/Apnokaca" target="_blank"
                                class="btn btn-outline-secondary text-start">
                                👍 Like Me On Facebook
                            </a>
                            <a href="https://x.com/ApnokaCA" target="_blank" class="btn btn-outline-secondary text-start">
                                🐦 Follow Us On Twitter
                            </a>
                            <a href="https://www.instagram.com/apno.ka.ca/" target="_blank"
                                class="btn btn-outline-secondary text-start">
                                🔗 Follow Me On Instagram
                            </a>
                            <a href="https://www.youtube.com/@myitronlineIndia" target="_blank"
                                class="btn btn-outline-secondary text-start">
                                ▶️ Subscribe Us On YouTube
                            </a>
                        </div>
                    </div>

                    <div>
                        <a href="https://clarityefiling.com/hire-eca-now"><img src="{{ asset('storage/img/eca.png') }}" alt="Advertisement" class="img-fluid"></a>
                    </div>
                </div>
            </div>
        </div>


    </main>
@endsection
