@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/showpost.css') }}">

    <section class="hero-section" style="background-image: url('{{ asset('storage/' . $post->image) }}');">
        <div class="hero-overlay"></div>
        <div class="container-fluid">
            <div class="row hero-container">
                <div class="col-lg-8 col-md-12">
                    <div class="hero-content">
                        <span class="category-badge">{{ $post->category_name }}</span>
                        <h1 class="hero-title">{{ $post->blog_title }}</h1>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="container-fluid main-container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="content-area">
                    <div class="quote-box">
                        <i class="bi bi-quote quote-icon"></i>
                        <p class="quote-text">{{ $post->synopsis }}</p>
                    </div>

                    <div class="article-content">
                        {!! $post->content !!}
                    </div>

                    <div class="action-buttons">
                        <button class="action-btn like-btn" data-postid="{{ $post->id }}" id="likeBtn">
                            <i class="bi bi-heart like-icon"></i>
                            <span id="like-count-{{ $post->id }}">
                                {{ optional(DB::table('like_blog_myitr')->where('post_id', $post->id)->first())->like ?? 0 }}
                            </span>
                            Likes
                        </button>
                        <button class="action-btn share-btn" id="shareBtn">
                            <i class="bi bi-share"></i> Share
                        </button>
                        <div class="last-updated">
                            <i class="bi bi-clock"></i> Last updated:
                            {{ \Carbon\Carbon::parse($post->updated_at)->diffForHumans() }}
                        </div>
                    </div>

                    <div class="bg-gradient rounded-4 p-1 mb-5 shadow-lg"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="bg-white rounded-4 p-4 p-md-5">
                            <div class="row align-items-center">
                                <div class="col-md-3 col-sm-4 text-center mb-4 mb-md-0">
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ asset('storage/img/Kg_Sir.jpg') }}"
                                            class="rounded-circle border border-4 border-white shadow-lg img-fluid"
                                            style="width: 120px; height: 120px; object-fit: cover;" alt="Author">
                                        <div
                                            class="position-absolute bottom-0 end-0 bg-success rounded-circle p-2 border border-3 border-white">
                                            <i class="bi bi-check-lg text-white"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9 col-sm-8">
                                    <h4 class="fw-bold mb-2 text-dark">
                                        <i class="bi bi-person-badge me-2 text-primary"></i>
                                        Krishna Gopal Varshney
                                    </h4>
                                    <p class="text-primary fw-semibold mb-2">
                                        <i class="bi bi-briefcase me-2"></i>
                                        Founder & CEO - Myitronline Global Services Pvt. Ltd.
                                    </p>
                                    <p class="mb-4 text-muted lh-base">
                                        Providing expert tax filing and business services across India with over 15 years of
                                        experience in financial consulting and compliance management.
                                    </p>
                                    <div class="social-links">
                                        <a href="https://x.com/ApnokaCA"
                                            class="btn btn-outline-info btn-sm rounded-pill me-2 mb-2">
                                            <i class="bi bi-twitter me-1"></i> Twitter
                                        </a>
                                        <a href="https://www.facebook.com/Apnokaca"
                                            class="btn btn-outline-primary btn-sm rounded-pill me-2 mb-2">
                                            <i class="bi bi-facebook me-1"></i> Facebook
                                        </a>
                                        <a href="https://www.linkedin.com/company/apnokaca/"
                                            class="btn btn-outline-primary btn-sm rounded-pill me-2 mb-2">
                                            <i class="bi bi-linkedin me-1"></i> LinkedIn
                                        </a>
                                        <a href="https://www.instagram.com/apno.ka.ca/"
                                            class="btn btn-outline-danger btn-sm rounded-pill mb-2">
                                            <i class="bi bi-instagram me-1"></i> Instagram
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ad-widget mb-4">
                        <a href="https://myitronline.com/">
                            <img src="{{ asset('img/new_upadte/advitse.png') }}" alt="Advertisement" class="ad-image">
                        </a>
                        <div class="ad-title">Services provided by Myitronline</div>
                    </div>


                    <div class="related-section">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="bi bi-collection"></i>
                            </div>
                            Related Articles
                        </div>
                        <div class="row related-grid">
                            @foreach ($related_posts->take(2) as $related)
                                <div class="col-md-6 mb-4">
                                    <div class="related-card">
                                        <img src="{{ asset('storage/' . $related->intro_image) }}" class="related-image">
                                        <span class="related-badge">{{ $related->category_name }}</span>
                                        <div class="related-content">
                                            <h5 class="related-title">
                                                <a href="{{ url('/posts/' . $related->slug) }}"
                                                    class="text-decoration-none">
                                                    {{ $related->blog_title }}
                                                </a>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white rounded-4 shadow-lg p-4 p-md-5 mb-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success rounded-circle p-2 me-3">
                                <i class="bi bi-chat-dots text-white"></i>
                            </div>
                            <h4 class="fw-bold mb-0 me-3">{{ $commentCount }} Comments</h4>
                            <div class="flex-grow-1">
                                <hr class="border-2 border-success opacity-25">
                            </div>
                        </div>

                        @foreach ($comment as $c)
                            @php
                                $initials = collect(explode(' ', $c->name))
                                    ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                    ->join('');
                            @endphp
                            <div
                                class="comment-item bg-light rounded-3 p-4 mb-4 border-start border-4 border-primary position-relative">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2);">
                                            {{ $initials }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="fw-bold mb-0 text-dark">{{ $c->name }}</h6>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($c->created_at)->diffForHumans() }}
                                            </small>
                                        </div>
                                        <p class="mb-0 text-muted lh-base">{{ $c->comment }}</p>
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill me-2">
                                                <i class="bi bi-hand-thumbs-up me-1"></i> Like
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary rounded-pill">
                                                <i class="bi bi-reply me-1"></i> Reply
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-white rounded-4 shadow-lg p-4 p-md-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-warning rounded-circle p-2 me-3">
                                <i class="bi bi-pencil-square text-white"></i>
                            </div>
                            <h4 class="fw-bold mb-0 me-3">Leave a Comment</h4>
                            <div class="flex-grow-1">
                                <hr class="border-2 border-warning opacity-25">
                            </div>
                        </div>

                        <form id="commentForm" data-post-id="{{ $post->id }}">
                            @csrf
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="name" class="form-control rounded-3 border-2"
                                            id="floatingName" placeholder="Your Name" required>
                                        <label for="floatingName">
                                            <i class="bi bi-person me-2 text-primary"></i>Your Name *
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" name="email" class="form-control rounded-3 border-2"
                                            id="floatingEmail" placeholder="Your Email" required>
                                        <label for="floatingEmail">
                                            <i class="bi bi-envelope me-2 text-primary"></i>Your Email *
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-4">
                                <textarea name="comment" class="form-control rounded-3 border-2" id="floatingComment" style="height: 120px"
                                    placeholder="Write your comment..." required></textarea>
                                <label for="floatingComment">
                                    <i class="bi bi-chat-text me-2 text-primary"></i>Write your comment...
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                                <i class="bi bi-send me-2"></i>Post Comment
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="sidebar">
                    <div class="ad-widget mb-4">
                        <img src="{{ asset('img/new_upadte/hire.png') }}" alt="Advertisement" class="ad-image">
                        <div class="ad-title">Hire a Tax Expert Now</div>
                    </div>

                    <div class="sidebar-widget mb-4">
                        <div class="widget-header">Recent Posts</div>
                        <div class="widget-content">
                            @foreach ($recent_posts->take(4) as $rp)
                                <div class="recent-post">
                                    <div class="recent-post-title">{{ Str::limit($rp->blog_title, 50) }}</div>
                                    <div class="recent-post-category">{{ $rp->category_name }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="card border-0 shadow-lg mb-4 rounded-4">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-4 d-flex align-items-center">
                                <i class="bi bi-folder2-open me-2 text-primary"></i>
                                Categories
                            </h5>
                            @php
                                $postCounts = getCategoryPostCounts();
                                $categories = [
                                    [
                                        'name' => 'Pan & Aadhaar News',
                                        'link' => url('/Pan_Aadhaar_News'),
                                        'icon' => 'bi-credit-card',
                                        'color' => 'primary',
                                    ],
                                    [
                                        'name' => 'Gst',
                                        'link' => url('/gst'),
                                        'icon' => 'bi-receipt',
                                        'color' => 'success',
                                    ],
                                    ['name' => 'RBI', 'link' => url('/rbi'), 'icon' => 'bi-bank', 'color' => 'info'],
                                    [
                                        'name' => 'Compliance',
                                        'link' => url('/compliance'),
                                        'icon' => 'bi-shield-check',
                                        'color' => 'warning',
                                    ],
                                    [
                                        'name' => 'Income tax',
                                        'link' => url('/income-tax'),
                                        'icon' => 'bi-calculator',
                                        'color' => 'danger',
                                    ],
                                ];
                            @endphp
                            <div class="list-group list-group-flush">
                                @foreach ($categories as $category)
                                    @php $count = $postCounts[$category['name']] ?? 0; @endphp
                                    <a href="{{ $category['link'] }}"
                                        class="list-group-item list-group-item-action border-0 rounded-3 mb-2 d-flex justify-content-between align-items-center py-3 hover-item">
                                        <span class="d-flex align-items-center">
                                            <i
                                                class="{{ $category['icon'] }} me-3 text-{{ $category['color'] }} fs-5"></i>
                                            <span class="fw-medium">{{ $category['name'] }}</span>
                                        </span>
                                        <span
                                            class="badge bg-{{ $category['color'] }} rounded-pill">{{ $count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showToast(message, type) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            let icon = 'info';
            if (type === 'success') icon = 'success';
            if (type === 'error') icon = 'error';

            Toast.fire({
                icon: icon,
                title: message
            });
        }

        document.querySelectorAll('.like-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const postId = this.dataset.postid;
                const countSpan = document.getElementById('like-count-' + postId);
                const button = this;
                const icon = button.querySelector('.like-icon');

                button.disabled = true;
                icon.classList.add('text-danger');

                fetch("{{ route('post.like') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            post_id: postId
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.likes !== undefined) {
                            countSpan.style.transform = 'scale(1.3)';
                            setTimeout(() => {
                                countSpan.textContent = data.likes;
                                countSpan.style.transform = 'scale(1)';
                            }, 150);

                            button.classList.toggle('liked', data.liked === true);

                            if (data.liked) {
                                showHeart();
                            } else {
                                showHeart(false);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    })
                    .finally(() => {
                        button.disabled = false;
                    });
            });
        });

        function showHeart(filled = true) {
            const heart = document.createElement('span');
            heart.innerHTML = filled ?
                '<i class="bi bi-heart-fill text-danger"></i>' :
                '<i class="bi bi-heart text-danger"></i>';
            heart.classList.add('floating-heart');
            document.body.appendChild(heart);

            setTimeout(() => heart.remove(), 1000);
        }

         document.getElementById('commentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            const postId = form.getAttribute('data-post-id');
            const submitBtn = form.querySelector('button[type="submit"]');

            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Posting...';
            submitBtn.disabled = true;

            fetch(`/submit-comment/${postId}`, {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    Swal.fire({
                        icon: data.success ? 'success' : 'error',
                        title: data.success ? 'Comment Posted!' : 'Error',
                        text: data.message || 'Something went wrong!',
                        confirmButtonColor: '#667eea',
                        timer: 3000,
                        timerProgressBar: true,
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    }).then(() => {
                        if (data.success) {
                            window.location.reload();
                        }
                    });
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        text: error.message,
                        confirmButtonColor: '#667eea'
                    });
                })
                .finally(() => {

                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        });

       document.getElementById('shareBtn').addEventListener('click', function() {
    if (navigator.share) {
        navigator.share({
            title: document.title,
            text: '{{ $post->synopsis }}',
            url: window.location.href
        }).catch(err => console.log('Error sharing:', err));
    } else if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(window.location.href).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Link Copied!',
                text: 'Article link has been copied to clipboard.',
                timer: 2000,
                showConfirmButton: false
            });
        }).catch(err => {
            console.error('Could not copy text: ', err);
        });
    } else {
        // Fallback for older browsers
        const tempInput = document.createElement('input');
        tempInput.value = window.location.href;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        Swal.fire({
            icon: 'success',
            title: 'Link Copied!',
            text: 'Article link has been copied to clipboard.',
            timer: 2000,
            showConfirmButton: false
        });
    }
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

        window.addEventListener('scroll', function() {
            const article = document.querySelector('.article-content');
            if (article) {
                const articleTop = article.offsetTop;
                const articleHeight = article.offsetHeight;
                const windowHeight = window.innerHeight;
                const scrollTop = window.pageYOffset;

                const progress = Math.min(100, Math.max(0,
                    ((scrollTop + windowHeight - articleTop) / articleHeight) * 100
                ));
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tables = document.querySelectorAll('.article-content table');
            tables.forEach(function(table) {

                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive-wrapper';

                table.parentNode.insertBefore(wrapper, table);

                wrapper.appendChild(table);

                table.classList.add('table', 'table-striped', 'table-hover');
            });
        });
    </script>
@endsection
