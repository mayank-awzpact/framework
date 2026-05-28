<div class="container-fluid py-5" style="background-color: var(--background);">
    <div class="container">

        <section class="mb-5">
            <div class="section-header d-flex justify-content-between align-items-center">
                <h2 class="section-title">INCOME TAX</h2>
                <a href="/income-tax" class="view-all-btn">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach (incomePosts(3) as $post)
                    <div class="col-lg-4 col-md-6">
                        <div class="card blog-card h-100">
                            <div class="position-relative">
                                <a href="{{ url('posts/' . $post->slug) }}">
                                    <img src="{{ Str::startsWith($post->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                        : asset('storage/' . $post->intro_image) }}"
                                        class="card-img-top" alt="{{ $post->blog_title }}">
                                </a>
                                <span class="category-tag position-absolute bg-success">
                                    {{ $post->categoryRelation->name ?? '' }}

                                </span>

                            </div>
                            <div class="card-body">
                                <h5 class="blog-title">
                                    <a href="{{ url('posts/' . $post->slug) }}">
                                        {{ $post->blog_title }}
                                    </a>
                                </h5>
                                <div class="blog-meta">
                                    <span class="author"><i class="bi bi-eye"></i>
                                        {{ number_format($post->view_count ?? 0) }}</span> •
                                    <span class="date"><i
                                            class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</span>
                                </div>
                                <p class="blog-excerpt">
                                    {{ Str::limit(strip_tags($post->synopsis), 120, '...') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>


        <hr class="section-divider">

        @include('home.itrfile')


        <hr class="section-divider">

        <section class="mb-5">
            <div class="section-header d-flex justify-content-between align-items-center">
                <h2 class="section-title">GST</h2>
                <a href="/gst" class="view-all-btn">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach (gstPosts(3) as $post)
                    <div class="col-lg-4 col-md-6">
                        <div class="card blog-card h-100">
                            <div class="position-relative">
                                <a href="{{ url('posts/' . $post->slug) }}">
                                    <img src="{{ Str::startsWith($post->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                        : asset('storage/' . $post->intro_image) }}"
                                        class="card-img-top" alt="{{ $post->blog_title }}">
                                </a>
                                <span class="category-tag position-absolute bg-danger text-white px-2 py-1 rounded">
                                    {{ $post->categoryRelation->name ?? '' }}

                                </span>
                            </div>
                            <div class="card-body">
                                <h5 class="blog-title">
                                    <a href="{{ url('posts/' . $post->slug) }}">
                                        {{ $post->blog_title }}
                                    </a>
                                </h5>
                                <div class="blog-meta">
                                    <span class="author"><i class="bi bi-eye"></i>
                                        {{ number_format($post->view_count ?? 0) }}</span> •
                                    <span class="date"><i
                                            class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</span>
                                </div>
                                <p class="blog-excerpt">
                                    {{ Str::limit(strip_tags($post->synopsis), 120, '...') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>


        <hr class="section-divider">

        <section class="mb-5">
            <div class="section-header d-flex justify-content-between align-items-center">
                <h2 class="section-title">Budget</h2>
                <a href="/budget" class="view-all-btn">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-6 col-md-6">
                    @php
                        $budgetPosts = budgetPosts();
                        $featuredPost = $budgetPosts->first();
                        // dd($featuredPost);
                    @endphp

                    @if ($featuredPost)
                        <div class="card blog-card h-100 featured-card">
                            <div class="position-relative">

                                <img src="{{ Str::startsWith($featuredPost->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $featuredPost->intro_image)
                                        : asset('storage/' . $featuredPost->intro_image) }}" class="card-img-top"
                                    alt="{{ $featuredPost->blog_title }}">
                                <span class="category-tag position-absolute"
                                    style="background-color: #16a34a;">{{ $featuredPost->categoryRelation->name ?? ''  }}</span>
                                <span class="featured-badge position-absolute">Featured</span>
                            </div>
                            <div class="card-body">
                                <h5 class="blog-title">
                                    <a href="{{ 'posts/' . $featuredPost->slug }}">
                                        {{ $featuredPost->blog_title }}
                                    </a>

                                </h5>
                                <div class="blog-meta">
                                    <span class="date"><i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($featuredPost->published_at)->format('M d, Y') }}</span>
                                    • <span class="views"><i class="bi bi-eye"></i> {{ $featuredPost->view_count }}
                                        Views</span>
                                </div>
                                <p class="blog-excerpt " style="font-size:1.2rem !important">
                                    {{ $featuredPost->synopsis }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="row g-3">
                        @foreach ($budgetPosts->skip(1) as $post)
                            <div class="col-12">
                                <div class="card blog-card h-100">
                                    <div class="position-relative">
                                        <img src="{{ Str::startsWith($post->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                        : asset('storage/' . $post->intro_image) }}" class="card-img-top"
                                            alt="{{ $post->blog_title }}" style="height: 180px; object-fit: fill;">
                                        <span class="category-tag position-absolute"
                                            style="background-color: #16a34a;">{{ $post->categoryRelation->name ?? '' }}
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="blog-title">
                                            <a href="{{ url('posts/' . $post->slug) }}">
                                                {{ $post->blog_title }}
                                            </a>
                                        </h6>
                                        <div class="blog-meta">
                                            <span class="date"><i class="bi bi-calendar-event me-1"></i>
                                                {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</span>
                                            • <span class="views"><i class="bi bi-eye"></i> {{ $post->view_count }}
                                                Views</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>


        <hr class="section-divider">

        <section class="mb-5">
            <div class="section-header d-flex justify-content-between align-items-center">
                <h2 class="section-title">Finance</h2>
                <a href="/finance" class="view-all-btn">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                <div class="col-lg-6 col-md-6">
                    @php
                        $financePosts = financePosts();
                        $featuredPost = $financePosts->first();
                    @endphp

                    @if ($featuredPost)
                        <div class="card blog-card h-100 featured-card">
                            <div class="position-relative">
                                <img src="{{ Str::startsWith($featuredPost->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $featuredPost->intro_image)
                                        : asset('storage/' . $featuredPost->intro_image) }}" class="card-img-top"
                                    alt="{{ $featuredPost->blog_title }}">
                                <span class="category-tag position-absolute"
                                    style="background-color: #10b981;">{{ $featuredPost->categoryRelation->name ?? '' }}</span>
                                <span class="featured-badge position-absolute">Featured</span>
                            </div>
                            <div class="card-body">
                                <h5 class="blog-title">
                                    <a href="{{ url('posts/' . $featuredPost->slug) }}">
                                        {{ $featuredPost->blog_title }}
                                    </a>
                                </h5>
                                <div class="blog-meta">
                                    <span class="date"><i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($featuredPost->published_at)->format('M d, Y') }}</span>
                                    • <span class="views"><i class="bi bi-eye"></i> {{ $featuredPost->view_count }}
                                        Views</span>
                                </div>
                                <p class="blog-excerpt" style="font-size:1.2rem !important">
                                    {{ $featuredPost->synopsis }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="row g-3">
                        @foreach ($financePosts->skip(1) as $post)
                            <div class="col-12">
                                <div class="card blog-card h-100">
                                    <div class="position-relative">
                                        <img src="{{ Str::startsWith($post->intro_image, 'http')
                                        ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                        : asset('storage/' . $post->intro_image) }}" class="card-img-top"
                                            alt="{{ $post->blog_title }}" style="height: 180px; object-fit: fill;">
                                        <span class="category-tag position-absolute"
                                            style="background-color: #10b981;">{{ $post->categoryRelation->name ?? '' }}
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="blog-title">
                                            <a href="{{ 'posts/' . $post->slug }}">
                                                {{ $post->blog_title }}
                                            </a>
                                        </h6>
                                        <div class="blog-meta">
                                            <span class="date"><i class="bi bi-calendar-event me-1"></i>
                                                {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</span>
                                            • <span class="views"><i class="bi bi-eye"></i> {{ $post->view_count }}
                                                Views</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>


    </div>
</div>
