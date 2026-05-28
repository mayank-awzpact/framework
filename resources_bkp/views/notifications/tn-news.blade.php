<div class="trending-section">

    <div class="container pt-2">
        <div class="row g-0">
            <div class="col-12">
                <div class="trending-card">
                    <div class="trending-content">
                        <div class="trending-badge">
                            <span class="badge-icon"><i class="bi bi-fire me-1"></i></span>
                            Trending
                        </div>

                        <div class="trending-slider-container">
                            <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="0"
                                data-arrow="false" data-dots="false" data-items="1">
                                @forelse (latestUpdates()->take(4) as $post)
                                    <a href="{{ url('posts/' . $post->slug) }}" class="trending-news-link">
                                        {{ Str::limit($post->blog_title) }}
                                    </a>
                                @empty
                                    <div class="trending-loading">
                                        Loading trending news...
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="trending-controls d-none d-sm-flex">
                            <button class="trending-control-btn" id="prevBtn" title="Previous">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button class="trending-control-btn" id="nextBtn" title="Next">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                            <div class="trending-counter">
                                <span id="currentSlide">1</span>/<span
                                    id="totalSlides">{{ latestUpdates()->take(4)->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sliderContainer = document.querySelector('.tiny-slider-inner');

            if (!sliderContainer) return;

            let slider;
            let currentIndex = 1;
            const totalSlides = {{ latestUpdates()->take(4)->count() }};

            try {

                slider = tns({
                    container: sliderContainer,
                    items: 1,
                    slideBy: 'page',
                    autoplay: true,
                    autoplayTimeout: 4000,
                    autoplayHoverPause: true,
                    autoplayButtonOutput: false,
                    controls: false,
                    nav: false,
                    gutter: 0,
                    mouseDrag: true,
                    loop: true,
                    speed: 400,
                    easing: 'ease-in-out'
                });

                function updateCounter() {
                    const currentSlideEl = document.getElementById('currentSlide');
                    if (currentSlideEl) {
                        currentSlideEl.textContent = currentIndex;
                    }
                }

                const prevBtn = document.getElementById('prevBtn');
                const nextBtn = document.getElementById('nextBtn');

                if (prevBtn) {
                    prevBtn.addEventListener('click', function() {
                        slider.goTo('prev');
                        currentIndex = currentIndex > 1 ? currentIndex - 1 : totalSlides;
                        updateCounter();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function() {
                        slider.goTo('next');
                        currentIndex = currentIndex < totalSlides ? currentIndex + 1 : 1;
                        updateCounter();
                    });
                }

                slider.events.on('indexChanged', function(info) {
                    currentIndex = info.displayIndex;
                    updateCounter();
                });

                updateCounter();

            } catch (error) {
                console.error('Slider initialization failed:', error);
            }
        });
    </script>
</div>
