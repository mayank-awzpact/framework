@extends('layouts.app')
@section('content')
<section class="position-relative pt-4">
    <section class="pt-4">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bg-warning bg-opacity-10 text-center rounded-3 p-4">
                        <h1 class="text-warning">Pan & Aadhaar News</h1>
                        <p class="mb-4 text-justify fs-5">
                            <b>The recent news surrounding PAN (Permanent Account Number) and Aadhaar cards involves updates, regulations, or developments related to their linkage, authentication, or utilization in financial transactions and identity verification. These updates may include changes in deadlines, compliance requirements, or security measures concerning PAN and Aadhaar cards as mandated by government entities.</b>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">
          <div class="col-lg-8">
            <div class="row g-4">
                @foreach ($pan as $p)
                <div class="col-md-6">
                  <div class="card h-100 border-0 shadow-sm card-hover">
                    <a href="{{ url('posts/' . $p->slug . '/' . encrypt($p->id)) }}" class="text-decoration-none">
                      <img 
                        src="{{ Str::startsWith($p->image, 'http') ? str_replace('http://localhost/storage/', 'storage/', $p->intro_image) : asset('storage/' . $p->intro_image) }}" 
                        class="card-img-top img-fluid" 
                        alt="{{ $p->blog_title }}" 
                        style="height: 250px; object-fit: cover;">
                    </a>
                    <div class="card-body d-flex flex-column">
                      <ul class="list-inline mb-2 small text-muted">
                        <li class="list-inline-item">
                          <i class="bi bi-folder2-open me-1"></i> {{ $p->category ?? 'General' }}
                        </li>
                        <li class="list-inline-item">
                          <i class="bi bi-calendar-event me-1"></i>
                          {{ \Carbon\Carbon::parse($p->published_at)->format('M d, Y') }}
                        </li>
                        <li class="list-inline-item">
                          <i class="bi bi-clock me-1"></i> 5 Mins Read
                        </li>
                      </ul>
                      <h6 class="fw-bold mb-3 text-truncate-2" title="{{ $p->blog_title }}">
                        <a href="{{ url('posts/' . $p->slug . '/' . encrypt($p->id)) }}" class="text-dark">
                          {{ $p->blog_title }}
                        </a>
                      </h6>
                      <div class="mt-auto d-flex justify-content-between align-items-center text-muted small">
                        <button class="btn btn-link p-0 d-flex align-items-center like-btn" data-postid="{{ $p->id }}" aria-label="Like post {{ $p->blog_title }}">
                            <i class="bi bi-heart me-1 fs-5 like-icon"></i>
                            <span class="like-count" id="like-count-{{ $p->id }}">
                                {{ optional(DB::table('like_blog_myitr')->where('post_id', $p->id)->first())->like ?? 0 }}
                            </span>
                        </button>
                        <span><i class="bi bi-eye me-1 fs-5"></i> {{ $p->view }}</span>
                        <a href="{{ url('posts/' . $p->slug . '/' . encrypt($p->id)) }}" class="text-decoration-none">Read More</a>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
            </div>
          </div>
      
          <div class="col-lg-4">
            <div class="mb-4 p-3 bg-light rounded shadow-sm">
              <h5 class="fw-bold">ABOUT ME</h5>
              <hr class="mb-3">
              <img src="{{ asset('storage/img/Kg_Sir.jpg') }}" class="img-fluid rounded mb-3" alt="Author">
              <h6 class="text-center">Krishna Gopal Varshney</h6>
              <p class="text-muted text-center fst-italic mb-3">Founder & CEO | Myitronline Global Services Pvt. Ltd. | Delhi</p>
              <p class="small text-justify">
                MyITROnline Global Services Private Limited, based in Delhi, is a committed and accomplished expert in providing comprehensive tax filing solutions and essential services for business and professional establishments. With a relentless focus on client success, he ensures seamless support tailored to meet diverse needs. Partner with us to experience exceptional service and drive your success forward. Visit our website for the latest updates on business trends and information technology.
              </p>
            </div>
      
            <div class="p-3 bg-light rounded shadow-sm">
              <h6 class="fw-bold">FOLLOW ME ON</h6>
              <hr class="mb-3">
              <div class="d-flex gap-2 justify-content-center">
                <a href="https://www.facebook.com/Apnokaca" class="btn btn-primary btn-sm flex-fill d-flex align-items-center justify-content-center gap-2">
                  <i class="bi bi-facebook"></i> LIKE ME ON
                </a>
                <a href="https://www.instagram.com/apno.ka.ca/">
                <button class="btn btn-primary btn-sm flex-fill d-flex align-items-center justify-content-center gap-2" >
                  <i class="bi bi-instagram"></i> FOLLOWERS
                </button>
              </a>
              </div>
            </div>
          </div>
        </div>
      </div>
</section>

<style>
    /* Card hover effect */
    .card-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    /* Text truncate for 2 lines */
    .text-truncate-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;  
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* Like icon active state */
    .liked .like-icon {
      color: #e0245e;
      transition: color 0.3s ease;
    }

    /* Button reset */
    .btn-link {
      text-decoration: none;
      color: inherit;
    }
    .btn-link:hover {
      color: #e0245e;
      text-decoration: none;
    }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.like-btn').forEach(function(btn) {
          btn.addEventListener('click', function(e) {
              e.preventDefault();

              const postId = this.dataset.postid;
              const likeCountSpan = document.getElementById('like-count-' + postId);
              const btnEl = this;

              btnEl.disabled = true; // Disable button while loading

              fetch("{{ route('post.like') }}", {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': '{{ csrf_token() }}'
                  },
                  body: JSON.stringify({ post_id: postId })
              })
              .then(response => response.json())
              .then(data => {
                  if(data.likes !== undefined){
                      likeCountSpan.textContent = data.likes;
                      // Toggle liked state
                      btnEl.classList.toggle('liked', data.liked === true);
                  }
              })
              .catch(err => console.error('Error:', err))
              .finally(() => {
                  btnEl.disabled = false;
              });
          });
      });
  });
</script>

@endsection
