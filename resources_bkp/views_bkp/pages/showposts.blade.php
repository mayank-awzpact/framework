@extends('layouts.app')

@section('content')
    <section class="post-header position-relative overflow-hidden" style="height: 400px;">
        <img src="{{ url(str_replace('http://localhost/storage/', 'storage/', $post->image)) }}" alt="{{ $post->blog_title }}"
            class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
        <div class="container position-absolute top-50 start-50 translate-middle text-center text-white">
            <span class="badge bg-danger text-uppercase mb-2">{{ $post->category }}</span>
            <h1 class="fw-bold">{{ $post->blog_title }}</h1>
            <p class="small">Posted on {{ \Carbon\Carbon::parse($post->published_at)->isoFormat('MMMM D, YYYY') }}</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8">
                <article class="mb-5">
                    <p class="fst-italic fw-bold">{{ $post->synopsis }}</p>
                    <div class="mt-3">{!! $post->content !!}</div>
                </article>

                {{-- Author Box --}}
                <div class="bg-light p-4 rounded shadow-sm mb-5">
                    <div class="d-flex flex-column flex-md-row align-items-center">
                        <img src="{{ asset('storage/img/Kg_Sir.jpg') }}" alt="Author" class="me-4 mb-3 mb-md-0 rounded" style="width: 150px;">
                        <div>
                            <h5 class="fw-bold mb-1">Krishna Gopal Varshney</h5>
                            <p class="text-muted mb-2">Founder & CEO | Myitronline Global Services Pvt. Ltd. | Delhi</p>
                            <p class="mb-3">MyITROnline Global Services Private Limited provides expert tax filing and business services.</p>
                            <div>
                                <a href="https://x.com/ApnokaCA" class="text-primary me-2"><i class="bi bi-twitter fs-5"></i></a>
                                <a href="https://www.facebook.com/Apnokaca" class="text-primary me-2"><i class="bi bi-facebook fs-5"></i></a>
                                <a href="https://www.linkedin.com/company/apnokaca/" class="text-primary me-2"><i class="bi bi-linkedin fs-5"></i></a>
                                <a href="https://www.instagram.com/apno.ka.ca/" class="text-danger"><i class="bi bi-instagram fs-5"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Related Posts --}}
                <h4 class="fw-bold mb-4">Related Posts</h4>
                <div class="row g-3">
                    @foreach ($related_posts as $related)
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <a href="{{ url('/posts/' . $related->slug . '/' . $related->id) }}">
                                    <img src="{{ Str::startsWith($related->intro_image, 'http://localhost/storage/')
                                        ? url(str_replace('http://localhost/storage/', 'storage/', $related->intro_image))
                                        : asset('storage/' . $related->intro_image) }}"
                                        class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $related->blog_title }}">
                                </a>
                                <div class="card-body p-2">
                                    <a href="{{ url('/post/' . $related->slug . '/' . $related->id) }}"
                                        class="text-dark text-decoration-none fw-semibold d-block">
                                        {{ Str::limit($related->blog_title, 70) }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Comments --}}
                <div class="my-5">
                    <h5 class="mb-4 border-bottom pb-2">{{ $commentCount }} Comments</h5>
                    @foreach($comment as $c)
                        @php
                            $initials = collect(explode(' ', $c->name))->map(fn($part) => strtoupper(substr($part, 0, 1)))->join('');
                        @endphp
                        <div class="bg-light rounded p-3 mb-3 d-flex">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 60px; height: 60px; font-size: 18px;">
                                {{ $initials }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="fw-bold mb-0">{{ $c->name }}</h6>
                                    <span class="text-muted small">{{ \Carbon\Carbon::parse($c->created_at)->diffForHumans() }}</span>
                                </div>
                                <p class="mb-1">{{ $c->comment }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Comment Form --}}
                <div class="my-5">
                    <h5 class="mb-4 border-bottom pb-2">Write a Comment</h5>
                    <form id="commentForm" data-post-id="{{ $post->id }}">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <input type="text" name="name" class="form-control" placeholder="Name*" required>
                            </div>
                            <div class="col-md-4">
                                <input type="email" name="email" class="form-control" placeholder="Email*" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" rows="5" placeholder="Write your comments..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark">Post Comment</button>
                    </form>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 10px;">
                    {{-- Subscribe --}}
                    <div class="card border-0 shadow-sm mb-3 sidebar-card">
                        <div class="card-body text-center p-3">
                            <i class="fas fa-envelope-open-text fs-1 text-primary mb-3"></i>
                            <h4 class="card-title mb-3">Subscribe to Myitr Online</h4>
                            <p class="text-muted mb-3">Get the latest tax updates and articles directly to your inbox</p>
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

                        <form action="{{ route('subscribe.store') }}" method="POST" class="mb-3">
                            @csrf
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                <button class="btn btn-primary" type="submit">Subscribe</button>
                            </div>
                        </form>

                            <h5 class="text">We'll never share your email with anyone else.</h5>
                        </div>
                    </div>

                    {{-- Categories --}}
                    <div class="card border-0 shadow-sm mb-3 sidebar-card">
                        <div class="card-body p-3">
                            <h5 class="card-title border-bottom pb-2 mb-3">Categories</h5>
                            @php
                                $postCounts = getCategoryPostCounts();
                                $categories = [
                                    ['name' => 'Pan & Aadhaar News', 'link' => url('/Pan_Aadhaar_News')],
                                    ['name' => 'Gst', 'link' => url('/gst')],
                                    ['name' => 'RBI', 'link' => url('/rbi')],
                                    ['name' => 'Compliance', 'link' => url('/compliance')],
                                    ['name' => 'Income tax', 'link' => url('/income-tax')],
                                ];
                            @endphp
                            <ul class="list-unstyled mb-0">
                                @foreach ($categories as $category)
                                    @php $count = $postCounts[$category['name']] ?? 0; @endphp
                                    <li class="py-2 d-flex justify-content-between align-items-center">
                                        <a href="{{ $category['link'] }}" class="text-decoration-none text-dark small">{{ $category['name'] }}</a>
                                        <span class="badge bg-light text-dark small">{{ $count }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Popular Posts --}}
                    <div class="card border-0 shadow-sm mb-3 sidebar-card">
                        <div class="card-body p-3">
                            <h5 class="card-title border-bottom pb-2 mb-3">Popular Posts</h5>
                            @foreach ($recent_posts as $rp)
                                <div class="mb-3 d-flex">
                                    <img src="{{ Str::startsWith($rp->intro_image, 'http://localhost/storage/')
                                        ? url(str_replace('http://localhost/storage/', 'storage/', $rp->intro_image))
                                        : asset('storage/' . $rp->intro_image) }}"
                                        class="img-fluid rounded me-3" style="width: 100px; height: 100px; object-fit: cover;" alt="Post Image">
                                    <div>
                                        <a href="{{ url('/posts/' . $rp->slug . '/' . $rp->id) }}" class="text-decoration-none">
                                            <h6 class="mb-1 small text-dark">{{ $rp->blog_title }}</h6>
                                        </a>
                                        {{-- <small class="text-muted">{{ \Carbon\Carbon::parse($rp->published_at)->format('M d, Y') }}</small> --}}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Comment Form JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('commentForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const postId = form.getAttribute('data-post-id');

            fetch(`/submit-comment/${postId}`, {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                    }).then(() => {
                        window.location.reload();
                    });
                    form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong!',
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Request Failed',
                    text: error.message,
                });
            });
        });
    </script>
@endsection
