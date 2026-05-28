@php
if (!function_exists('getCategoryBadgeColor')) {
    function getCategoryBadgeColor($category) {
        $colors = [
            'Gst' => 'danger',
            'Income tax' => 'success',
            'Pan & Aadhaar News' => 'warning',
            'Budget' => 'info',
            'Finance' => 'success',
            'Notice' => 'secondary',
            'Compliance' => 'primary',
            'RBI' => 'danger',
            'Stock Market' => 'danger',
            'Technology' => 'primary',
            'Health' => 'info',
        ];
        return $colors[$category] ?? 'secondary';
    }
}
@endphp

<div class="container">
    <div class="uael-post__body">
        <div class="uael-post-image-left uael-post-grid uael-posts uael-post_structure-featured uael-featured_post_structure-">
            @php
                $latestPost = getLatestPosts(1)->first();
                // dd($latestPost);
            @endphp

            @if ($latestPost)
                <div class="uael-post-wrapper image-ratio-set uael-post-wrapper-featured stock-market">
                    <div class="uael-post__bg-wrap">
                        <div class="uael-post__inner-wrap">
                            <div class="uael-post__thumbnail">

                                <a target="_self" href="{{ url('posts/' . $latestPost->slug) }}"
                                    style="background-image: url('{{ asset('storage/' . $latestPost->intro_image) }}'); "></a>
                            </div>

                            <div class="uael-post__content-wrap">
                                <div class="uael-post__terms-wrap">
                                    <span class="uael-post__terms">
                                        <a href="#" class="uael-listing__terms-link badge bg-{{ getCategoryBadgeColor($latestPost->category_name) }}">
                                            {{ $latestPost->category_name }}
                                        </a>
                                    </span>
                                </div>
                                <h5 class="uael-post__title">
                                    <a href="{{ url('posts/' . $latestPost->slug) }}" target="_self">
                                        {{ $latestPost->blog_title }}
                                    </a>
                                </h5>

                                <div class="uael-post__meta-data">
                                    <span class="uael-post__author">
                                        <i class="bi bi-person-circle"></i> Krishna Gopal Varshney
                                    </span>
                                    <span class="uael-post__date"><i
                                            class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($latestPost->published_at)->format('M d, Y') }}</span>
                                    <span class="post-views"><i class="bi bi-eye"></i>
                                        {{ number_format($latestPost->view ?? 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <hr>
            <div class="uael-post-grid__inner uael-post__columns-1 uael-post__columns-tablet-1 uael-post__columns-mobile-1">

                @php
                    $smallPosts = getSmallPosts(3);
                @endphp

                @foreach ($smallPosts as $post)
                    <div class="uael-post-wrapper technology">
                        <div class="uael-post__bg-wrap">
                            <div class="uael-post__inner-wrap">
                                <div class="uael-post__thumbnail">
                                    <a target="_self" href="#"
                                        title="Want a Career in Technology? Make This Your Secret Weapon"
                                        style="background-image: url('{{ asset('storage/' . $post->intro_image) }}');"></a>
                                </div>

                                <div class="uael-post__content-wrap">
                                    <div class="uael-post__terms-wrap">
                                        <span class="uael-post__terms">
                                            {{-- Added Bootstrap badge with dynamic color --}}
                                            <a href="#" class="uael-listing__terms-link badge bg-{{ getCategoryBadgeColor($post->category_name) }}">
                                                {{ $post->category_name }}
                                            </a>
                                        </span>
                                    </div>
                                    <h5 class="uael-post__title">
                                        <a href="{{ url('posts/' . $post->slug) }}"
                                            target="_self">
                                            {{ $post->blog_title }}
                                        </a>
                                    </h5>
                                    <div class="uael-post__meta-data">
                                        <span class="uael-post__date"><i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</span>
                                        <span class="post-views"><i class="bi bi-eye"></i>
                                            {{ number_format($post->view ?? 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
