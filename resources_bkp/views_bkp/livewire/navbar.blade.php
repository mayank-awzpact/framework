<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Apno Ka CA</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .top-bar { font-size: 14px; }
    .top-bar .subscribe { font-weight: 500; }
    .top-bar .social-stats span { margin-left: 1.5rem; }

    .middle-bar h1 {
      font-family: serif;
      font-weight: bold;
      margin: 0;
      line-height: 1;
    }
    .middle-bar small { display: block; font-size: 0.8rem; }

    .main-nav .nav-link {
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    .font-resize-btns button {
      width: 2.5rem;
    }

    .search-modal {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding-top: 100px;
      z-index: 1050;
      opacity: 0; visibility: hidden;
      transition: all 0.3s ease;
    }
    .search-modal.active {
      opacity: 1; visibility: visible;
    }
    .search-modal-content {
      background: #fff;
      padding: 20px;
      border-radius: 5px;
      width: 80%; max-width: 600px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      transform: translateY(-50px);
      transition: transform 0.3s ease;
    }
    .search-modal.active .search-modal-content {
      transform: translateY(0);
    }
    .search-input-container { position: relative; }
    .search-input {
      width: 100%;
      padding: 10px 15px;
      padding-right: 40px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 16px;
    }
    .search-close {
      position: absolute;
      right: 10px; top: 50%;
      transform: translateY(-50%);
      background: none; border: none;
      font-size: 20px; cursor: pointer;
    }

    .offcanvas { width: 600px; }
    .offcanvas-header { border-bottom: 1px solid #dee2e6; }
    .offcanvas-body ul { padding: 0; }
    .offcanvas-body ul li a {
      color: #333; font-weight: 700; text-decoration: none;
    }
    .offcanvas-body ul li a:hover { color: #0d6efd; }
  </style>
</head>

<body style="font-size: 16px;">

  <header>
    <!-- Top Bar -->
    <nav class="navbar bg-white border-bottom top-bar py-1">
      <div class="container d-flex justify-content-between align-items-center">
        <div class="subscribe">
          <a href="https://www.youtube.com/@myitronlineIndia" class="text-dark">
            <i class="bi bi-youtube fs-3"></i> SUBSCRIBE!
          </a>  
        </div>

        <div class="social-stats text-dark d-flex ms-auto align-items-center gap-4">
          <a href="https://www.facebook.com/Apnokaca" class="text-dark"><i class="bi bi-facebook fs-3"></i></a>
          <a href="https://x.com/ApnokaCA" class="text-dark"><i class="bi bi-twitter-x fs-3"></i></a>
          <a href="https://www.instagram.com/apno.ka.ca/" class="text-dark"><i class="bi bi-instagram fs-3"></i></a>
          <a href="https://www.linkedin.com/company/apnokaca/" class="text-dark"><i class="bi bi-linkedin fs-3"></i></a>
        </div>
      </div>
    </nav>

    <!-- Middle Bar -->
    <nav class="navbar bg-white border-bottom middle-bar py-3">
      <div class="container d-flex justify-content-between align-items-center">
        <i class="bi bi-list fs-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu"></i>
        <a class="navbar-brand mx-auto" href="/">
          <img src="{{ asset('storage/img/ApnoKaCAcolor.svg') }}" alt="Logo" class="img-fluid" style="width: 200px;">
        </a>
        <i id="searchButton" class="bi bi-search fs-4" style="cursor:pointer;"></i>
      </div>
    </nav>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white main-nav py-2">
      <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
          <ul class="navbar-nav mb-2 mb-lg-0 d-flex gap-4">
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/income-tax') }}">Income Tax</a></li>
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/gst') }}">GST</a></li>
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/finance') }}">Finance</a></li>
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/rbi') }}">RBI</a></li>
            <li class="nav-item d-flex align-items-center">
              <a class="nav-link text-danger fw-bold" href="{{ url('/budget') }}">Budget</a>
              <span class="badge bg-success ms-1">New</span>
            </li>
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/compliance') }}">Compliance</a></li>
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/notice') }}">Notice</a></li>
            <li class="nav-item"><a class="nav-link fw-bold" href="{{ url('/Pan_Aadhaar_News') }}">Pan & Aadhaar News</a></li>
          </ul>
        </div>

        <div class="font-resize-btns d-flex ms-auto">
          <button id="decreaseFont" class="btn btn-outline-secondary btn-sm">A−</button>
          <button id="defaultFont" class="btn btn-outline-secondary btn-sm mx-1">A</button>
          <button id="increaseFont" class="btn btn-outline-secondary btn-sm">A+</button>
        </div>
      </div>
    </nav>

    <!-- Search Modal -->
    <div class="search-modal" id="searchModal">
      <div class="search-modal-content">
        <div class="search-input-container">
          <input type="text" class="search-input" placeholder="Search..." autofocus>
          <button class="search-close" id="closeSearchModal">&times;</button>
        </div>
        <div id="searchResults" class="mt-3"></div>
      </div>
    </div>

    <!-- Offcanvas Menu -->
    <div class="offcanvas offcanvas-start" id="offcanvasMenu">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title">
          <img src="{{ asset('storage/img/ApnoKaCAcolor.svg') }}" alt="Logo" class="img-fluid" style="width: 150px;">
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body">
        <p>Navigate the world of finance and money with ease. Apnokaca.com is your one-stop solution for legal and financial blogs & updates!</p>
        <p>An exclusive national news platform based in Delhi that simplifies legal & financial services for all readers.</p>

        <div class="d-flex gap-2">
          <a class="nav-link bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" href="https://www.facebook.com/myitronline" target="_blank" style="width: 40px; height: 40px;"><i class="bi bi-facebook"></i></a>
          <a class="nav-link bg-info text-white rounded-circle d-flex align-items-center justify-content-center" href="https://twitter.com/myitronline" target="_blank" style="width: 40px; height: 40px;"><i class="bi bi-twitter-x"></i></a>
          <a class="nav-link bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" href="https://www.instagram.com/myitronline/" target="_blank" style="width: 40px; height: 40px;"><i class="bi bi-instagram"></i></a>
          <a class="nav-link bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" href="https://www.linkedin.com/company/myitronline" target="_blank" style="width: 40px; height: 40px;"><i class="bi bi-linkedin"></i></a>
        </div>

        <div class="mt-3 p-3 bg-light rounded shadow-sm">
          <p class="fw-bold fs-5 text-dark"><i class="bi bi-geo-alt-fill me-2"></i>Patparganj, Delhi (HQ)</p>
          <address class="text-muted">305, 3rd Floor, Plot No. 51, Hasanpur, I.P. Extension, 110092</address>
          <a href="mailto:info@myitronline.com" class="text-decoration-none text-primary fw-semibold">
            <i class="bi bi-envelope-fill me-2"></i>Myitronline Global Services
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      let currentSize = 16;
      const body = document.body;
      document.getElementById('decreaseFont').onclick = () => {
        if (currentSize > 12) body.style.fontSize = `${currentSize -= 2}px`;
      };
      document.getElementById('defaultFont').onclick = () => {
        currentSize = 16; body.style.fontSize = '16px';
      };
      document.getElementById('increaseFont').onclick = () => {
        if (currentSize < 24) body.style.fontSize = `${currentSize += 2}px`;
      };

      const searchModal = document.getElementById('searchModal');
      const openBtn = document.getElementById('searchButton');
      const closeBtn = document.getElementById('closeSearchModal');
      const input = searchModal.querySelector('.search-input');
      const resultsDiv = document.getElementById('searchResults');

      openBtn.onclick = () => {
        searchModal.classList.add('active');
        input.focus();
      };
      closeBtn.onclick = () => searchModal.classList.remove('active');
      searchModal.onclick = e => {
        if (e.target === searchModal) searchModal.classList.remove('active');
      };
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape') searchModal.classList.remove('active');
      });
      input.addEventListener('input', () => {
        const q = input.value.trim();
        resultsDiv.innerHTML = q.length > 2
          ? [`<a href="#" class="list-group-item list-group-item-action">Result for "${q}" 1</a>`,
             `<a href="#" class="list-group-item list-group-item-action">Result for "${q}" 2</a>`,
             `<a href="#" class="list-group-item list-group-item-action">Result for "${q}" 3</a>`].join('')
          : '';
      });
    });
  </script>
</body>
</html>
