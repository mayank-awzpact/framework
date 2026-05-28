@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row g-4">

        <div class="col-lg-8">


            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    @if ($budget->pdf)
                    <div class="mb-4">
                        <a href="{{ asset('storage/' . $budget->pdf) }}"
                           target="_blank"
                           class="btn btn-danger d-inline-flex align-items-center">
                            <i class="bi bi-file-earmark-pdf me-2"></i> View PDF Document
                        </a>
                    </div>
                    @endif

                    <div class="mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2">
                            <i class="bi bi-folder2 me-1"></i> Budget Amendment
                        </span>
                    </div>

                    <h1 class="fw-bold text-dark mb-3 display-6">
                        {{ $budget->title }}
                    </h1>

                    <div class="bg-light border-start border-3 border-primary p-3 rounded mb-4">
                        <h2 class="h5 fw-semibold text-dark mb-0">
                            <i class="bi bi-quote me-2 text-primary"></i>
                            {{ $budget->heading }}
                        </h2>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 text mb-4 pb-3 border-bottom">
                        <span class="d-flex align-items-center">
                            <i class="bi bi-calendar3 me-2"></i>
                            Published: {{ \Carbon\Carbon::parse($budget->created_at)->format('F d, Y') }}
                        </span>
                    </div>

                    <div class="article-content">
                        <div class="prose">
                            {!! $budget->description !!}
                        </div>
                    </div>

                </div>
            </div>


        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-search me-2 text-primary"></i>Search
                    </h5>
                </div>
                <div class="card-body">
                    <form action="#" method="GET">
                        <div class="input-group input-group-lg">
                            <input type="text"
                                   class="form-control border-end-0"
                                   placeholder="Search budget amendments..."
                                   aria-label="Search">
                            <button class="btn btn-primary px-4" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4 bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-envelope-paper display-6"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Get Daily Updates</h5>
                        <p class="mb-3 opacity-75">Never miss important budget changes</p>
                    </div>

                    <form action="{{ route('subscribe.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-0">
                                    <i class="bi bi-envelope text-primary"></i>
                                </span>
                                <input type="email"
                                       name="email"
                                       class="form-control border-0"
                                       placeholder="Your email address"
                                       required
                                       aria-label="Email address">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-light text-primary w-100 fw-bold">
                            <i class="bi bi-bell me-2"></i>Subscribe Now
                        </button>
                    </form>

                    <div class="mt-3 text-center">
                        <small class="opacity-75">
                            <i class="bi bi-shield-check me-1"></i>
                            We respect your privacy. Unsubscribe anytime.
                        </small>
                    </div>
                </div>
            </div>

            @php
                $smallPosts = getSmallPosts(3);
            @endphp

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Latest Posts
                    </h5>
                </div>
                <div class="card-body">
                    @if(count($smallPosts) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($smallPosts as $index => $post)
                                <a href="{{ url('posts/'.$post->slug) }}"
                                   class="list-group-item list-group-item-action border-0 px-0 py-3">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                                  style="width: 36px; height: 36px;">
                                                <i class="bi bi-file-text"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold text-dark">{{$post->blog_title }}</h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                                @if(!$loop->last)
                                    <hr class="my-1">
                                @endif
                            @endforeach
                        </div>

                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-journal-text text-muted display-6 mb-3"></i>
                            <p class="text-muted mb-0">No posts available</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-0">
                    <img src="{{ asset('img/budget_update.jpeg') }}"
                         alt="Budget Update"
                         class="img-fluid w-100">
                    <div class="p-3">
                        <h6 class="fw-bold mb-2">Budget Insights & Analysis</h6>
                        <p class="text mb-0">
                            Stay informed with the latest budget amendments and financial updates from our team.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .prose {
        font-size: 1.125rem;
        line-height: 1.8;
        color: #374151;
    }

    .prose h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-top: 2rem;
        margin-bottom: 1rem;
        color: #1e40af;
    }

    .prose h3 {
        font-size: 1.25rem;
        font-weight: 600;

        color: #1e40af;
    }

    .prose p {
        margin-bottom: 1.5rem;
    }

    .prose ul, .prose ol {
        margin-bottom: 1.5rem;
        padding-left: 1.5rem;
    }

    .prose li {
        margin-bottom: 0.5rem;
    }

    .prose strong {
        font-weight: 600;
        color: #1f2937;
    }

    .prose table {
        width: 100%;
        margin-bottom: 1.5rem;
        border-collapse: collapse;
    }

    .prose table th {
        background-color: #f8fafc;
        font-weight: 600;
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
    }

    .prose table td {
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    }

    .hover-lift {
        transition: transform 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
