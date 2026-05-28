@extends('layouts.app')

@section('content')
    <section class="position-relative overflow-hidden">
        <div class="hero-bg"
            style="background: linear-gradient(135deg, #e8f5e8 0%, #f0f9ff 50%, #e6f4ea 100%); position: relative;">
            <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="z-index: 1;">
                <div class="position-absolute"
                    style="top: 10%; left: 10%; width: 100px; height: 100px; background: rgba(34, 197, 94, 0.1); border-radius: 50%; animation: float 6s ease-in-out infinite;">
                </div>
                <div class="position-absolute"
                    style="top: 60%; right: 15%; width: 80px; height: 80px; background: rgba(59, 130, 246, 0.1); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;">
                </div>
                <div class="position-absolute"
                    style="bottom: 20%; left: 20%; width: 60px; height: 60px; background: rgba(168, 85, 247, 0.1); border-radius: 50%; animation: float 7s ease-in-out infinite;">
                </div>
            </div>

            <div class="container py-4 position-relative" style="z-index: 2;">
                <div class="row justify-content-center">
                    <div class="col-lg-10 text-center">
                        <div
                            class="hero-card bg-white shadow-lg rounded-4 p-4 border-0 position-relative overflow-hidden animate-fade-up">
                            <div class="position-absolute top-0 start-0 w-100 h-1 bg-gradient"
                                style="background: linear-gradient(90deg, #ee6553, #f77c2a, #a855f7);"></div>

                            <div class="mb-3">
                                <div
                                    class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 rounded-circle p-2 mb-2">
                                    <i class="bi bi-calculator fs-2 text-warning"></i>
                                </div>
                            </div>

                            <h1 class="text-warning fw-bold fs-2 mb-3 animate-fade-up-delay">
                                <span class="position-relative">
                                    Pan & Aadhaar News
                                    <div
                                        class="position-absolute bottom-0 start-50 translate-middle-x w-50 h-1 bg-warning rounded">
                                    </div>
                                </span>
                            </h1>

                            <p class="text-muted fw-medium fs-6 lh-lg mb-3 animate-fade-up-delay-2">
                                The recent news surrounding PAN (Permanent Account Number) and Aadhaar cards involves
                                updates,
                                regulations, or developments related to their linkage, authentication, or utilization in
                                financial
                                transactions and identity verification. These updates may include changes in deadlines,
                                compliance
                                requirements, or security measures concerning PAN and Aadhaar cards as mandated by
                                government
                                entities.
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-5">

            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                        <span class="fw-semibold text-dark">{{ $posts->total() }} Articles Found</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary active" data-view="grid">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-primary" data-view="list">
                            <i class="bi bi-list"></i>
                        </button>
                    </div>
                </div>

                <div class="row g-4" id="articles-container">
                    @foreach ($posts as $index => $p)
                        <div class="col-md-6 article-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <article
                                class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative hover-lift">
                                @if ($index < 3)
                                    <div class="position-absolute top-0 end-0 z-3 m-3">
                                        <span class="badge bg-warning text-dark rounded-pill shadow-sm">
                                            <i class="bi bi-star-fill me-1"></i> Featured
                                        </span>
                                    </div>
                                @endif

                                <div class="position-relative overflow-hidden">
                                    <a href="{{ url('posts/' . $p->slug) }}" class="text-decoration-none">
                                        @php
                                            $img = $p->intro_image;

                                            if (Str::startsWith($img, 'data:image')) {

                                                $src = $img;
                                            } elseif (Str::startsWith($img, 'https://admin.apnokaca.com/')) {

                                                $src = $img;
                                            } else {
                                                $src = asset('storage/' . $img);
                                            }
                                        @endphp

                                        <img src="{{ $src }}" alt="{{ $p->blog_title }}"
                                            class="card-img-top img-fluid hover-zoom"
                                            style="height: 240px; object-fit: cover; transition: transform 0.3s ease;">

                                    </a>

                                    <div class="position-absolute bottom-0 start-0 end-0 p-3 bg-gradient-overlay">
                                        <div class="d-flex align-items-center text-white small">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ \Carbon\Carbon::parse($p->published_at)->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body d-flex flex-column p-4">

                                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">
                                            <i class="bi bi-folder2-open me-1"></i>{{$category->name }}
                                        </span>
                                        <span class="text-muted small">
                                            {{-- <i class="bi bi-clock me-1"></i>5 min read --}}
                                        </span>
                                    </div>

                                    <h5 class="fw-bold mb-3 lh-base">
                                        <a href="{{ url('posts/' . $p->slug) }}"
                                            class="text-dark text-decoration-none hover-text-primary stretched-link">
                                            {{ Str::limit($p->blog_title, 80) }}
                                        </a>
                                    </h5>

                                    <p class="text-muted small mb-4 lh-base">
                                        {{ Str::limit(strip_tags($p->synopsis ?? 'Learn about income tax regulations and how they affect your financial planning.'), 100) }}
                                    </p>

                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center gap-3">
                                                <button class="btn btn-link p-0 like-btn position-relative"
                                                    data-postid="{{ $p->id }}"
                                                    aria-label="Like {{ $p->blog_title }}" style="z-index: 10;">
                                                    <i class="bi bi-heart me-1 fs-6 like-icon text-danger"></i>
                                                    <span class="small" id="like-count-{{ $p->id }}">
                                                        {{ optional(DB::table('like_blog_myitr')->where('post_id', $p->id)->first())->like ?? 0 }}
                                                    </span>
                                                </button>
                                                <span class="text-muted small views-badge">
                                                    <i class="bi bi-eye me-1"></i>{{ $p->viewData->view ?? 0 }}
                                                </span>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button
                                                    class="btn btn-sm btn-outline-primary rounded-pill position-relative share-btn"
                                                    data-title="{{ $p->blog_title }}"
                                                    data-url="{{ url('posts/' . $p->slug) }}" style="z-index: 10;">
                                                    <i class="bi bi-share me-1"></i> Share
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5">
                    <div class="d-flex justify-content-center">
                        <nav aria-label="Articles pagination">
                            {{ $posts->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sticky-top" style="top: 2rem;">

                    <div class="card border-0 shadow-lg rounded-4 mb-4 overflow-hidden">
                        <div class="card-body text-center p-4 position-relative">

                            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10"
                                style="background: linear-gradient(135deg, #ffffff, #ffffff);"></div>

                            <div class="position-relative">
                                <div class="mb-4">
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ asset('storage/img/Kg_Sir.jpg') }}"
                                            class="img-fluid rounded-circle border border-4 border-white shadow-lg"
                                            style="width: 120px; height: 120px; object-fit: cover;" alt="Author">
                                        <div
                                            class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2 border border-3 border-white">
                                            <i class="bi bi-check-lg text-white small"></i>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="fw-bold text-primary mb-2 fs-4">Krishna Gopal Varshney</h5>
                                <p class="text-primary fw-semibold mb-2 fs-6">
                                    <i class="bi bi-briefcase me-1"></i>
                                    Founder & CEO
                                </p>
                                <p class="text-primary fw-medium mb-3 fs-6">MyITROnline Global Services Pvt. Ltd.</p>

                                <p class="text-dark lh-base mb-4 fs-6">
                                    MyITROnline is your trusted partner in tax filing and business services.
                                    Stay informed with the latest in tax, finance, and IT trends — all in one place.
                                </p>

                                <div class="row g-3 mb-4">
                                    <div class="col-4">
                                        <div class="text-center">
                                            <div class="fw-bold text-primary fs-5">{{ $posts->total() }}</div>
                                            <small class="text-muted">Articles</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-center">
                                            <div class="fw-bold text-primary fs-5">25+</div>
                                            <small class="text-muted">Years Exp</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-center">
                                            <div class="fw-bold text-primary fs-5">15k+</div>
                                            <small class="text-muted">Clients</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-lg rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center fs-6">
                                <i class="bi bi-share me-2 text-primary"></i>
                                Connect With Me
                            </h6>

                            <div class="d-grid gap-3">
                                <a href="https://www.facebook.com/Apnokaca"
                                    class="btn btn-outline-primary rounded-pill d-flex align-items-center justify-content-center gap-2 py-2 hover-lift">
                                    <i class="bi bi-facebook"></i>
                                    <span class="fw-semibold small">Facebook</span>
                                </a>

                                <a href="https://www.instagram.com/apno.ka.ca/"
                                    class="btn btn-outline-danger rounded-pill d-flex align-items-center justify-content-center gap-2 py-2 hover-lift">
                                    <i class="bi bi-instagram"></i>
                                    <span class="fw-semibold small">Instagram</span>
                                </a>

                                <a href="https://x.com/ApnokaCA"
                                    class="btn btn-outline-info rounded-pill d-flex align-items-center justify-content-center gap-2 py-2 hover-lift">
                                    <i class="bi bi-twitter"></i>
                                    <span class="fw-semibold small">Twitter</span>
                                </a>

                                <a href="https://www.linkedin.com/company/apnokaca/"
                                    class="btn btn-outline-primary rounded-pill d-flex align-items-center justify-content-center gap-2 py-2 hover-lift">
                                    <i class="bi bi-linkedin"></i>
                                    <span class="fw-semibold small">LinkedIn</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="p-4 text-center text-white position-relative"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10"
                                    style="background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 100 100">
                                    <circle cx="20" cy="20" r="2" fill="white" />
                                    <circle cx="80" cy="20" r="2" fill="white" />
                                    <circle cx="20" cy="80" r="2" fill="white" />
                                    <circle cx="80" cy="80" r="2" fill="white" /></svg>
                                </div>

                                <div class="position-relative">
                                    <div class="bg-gradient rounded-circle p-4 d-inline-flex align-items-center justify-content-center shadow-lg mb-3 hover-scale"
                                        style="background: linear-gradient(135deg, rgba(255,255,255,0.3), rgba(255,255,255,0.1)); backdrop-filter: blur(10px); transition: transform 0.3s ease;">
                                        <i class="bi bi-envelope-heart-fill fs-2 text-danger"></i>
                                    </div>

                                    <h6 class="fw-bold mb-2">Stay Updated!</h6>
                                    <p class="small opacity-75 mb-0">Get latest tax insights</p>
                                </div>
                            </div>

                            <div class="p-4">
                                <form action="{{ route('subscribe.store') }}" method="POST">
                                    @csrf
                                    <div class="input-group mb-3">
                                        <input type="email" name="email"
                                            class="form-control rounded-start-pill border-2 py-3"
                                            placeholder="Enter your email" required>
                                        <button class="btn btn-primary rounded-end-pill px-4" type="submit">
                                            <i class="bi bi-arrow-right"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">
                                        <i class="bi bi-shield-check me-1"></i>
                                        We respect your privacy. Unsubscribe anytime.
                                    </small>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.like-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const postId = this.dataset.postid;
                    const countSpan = document.getElementById('like-count-' + postId);
                    const button = this;
                    const icon = button.querySelector('.like-icon');

                    button.classList.add('liking');
                    icon.classList.add('bi-heart-fill');
                    icon.classList.remove('bi-heart');

                    // Create heat particles immediately
                    createHeatParticles(button);

                    button.disabled = true;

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
                                // Animate count update
                                countSpan.style.transform = 'scale(1.3)';
                                countSpan.style.color = '#ff6b6b';
                                setTimeout(() => {
                                    countSpan.textContent = data.likes;
                                    countSpan.style.transform = 'scale(1)';
                                    countSpan.style.color = '';
                                }, 150);

                                button.classList.toggle('liked', data.liked === true);

                                if (data.liked) {
                                    showToast('❤️ LIKE!', 'success');
                                    icon.style.animation = 'heartPulse 0.6s ease-in-out';
                                } else {
                                    showToast('❤️ LIKE!', 'success');
                                    icon.classList.remove('bi-heart-fill');
                                    icon.classList.add('bi-heart');
                                    icon.style.animation = '';
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('Something went wrong!', 'error');
                            icon.classList.remove('bi-heart-fill');
                            icon.classList.add('bi-heart');
                        })
                        .finally(() => {
                            setTimeout(() => {
                                button.classList.remove('liking');
                            }, 300);
                            button.disabled = false;
                        });
                });
            });

            document.querySelectorAll('.share-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const postTitle = this.dataset.title;
                    const postUrl = this.dataset.url;
                    const button = this;

                    button.style.transform = 'scale(1.1)';
                    button.style.transition = 'all 0.2s ease';
                    if (navigator.share && navigator.canShare && navigator.canShare({
                            title: postTitle,
                            url: postUrl
                        })) {
                        navigator.share({
                            title: postTitle,
                            url: postUrl
                        }).then(() => {
                            showToast('📤 Shared successfully!', 'success');
                        }).catch((error) => {
                            if (error.name !== 'AbortError') {
                                console.log('Error sharing:', error);
                                fallbackShare(postTitle, postUrl);
                            }
                        });
                    } else {
                        fallbackShare(postTitle, postUrl);
                    }

                    setTimeout(() => {
                        button.style.transform = 'scale(1)';
                    }, 200);
                });
            });

            document.querySelectorAll('[data-view]').forEach(btn => {
                btn.addEventListener('click', function() {
                    const view = this.dataset.view;
                    const container = document.getElementById('articles-container');

                    document.querySelectorAll('[data-view]').forEach(b => b.classList.remove(
                        'active'));
                    this.classList.add('active');

                    if (view === 'list') {
                        container.classList.remove('row');
                        container.classList.add('d-flex', 'flex-column', 'gap-3');
                        container.querySelectorAll('.article-item').forEach(item => {
                            item.classList.remove('col-md-6');
                            item.classList.add('w-100');
                        });
                    } else {
                        container.classList.add('row');
                        container.classList.remove('d-flex', 'flex-column', 'gap-3');
                        container.querySelectorAll('.article-item').forEach(item => {
                            item.classList.add('col-md-6');
                            item.classList.remove('w-100');
                        });
                    }
                });
            });

            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.article-item').forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = `all 0.6s ease ${index * 0.1}s`;
                observer.observe(el);
            });
        });

        function createHeatParticles(button) {
            const rect = button.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const centerY = rect.top + rect.height / 2;

            for (let i = 0; i < 8; i++) {
                const particle = document.createElement('div');
                particle.className = 'heat-particle';
                particle.style.cssText = `
                    position: fixed;
                    left: ${centerX}px;
                    top: ${centerY}px;
                    width: 6px;
                    height: 6px;
                    background: linear-gradient(45deg, #ff6b6b, #ff8e8e);
                    border-radius: 50%;
                    pointer-events: none;
                    z-index: 9999;
                    opacity: 1;
                    box-shadow: 0 0 6px rgba(255, 107, 107, 0.8);
                `;

                const angle = (i * 45) * Math.PI / 180;
                const distance = 40 + Math.random() * 20;
                const endX = centerX + Math.cos(angle) * distance;
                const endY = centerY + Math.sin(angle) * distance;

                document.body.appendChild(particle);

                particle.animate([{
                        left: centerX + 'px',
                        top: centerY + 'px',
                        opacity: 1,
                        transform: 'scale(1)'
                    },
                    {
                        left: endX + 'px',
                        top: endY + 'px',
                        opacity: 0,
                        transform: 'scale(0.3)'
                    }
                ], {
                    duration: 800,
                    easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
                }).onfinish = () => {
                    particle.remove();
                };
            }
        }

        function fallbackShare(title, url) {
            const existingModal = document.querySelector('.share-modal');
            if (existingModal) {
                existingModal.remove();
            }

            const modal = document.createElement('div');
            modal.className = 'modal fade share-modal';
            modal.innerHTML = `
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-share me-2"></i>Share Article
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="d-grid gap-3">
                                <button class="btn btn-primary btn-lg" onclick="shareToFacebook('${url}')">
                                    <i class="bi bi-facebook me-2"></i>Share on Facebook
                                </button>
                                <button class="btn btn-info btn-lg" onclick="shareToTwitter('${encodeURIComponent(title)}', '${url}')">
                                    <i class="bi bi-twitter me-2"></i>Share on Twitter
                                </button>
                                <button class="btn btn-success btn-lg" onclick="shareToWhatsApp('${encodeURIComponent(title)}', '${url}')">
                                    <i class="bi bi-whatsapp me-2"></i>Share on WhatsApp
                                </button>
                                <button class="btn btn-secondary btn-lg" onclick="copyToClipboard('${url}')">
                                    <i class="bi bi-clipboard me-2"></i>Copy Link
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();

            modal.addEventListener('hidden.bs.modal', () => {
                modal.remove();
            });
        }

        function shareToFacebook(url) {
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank',
                'width=600,height=400,scrollbars=yes,resizable=yes');
            showToast('📘 Opening Facebook...', 'info');
            const modal = document.querySelector('.share-modal');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        function shareToTwitter(title, url) {
            window.open(`https://twitter.com/intent/tweet?text=${title}&url=${encodeURIComponent(url)}`, '_blank',
                'width=600,height=400,scrollbars=yes,resizable=yes');
            showToast('🐦 Opening Twitter...', 'info');
            const modal = document.querySelector('.share-modal');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        function shareToWhatsApp(title, url) {
            window.open(`https://wa.me/?text=${title}%20${encodeURIComponent(url)}`, '_blank');
            showToast('💬 Opening WhatsApp...', 'success');
            const modal = document.querySelector('.share-modal');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        }

        function copyToClipboard(url) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    showToast('📋 Link copied to clipboard!', 'success');
                    const modal = document.querySelector('.share-modal');
                    if (modal) {
                        bootstrap.Modal.getInstance(modal).hide();
                    }
                }).catch(() => {
                    fallbackCopyToClipboard(url);
                });
            } else {
                fallbackCopyToClipboard(url);
            }
        }

        function fallbackCopyToClipboard(url) {
            const textArea = document.createElement('textarea');
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                showToast('📋 Link copied to clipboard!', 'success');
                const modal = document.querySelector('.share-modal');
                if (modal) {
                    bootstrap.Modal.getInstance(modal).hide();
                }
            } catch (err) {
                showToast('Failed to copy link', 'error');
            }
            document.body.removeChild(textArea);
        }

        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className =
            `alert alert-${type === 'error' ? 'danger' : type} position-fixed alert-dismissible fade show`;
            toast.style.cssText = `
                top: 20px;
                right: 20px;
                z-index: 10000;
                min-width: 300px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                border: none;
                border-radius: 8px;
            `;
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(toast);

            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 4000);
        }
    </script>

    <style>
        @keyframes heartPulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.3);
            }

            100% {
                transform: scale(1);
            }
        }

        .like-btn {
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .like-btn:hover .like-icon {
            color: #ff6b6b !important;
            transform: scale(1.1);
            transition: all 0.3s ease;
        }

        .like-btn.liking {
            transform: scale(1.2);
            filter: drop-shadow(0 0 12px rgba(255, 107, 107, 0.6));
        }

        .like-btn.liked .like-icon {
            color: #ff6b6b !important;
            filter: drop-shadow(0 0 6px rgba(255, 107, 107, 0.5));
            animation: heartPulse 0.6s ease-in-out;
        }

        .share-btn {
            transition: all 0.3s ease;
        }

        .share-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
            border-color: #0056b3;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }

        .hover-zoom:hover {
            transform: scale(1.1);
        }

        .heat-particle {
            animation: particleFade 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        @keyframes particleFade {
            0% {
                opacity: 1;
                transform: scale(1);
            }

            100% {
                opacity: 0;
                transform: scale(0.3);
            }
        }
    </style>
@endsection
