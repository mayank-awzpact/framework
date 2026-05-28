@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">

        <div class="col-lg-8">

            <h4 class="mb-3">
                <i class="bi bi-journal-text"></i> Budget Amendment
            </h4>

            @forelse($budgets as $budget)
                <div class="mb-4 pb-3 border-bottom">

                    <h5 class="text-primary">
                        <a href="{{ route('budget.show', $budget->slug) }}"
                           class="text-decoration-none text-primary">
                            {{ $budget->title }}
                        </a>
                    </h5>

                    <p class="mb-2">
                        <strong>Budget :</strong>
                        {{ $budget->heading }}
                    </p>

                    <div class="text-black small d-flex gap-4">
                        <span>
                            <i class="bi bi-calendar3"></i>
                            {{ \Carbon\Carbon::parse($budget->created_at)->format('F d, Y') }}
                        </span>

                        @if($budget->pdf)
                            <span>
                                <i class="bi bi-file-earmark-pdf"></i>
                                <a href="{{ asset('storage/'.$budget->pdf) }}"
                                   target="_blank"
                                   class="text-decoration-none">
                                    View PDF
                                </a>
                            </span>
                        @endif
                    </div>

                </div>
            @empty
                <div class="alert alert-warning">
                    No budget updates available.
                </div>
            @endforelse

            @if($budgets->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $budgets->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>

        <div class="col-lg-4">

            <div class="mb-4">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search">
                    <button class="btn btn-info text-white">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-body text-center">

                    <i class="bi bi-send fs-3 text-primary mb-2"></i>
                    <h6 class="fw-bold">Subscribe to Our Daily News Updates</h6>

                    <form action="{{ route('subscribe.store') }}" method="POST" class="mt-3">
                        @csrf

                        <input type="email"
                               name="email"
                               class="form-control mb-2"
                               placeholder="Enter your email address"
                               required>

                        <button type="submit" class="btn btn-primary w-100">
                            Subscribe
                        </button>
                    </form>

                    <small class="text-black d-block mt-2">
                        <i class="bi bi-shield-check me-1"></i>
                        We respect your privacy. Unsubscribe anytime.
                    </small>

                </div>
            </div>

            @php
                $smallPosts = getSmallPosts(3);
            @endphp

            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Latest Posts</h6>

                    @if(isset($smallPosts[0]))
                        <div class="mb-2">
                            <a href="{{ url('posts/'.$smallPosts[0]->slug) }}"
                               class="text-decoration-none">
                                {{ $smallPosts[0]->blog_title }}
                            </a>
                        </div>
                    @endif

                    @if(isset($smallPosts[1]))
                        <div class="mb-2">
                            <a href="{{ url('posts/'.$smallPosts[1]->slug) }}"
                               class="text-decoration-none">
                                {{ $smallPosts[1]->blog_title }}
                            </a>
                        </div>
                    @endif

                    @if(isset($smallPosts[2]))
                        <div class="mb-2">
                            <a href="{{ url('posts/'.$smallPosts[2]->slug) }}"
                               class="text-decoration-none">
                                {{ $smallPosts[2]->blog_title }}
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>

    </div>
</div>
@endsection
