@extends('backend.app')

@section('content')
<div class="container py-4">

    <div class="row g-4 mb-4">
        @php
            $cards = [
                // ['label' => 'Pageviews', 'value' => '134K', 'icon' => 'bi-eye-fill', 'color' => 'success'],
                ['label' => 'Posts', 'value' => getPostCount(), 'icon' => 'bi-journal-text', 'color' => 'primary'],
                ['label' => 'Category', 'value' => getCategoryCount(), 'icon' => 'bi-bookmark-plus', 'color' => 'danger'],
                ['label' => 'Tags', 'value' => getTagCount(), 'icon' => 'bi-tag', 'color' => 'info'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm border-0 bg-light p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="fs-3 bg-{{ $card['color'] }} bg-opacity-25 rounded-circle text-{{ $card['color'] }} p-3 me-3">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">{{ $card['value'] }}</h4>
                        <p class="mb-0 text-muted">{{ $card['label'] }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>


    <div class="row g-4">

        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100">
                <h5 class="fw-bold mb-3">Latest Posts</h5>
                <div class="list-group list-group-flush">
                    @foreach (getLatestFourPosts() as $post)
                        <a href="" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
                            <img src="{{ Str::startsWith($post->intro_image, 'http')
                                ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                : asset('storage/' . $post->intro_image) }}"
                                alt="{{ $post->blog_title }}"
                                class="rounded shadow-sm object-fit-cover" width="70" height="70">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-semibold text-truncate">{{ $post->blog_title }}</h6>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}</small>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('post.index') }}" class="btn btn-outline-primary btn-sm">View All Posts</a>
                </div>
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-4 h-100">
                <h5 class="fw-bold mb-3">Recent Comments</h5>
                <div class="list-group list-group-flush">
                    @foreach (getLatestFourComment() as $comment)
                        @php
                            $nameParts = explode(' ', $comment->name);
                            $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                        @endphp
                        <div class="list-group-item d-flex align-items-start gap-3 py-3">
                            <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center shadow-sm" 
                                 style="width: 45px; height: 45px; font-weight: bold; font-size: 16px;">
                                {{ $initials }}
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-1 text-muted text-truncate" title="{{ $comment->comment }}">{{ Str::limit($comment->comment, 70) }}</p>
                                <small class="text-dark fw-semibold">by {{ $comment->name }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
