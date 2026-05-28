<section class="container py-5">
  <div class="row">
      <!-- Budget Highlights -->
      <div class="col-lg-8">
          <div class="d-flex align-items-center mb-4">
              <i class="bi bi-hourglass-split fs-3 text-primary me-3"></i>
              <h3 class="fw-semibold mb-0">Budget Highlights</h3>
          </div>

          <div class="row g-4">
              @foreach (getHighlightedPosts() as $post)
                  <div class="col-md-6">
                      <div class="card border-0 shadow-sm h-100">
                          <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-decoration-none">
                              <img src="{{ Str::startsWith($post->intro_image, 'http')
                                  ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                  : asset('storage/' . $post->intro_image) }}" class="card-img-top rounded-top" alt="Post Image">
                          </a>
                          <div class="card-body">
                              <div class="text-muted small mb-2">
                                  <i class="bi bi-tag"></i> {{ $post->category }} &nbsp;
                                  <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}
                              </div>
                              <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-dark text-decoration-none">
                                  <h5 class="fw-semibold">{{ $post->blog_title }}</h5>
                              </a>
                          </div>
                      </div>
                  </div>
              @endforeach
          </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4 mt-5 mt-lg-0">
          <div class="card text-center p-4 shadow-sm mb-4">
              <img src="{{ asset('storage/img/Kg_Sir.jpg') }}" class="rounded-circle mx-auto mb-3" alt="Author" width="100">
              <h5 class="fw-bold">Krishna Gopal Varshney</h5>
              <p class="text-muted small">Founder & CEO<br>Myitronline Global Services Pvt. Ltd., Delhi</p>
          </div>

          <div class="card p-4 shadow-sm mb-4">
              <h6 class="fw-bold text-center mb-3">Follow Us</h6>
              <div class="d-flex justify-content-around">
                  <a href="https://www.facebook.com/Apnokaca" class="text-primary"><i class="bi bi-facebook fs-3"></i></a>
                  <a href="https://x.com/ApnokaCA" class="text-info"><i class="bi bi-twitter-x fs-3"></i></a>
                  <a href="https://www.instagram.com/apno.ka.ca/" class="text-danger"><i class="bi bi-instagram fs-3"></i></a>
                  <a href="https://www.linkedin.com/company/apnokaca/" class="text-primary"><i class="bi bi-linkedin fs-3"></i></a>
              </div>
          </div>

          <div class="mb-4">
            <a href="https://clarityefiling.com/hire-eca-now"><img src="{{ asset('storage/img/eca.png') }}" alt="Advertisement" class="img-fluid"></a>
          </div>
      </div>
  </div>

  <!-- CTA Section -->
  <div class="my-5 p-4 text-center text-white  rounded shadow-sm">
      {{-- <h4 class="mb-2">Don't Miss Out!</h4>  bg-primary --}}
     <a href="https://clarityefiling.com/itr-filing/form16"><img src="{{ asset('storage/img/banner-apnoka-ca.png') }}" alt="Advertisement" class="img-fluid"></a>
      {{-- <p class="mb-0">Check out our latest insights, guides, and expert tips. Stay informed with ApnokaCA!</p> --}}
  </div>

  <!-- Income Tax Highlights -->
  <div class="row">
      <div class="d-flex align-items-center mb-4">
          <i class="bi bi-hourglass-split fs-3 text-primary me-3"></i>
          <h3 class="fw-semibold mb-0">Income Tax Highlights</h3>
      </div>

      <div class="col-lg-8">
          <div class="row g-4">
              @foreach(budgetPosts() as $post)
                  <div class="col-md-6">
                      <div class="card border-0 shadow-sm h-100">
                          <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-decoration-none">
                              <img src="{{ Str::startsWith($post->intro_image, 'http')
                                  ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                                  : asset('storage/' . $post->intro_image) }}" class="card-img-top rounded-top" alt="Post Image">
                          </a>
                          <div class="card-body text-center">
                              <div class="text-muted small mb-2">
                                  <i class="bi bi-tag"></i> {{ $post->category ?? 'General' }} &nbsp;
                                  <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}
                              </div>
                              <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-dark text-decoration-none">
                                  <h5 class="fw-semibold">{{ $post->blog_title }}</h5>
                              </a>
                          </div>
                      </div>
                  </div>
              @endforeach
          </div>
      </div>

      <!-- Latest Posts Sidebar -->
      <div class="col-lg-4">
          <h5 class="fw-bold border-bottom pb-2 mb-4">Latest Posts</h5>
          @foreach(latestPosts() as $post)
              <div class="d-flex mb-4">
                  <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}">
                      <img src="{{ Str::startsWith($post->intro_image, 'http')
                          ? str_replace('http://localhost/storage/', 'storage/', $post->intro_image)
                          : asset('storage/' . $post->intro_image) }}" class="rounded" width="100" height="100" alt="Thumbnail">
                  </a>
                  <div class="ms-3">
                      <div class="text-muted small mb-1">
                          <i class="bi bi-tag"></i> {{ $post->category }} &nbsp;
                          <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}
                      </div>
                      <h6 class="mb-0">
                          <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="text-dark text-decoration-none">
                              {{ $post->blog_title }}
                          </a>
                      </h6>
                  </div>
              </div>
          @endforeach

          <div class="bg-dark text-white p-4 mb-4">
            <h6 class="text-uppercase">Get Latest Updates</h6>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('subscribe.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Your email address" required>
                </div>
                <button type="submit" class="btn btn-light w-100">Subscribe</button>
            </form>
        </div>
      </div>
  </div>
</section>
<style>
  .card-img-top {
      height: 200px;
      object-fit: cover;
  }

  .pulse-animation {
      animation: pulse 1.5s infinite;
  }

  @keyframes pulse {
      0% { opacity: 1; }
      50% { opacity: 0.5; }
      100% { opacity: 1; }
  }
</style>
