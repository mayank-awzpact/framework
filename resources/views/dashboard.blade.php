@extends('backend.app')
@section('content')


    <div class="dashboard-container">
        <div class="container py-4">
            @php
                $cards = [
                    [
                        'label' => 'Views',
                        'value' => getBlogTotalViews(),
                        'icon' => 'bi-eye',
                        'color' => 'success',
                    ],
                    [
                        'label' => 'Posts',
                        'value' => getPostCount(),
                        'icon' => 'bi-file-earmark-text-fill',
                        'color' => 'primary',
                    ],
                    [
                        'label' => 'Likes',
                        'value' => getTotalBlogLikes(),
                        'icon' => 'bi-suit-heart-fill',
                        'color' => 'danger',
                    ],
                    [
                        'label' => 'Subscribers',
                        'value' => getSubscriberCount(),
                        'icon' => 'bi-envelope-paper-heart-fill',
                        'color' => 'warning',
                    ],
                ];
            @endphp

            <div class="row g-4 mb-5">
                @foreach ($cards as $card)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card stats-card {{ $card['color'] }} text-center p-4">
                            <div class="icon-container {{ $card['color'] }}">
                                <i class="bi {{ $card['icon'] }} text-white" style="font-size: 2rem;"></i>
                            </div>
                            <div class="stats-value">
                                {{ is_numeric($card['value']) ? number_format($card['value']) : $card['value'] }}
                            </div>
                            <div class="stats-label">{{ $card['label'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            @php
                use Illuminate\Support\Carbon;
                $notices = [];
                $postCount = getTodayPostCount();
                if ($postCount > 0) {
                    $notices[] = [
                        'icon' => 'bi bi-pencil-square',
                        'color' => 'success',
                        'title' => "$postCount New Post" . ($postCount > 1 ? 's' : ''),
                        'desc' => 'Published today.',
                        'time' => Carbon::now()->diffForHumans(),
                    ];
                }
                $subscriberCount = getTodaySubscriberCount();
                if ($subscriberCount > 0) {
                    $notices[] = [
                        'icon' => 'bi bi-envelope-paper-heart-fill',
                        'color' => 'warning',
                        'title' => "$subscriberCount New Subscriber" . ($subscriberCount > 1 ? 's' : ''),
                        'desc' => 'Signed up today.',
                        'time' => Carbon::now()->diffForHumans(),
                    ];
                }
                $commentCount = getTodayCommentCount();
                if ($commentCount > 0) {
                    $notices[] = [
                        'icon' => 'bi bi-chat-dots-fill',
                        'color' => 'primary',
                        'title' => "$commentCount New Comment" . ($commentCount > 1 ? 's' : ''),
                        'desc' => 'Posted on articles today.',
                        'time' => Carbon::now()->diffForHumans(),
                    ];
                }
                $likeCount = getTodayLikeCount();
                if ($likeCount > 0) {
                    $notices[] = [
                        'icon' => 'bi bi-heart-fill',
                        'color' => 'danger',
                        'title' => "$likeCount New Like" . ($likeCount > 1 ? 's' : ''),
                        'desc' => 'Likes received today.',
                        'time' => Carbon::now()->diffForHumans(),
                    ];
                }
            @endphp

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <div class="notice-board">
                        <div class="notice-header">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="bi bi-bell-fill me-2"></i>
                                Activity Dashboard
                            </h5>
                        </div>
                        <div class="p-4 custom-scrollbar" style="max-height: 400px; overflow-y: auto;">
                            @forelse ($notices as $notice)
                                <div class="notice-item {{ $notice['color'] }}">
                                    <div class="d-flex align-items-start">
                                        <div class="notice-icon {{ $notice['color'] }} me-3">
                                            <i class="{{ $notice['icon'] }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1 text-dark">{{ $notice['title'] }}</h6>
                                            <p class="text-muted mb-0 small">{{ $notice['desc'] }}</p>
                                            <small class="text-primary fw-semibold">{{ $notice['time'] }}</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                                    <p class="text-muted fs-5">No new activity today</p>
                                    <small class="text-muted">Check back later for updates</small>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                @php
                    $postCounts = getCategoryWisePostCounts();
                    $labels = ['Income tax', 'Compliance', 'Notice', 'Gst'];
                    $series = [];
                    foreach ($labels as $label) {
                        $series[] = $postCounts[$label] ?? 0;
                    }
                @endphp

                <div class="col-md-6">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h5 class="mb-0 d-flex align-items-center justify-content-between">
                                <span><i class="bi bi-pie-chart-fill me-2"></i>Posts Analytics</span>
                                <a href="#" class="btn btn-sm btn-light text-dark rounded-pill">View Details</a>
                            </h5>
                        </div>
                        <div class="p-4">
                            <div id="apexChartTrafficSources" style="height: 300px;"></div>
                            <div class="row text-center mt-4">
                                @foreach ($labels as $index => $label)
                                    @php
                                        $colors = ['text-primary', 'text-success', 'text-danger', 'text-warning'];
                                        $bgColors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning'];
                                    @endphp
                                    <div class="col-6 col-md-3 mb-2">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="rounded-circle {{ $bgColors[$index] ?? 'bg-muted' }} me-2"
                                                style="width: 12px; height: 12px;"></div>
                                            <small class="fw-semibold">{{ $label }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="content-card">
                        <div class="content-header">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="bi bi-newspaper me-2"></i>Latest Posts
                            </h5>
                        </div>
                        <div class="custom-scrollbar" style="max-height: 500px; overflow-y: auto;">
                            @foreach (getLatestFourPosts() as $post)
                                <div class="post-item">
                                    <a href="#" class="text-decoration-none">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ Str::startsWith($post->image, 'httpost') ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image) : asset('storage/' . $post->intro_image) }}"
                                                alt="{{ $post->blog_title }}" class="post-image">
                                            <div class="flex-grow-1">
                                                <h6 class="post-title mb-1">{{ $post->blog_title }}</h6>
                                                <div class="post-date">
                                                    <i class="bi bi-calendar3 me-1"></i>
                                                    {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-3 text-center border-top">
                            <a href="{{ route('post.index') }}" class="btn btn-gradient btn-sm">
                                <i class="bi bi-arrow-right me-1"></i>View All Posts
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="content-card">
                        <div class="comment-header">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="bi bi-chat-dots-fill me-2"></i>Recent Comments
                            </h5>
                        </div>
                        <div class="custom-scrollbar" style="max-height: 500px; overflow-y: auto;">
                            @foreach (getLatestFourComment() as $comment)
                                @php
                                    $imageSrc = Str::startsWith($comment->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $comment->intro_image)
                                        : asset('storage/' . $comment->intro_image);
                                @endphp
                                <div class="comment-item">
                                    <div class="d-flex align-items-start gap-3">
                                        <img src="{{ $imageSrc }}" alt="{{$comment->post->blog_title}}" class="post-image"
                                            onerror="this.onerror=null;this.src='{{ asset('storage/blog/default.jpg') }}';">
                                        <div class="flex-grow-1">
                                            {{-- {{ $comment->post->blog_title }} --}}

                                            <h6 class="post-title mb-2">{{ Str::limit($comment->post->blog_title, 50) }}</h6>
                                            <p class="comment-text mb-2">{{ Str::limit($comment->comment, 80) }}</p>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="comment-author">
                                                    <i class="bi bi-person-fill me-1"></i>{{ $comment->name }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-3 text-center border-top">
                            <a href="{{ route('comment.index') }}" class="btn btn-gradient btn-sm">
                                <i class="bi bi-arrow-right me-1"></i>View All Comments
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var options = {
                chart: {
                    type: 'donut',
                    height: 300,
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800,
                        animateGradually: {
                            enabled: true,
                            delay: 150
                        },
                        dynamicAnimation: {
                            enabled: true,
                            speed: 350
                        }
                    }
                },
                series: {!! json_encode($series) !!},
                labels: {!! json_encode($labels) !!},
                colors: ['#667eea', '#11998e', '#ff416c', '#f093fb'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    showAlways: true,
                                    label: 'Total Posts',
                                    fontSize: '16px',
                                    fontWeight: 600,
                                    color: '#373d3f',
                                    formatter: function(w) {
                                        return w.globals.seriesTotals.reduce((a, b) => {
                                            return a + b
                                        }, 0)
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        return opts.w.config.series[opts.seriesIndex]
                    },
                    style: {
                        fontSize: '14px',
                        fontWeight: 'bold',
                        colors: ['#fff']
                    }
                },
                legend: {
                    show: false
                },
                tooltip: {
                    enabled: true,
                    theme: 'dark',
                    style: {
                        fontSize: '14px'
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 250
                        }
                    }
                }]
            };

            var chart = new ApexCharts(document.querySelector("#apexChartTrafficSources"), options);
            chart.render();

            const statsCards = document.querySelectorAll('.stats-card');
            statsCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
@endsection
