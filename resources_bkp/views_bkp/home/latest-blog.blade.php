<section class="featured-area py-5 bg-light">
    <div class="container">
        <!-- Header -->
        <div class="d-flex align-items-start mb-4">
            <i class="bi bi-hourglass-split fs-2 me-3 text-primary pulse-animation"></i>
            <div>
                <h3 class="fw-bold mb-1">Today's Top Highlights</h3>
                <p class="text-muted mb-0">Latest breaking news, pictures, videos, and special reports</p>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Left: Slider Column -->
            <div class="col-12 col-lg-8">
                <div id="featuredSlider" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-inner h-100">
                        @foreach (getLatestPosts() as $index => $post)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="position-relative mb-4">
                                    <div class="overflow-hidden rounded-3 shadow-sm">
                                        <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}">
                                            <img src="{{ Str::startsWith($post->intro_image, 'http')
                                                ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                                : asset('storage/' . $post->intro_image) }}"
                                                class="img-fluid w-100 featured-img" alt="{{ $post->blog_title }}">
                                        </a>
                                    </div>

                                    <div class="bg-white text-center p-3 shadow rounded-2 mx-auto featured-caption">
                                        <ul class="list-inline mb-2 text-muted small">
                                            <li class="list-inline-item">
                                                <i class="fas fa-tag me-1"></i> {{ $post->category }}
                                            </li>
                                            <li class="list-inline-item">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}
                                            </li>
                                        </ul>
                                        <h6 class="fw-semibold mb-0">
                                            <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-dark text-decoration-none hover-underline">
                                                {{ $post->blog_title }}
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#featuredSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#featuredSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>

            <!-- Right: Small Posts Column -->
            <div class="col-12 col-lg-4">
                @foreach (getSmallPosts() as $post)
                    <div class="mb-4 position-relative">
                        <div class="overflow-hidden rounded-3 shadow-sm">
                            <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}">
                                <img src="{{ Str::startsWith($post->intro_image, 'http')
                                    ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                    : asset('storage/' . $post->intro_image) }}"
                                    class="img-fluid w-100 small-featured-img" alt="{{ $post->blog_title }}">
                            </a>
                        </div>
                        <div class="bg-white text-center p-3 shadow rounded-2 mx-auto featured-caption">
                            <ul class="list-inline mb-2 small text-muted">
                                <li class="list-inline-item"><i class="fas fa-tag me-1"></i>{{ $post->category }}</li>
                                <li class="list-inline-item"><i class="fas fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</li>
                            </ul>
                            <h6 class="fw-semibold mb-0">
                                <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-dark text-decoration-none hover-underline">
                                    {{ $post->blog_title }}
                                </a>
                            </h6>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<style>
    .pulse-animation {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.2);
            opacity: 0.7;
        }
    }

    .featured-img {
        height: 650px;
        object-fit: cover;
        transition: transform 0.4s ease-in-out;
    }

    .small-featured-img {
        height: 250px;
        object-fit: cover;
        transition: transform 0.4s ease-in-out;
    }

    .featured-img:hover,
    .small-featured-img:hover {
        transform: scale(1.03);
    }

    .featured-caption {
        max-width: 90%;
        margin-top: -40px;
        position: relative;
        z-index: 1;
        background-color: #fff;
        transition: box-shadow 0.3s ease;
    }

    .featured-caption:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .hover-underline:hover {
        text-decoration: underline;
    }

    @media (max-width: 992px) {
        .featured-img {
            height: 500px;
        }
    }

    @media (max-width: 768px) {
        .featured-img {
            height: 350px;
        }
    }

    @media (max-width: 576px) {
        .featured-img {
            height: 250px;
        }

        .small-featured-img {
            height: 200px;
        }
    }
</style>
