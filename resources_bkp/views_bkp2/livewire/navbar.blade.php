
<link rel="stylesheet" href="{{ asset('css/nav.css') }}">
<body>
    <div class="navbar-component">
        <div class="top-bar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <a href="https://www.youtube.com/@myitronlineIndia" class="subscribe-btn d-inline-flex align-items-center">
                            <i class="bi bi-youtube me-2"></i>
                            <span class="fw-semibold">SUBSCRIBE NOW!</span>
                        </a>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="https://www.facebook.com/Apnokaca" class="social-link">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://x.com/ApnokaCA" class="social-link">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                            <a href="https://www.instagram.com/apno.ka.ca/" class="social-link">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/apnokaca/" class="social-link">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <header class="main-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-2">
                        <button class="hamburger-btn d-none d-md-block" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                            <i class="bi bi-list"></i>
                        </button>
                        <button class="hamburger-btn d-md-none" data-bs-toggle="collapse" data-bs-target="#mobileNavCollapse" aria-expanded="false" aria-controls="mobileNavCollapse">
                            <i class="bi bi-list"></i>
                        </button>
                    </div>
                    <div class="col-8 text-center">
                        <div class="logo-container">
                           <a href="/">
                               <img src="/img/logo/ApnoKaCAcolor.svg" alt="ApnokaCA Logo" class="img-fluid logo-img d-block mx-auto" style="max-width: 100%; height: auto;">
                           </a>
                        </div>
                    </div>
                    <div class="col-2 text-end">
                        <div class="header-controls d-flex justify-content-end align-items-center">
                            <div class="font-controls-container d-none d-md-flex">
                                <div class="font-controls">
                                    <button id="decreaseFont" class="font-btn" title="Decrease Font Size">A−</button>
                                    <button id="defaultFont" class="font-btn active" title="Default Font Size">A</button>
                                    <button id="increaseFont" class="font-btn" title="Increase Font Size">A+</button>
                                </div>
                            </div>
                            <div class="search-container">
                                <button id="searchButton" class="search-btn">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <nav class="nav-menu">
            <div class="container">
                <div class="row align-items-center d-none d-md-flex">
                    <div class="col-12">
                        <div class="d-flex flex-wrap justify-content-center gap-1">
                            <a class="nav-link" href="/income-tax">
                                <i class="bi bi-calculator me-1"></i>Income Tax
                            </a>
                            <a class="nav-link" href="/gst">
                                <i class="bi bi-receipt me-1"></i>GST
                            </a>
                            <a class="nav-link" href="/finance">
                                <i class="bi bi-graph-up me-1"></i>Finance
                            </a>
                            <a class="nav-link" href="/rbi">
                                <i class="bi bi-bank me-1"></i>RBI
                            </a>
                            <a class="nav-link budget-link" href="/budget">
                                <i class="bi bi-graph-up-arrow me-1"></i>Budget
                                <span class="badge new-badge ms-1">New</span>
                            </a>
                            <a class="nav-link" href="/compliance">
                                <i class="bi bi-shield-check me-1"></i>Compliance
                            </a>
                            <a class="nav-link" href="/notice">
                                <i class="bi bi-bell me-1"></i>Notice
                            </a>
                            <a class="nav-link" href="/Pan_Aadhaar_News">
                                <i class="bi bi-card-text me-1"></i>Pan & Aadhaar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="collapse d-md-none" id="mobileNavCollapse">
                    <div class="mobile-nav-container">
                        <div class="mobile-nav-grid">
                            <a class="mobile-nav-link" href="/income-tax">
                                <i class="bi bi-calculator me-2"></i>Income Tax
                            </a>
                            <a class="mobile-nav-link" href="/gst">
                                <i class="bi bi-receipt me-2"></i>GST
                            </a>
                            <a class="mobile-nav-link" href="/finance">
                                <i class="bi bi-graph-up me-2"></i>Finance
                            </a>
                            <a class="mobile-nav-link" href="/rbi">
                                <i class="bi bi-bank me-2"></i>RBI
                            </a>
                            <a class="mobile-nav-link budget-mobile" href="/budget">
                                <i class="bi bi-pie-chart me-2"></i>Budget
                                <span class="badge new-badge ms-2">New</span>
                            </a>
                            <a class="mobile-nav-link" href="/compliance">
                                <i class="bi bi-shield-check me-2"></i>Compliance
                            </a>
                            <a class="mobile-nav-link" href="/notice">
                                <i class="bi bi-bell me-2"></i>Notice
                            </a>
                            <a class="mobile-nav-link" href="/Pan_Aadhaar_News">
                                <i class="bi bi-card-text me-2"></i>Pan & Aadhaar
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </nav>

        <div class="offcanvas offcanvas-start" id="offcanvasMenu" tabindex="-1">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title d-flex align-items-center">
                    <img src="/img/logo/white-logo.svg" alt="ApnokaCA Logo" class="img-fluid"
                        style="height: 60px; width:180px;">
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <div class="mb-2">
                    <h6 class="fw-bold text-primary mb-3">
                        <i class="bi bi-info-circle me-2"></i>About Us
                    </h6>
                    <p class="text-muted mb-3">Navigate the world of finance and money with ease. Apnokaca.com is your
                        one-stop solution for legal and financial blogs & updates!</p>
                    <p class="text-muted">An exclusive national news platform based in Delhi that simplifies legal &
                        financial services for all readers.</p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-primary mb-3">
                        <i class="bi bi-share me-2"></i>Follow Us
                    </h6>
                    <div class="d-flex gap-3">
                        <a class="social-btn btn-primary" href="https://www.facebook.com/myitronline"
                            target="_blank">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a class="social-btn btn-danger" href="https://www.instagram.com/myitronline/"
                            target="_blank">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a class="social-btn btn-primary" href="https://www.linkedin.com/company/myitronline"
                            target="_blank">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    </div>
                </div>

                <div class="contact-card">
                    <h6 class="fw-bold text-primary mb-3">
                        <i class="bi bi-geo-alt-fill me-2"></i>Contact Information
                    </h6>
                    <div class="mb-3">
                        <p class="fw-semibold mb-1">Patparganj, Delhi (HQ)</p>
                        <address class="text-muted small mb-0">305, 3rd Floor, Plot No. 51, Hasanpur, I.P. Extension,
                            110092</address>
                    </div>
                    <a href="mailto:info@myitronline.com"
                        class="text-decoration-none text-primary d-flex align-items-center">
                        <i class="bi bi-envelope-fill me-2"></i>
                        <span>info@myitronline.com</span>
                    </a>
                </div>

            </div>
        </div>

        <div class="search-modal" id="searchModal">
            <div class="search-modal-content position-relative">
                <button class="search-close" id="closeSearchModal">
                    <i class="bi bi-x-lg"></i>
                </button>
                <h4 class="mb-4 text-center">
                    <i class="bi bi-search me-2 text-primary"></i>Search Articles
                </h4>
                <div class="mb-3">
                    <input type="text" class="form-control search-input" placeholder="Search for articles, news, updates..." autofocus>
                </div>
                <div id="searchResults"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentSize = 16;
            const body = document.body;
            const fontButtons = document.querySelectorAll('.font-btn');

            function updateFontButtons() {
                fontButtons.forEach(btn => btn.classList.remove('active'));
                if (currentSize === 14) {
                    document.getElementById('decreaseFont')?.classList.add('active');
                    document.getElementById('decreaseFontMobile')?.classList.add('active');
                    document.getElementById('decreaseFontOffcanvas')?.classList.add('active');
                } else if (currentSize === 16) {
                    document.getElementById('defaultFont')?.classList.add('active');
                    document.getElementById('defaultFontMobile')?.classList.add('active');
                    document.getElementById('defaultFontOffcanvas')?.classList.add('active');
                } else if (currentSize >= 18) {
                    document.getElementById('increaseFont')?.classList.add('active');
                    document.getElementById('increaseFontMobile')?.classList.add('active');
                    document.getElementById('increaseFontOffcanvas')?.classList.add('active');
                }
            }

            function decreaseFont() {
                if (currentSize > 12) {
                    currentSize -= 2;
                    body.style.fontSize = currentSize + 'px';
                    updateFontButtons();
                    console.log('[v0] Font size decreased to:', currentSize + 'px');
                }
            }

            function defaultFont() {
                currentSize = 16;
                body.style.fontSize = '16px';
                updateFontButtons();
                console.log('[v0] Font size reset to default: 16px');
            }

            function increaseFont() {
                if (currentSize < 24) {
                    currentSize += 2;
                    body.style.fontSize = currentSize + 'px';
                    updateFontButtons();
                    console.log('[v0] Font size increased to:', currentSize + 'px');
                }
            }

            document.getElementById('decreaseFont')?.addEventListener('click', decreaseFont);
            document.getElementById('defaultFont')?.addEventListener('click', defaultFont);
            document.getElementById('increaseFont')?.addEventListener('click', increaseFont);

            document.getElementById('decreaseFontMobile')?.addEventListener('click', decreaseFont);
            document.getElementById('defaultFontMobile')?.addEventListener('click', defaultFont);
            document.getElementById('increaseFontMobile')?.addEventListener('click', increaseFont);

            document.getElementById('decreaseFontOffcanvas')?.addEventListener('click', decreaseFont);
            document.getElementById('defaultFontOffcanvas')?.addEventListener('click', defaultFont);
            document.getElementById('increaseFontOffcanvas')?.addEventListener('click', increaseFont);

            const searchModal = document.getElementById('searchModal');
            const searchButton = document.getElementById('searchButton');
            const closeSearchModal = document.getElementById('closeSearchModal');
            const searchInput = searchModal.querySelector('input');
            const searchResults = document.getElementById('searchResults');

            searchButton.addEventListener('click', function() {
                searchModal.classList.add('active');
                setTimeout(() => searchInput.focus(), 300);
            });

            closeSearchModal.addEventListener('click', function() {
                searchModal.classList.remove('active');
            });

            searchModal.addEventListener('click', function(e) {
                if (e.target === searchModal) {
                    searchModal.classList.remove('active');
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    searchModal.classList.remove('active');
                }
            });

            let searchTimeout;
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                clearTimeout(searchTimeout);

                if (query.length > 2) {
                    searchResults.innerHTML = '<div class="text-center"><div class="loading"></div></div>';

                    searchTimeout = setTimeout(() => {
                        const results = [
                            {
                                title: `Income Tax Updates for "${query}"`,
                                category: 'Income Tax',
                                url: '#'
                            },
                            {
                                title: `GST Guidelines related to "${query}"`,
                                category: 'GST',
                                url: '#'
                            },
                            {
                                title: `Financial News about "${query}"`,
                                category: 'Finance',
                                url: '#'
                            },
                            {
                                title: `RBI Circular on "${query}"`,
                                category: 'RBI',
                                url: '#'
                            },
                            {
                                title: `Compliance Requirements for "${query}"`,
                                category: 'Compliance',
                                url: '#'
                            }
                        ];

                        let resultsHTML = '<div class="list-group">';
                        results.forEach(result => {
                            resultsHTML += `
                                <a href="${result.url}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">${result.title}</h6>
                                        <small class="text-muted">${result.category}</small>
                                    </div>
                                    <i class="bi bi-arrow-right text-primary"></i>
                                </a>
                            `;
                        });
                        resultsHTML += '</div>';

                        searchResults.innerHTML = resultsHTML;
                    }, 500);
                } else {
                    searchResults.innerHTML = '';
                }
            });

            document.querySelectorAll('.nav-link, .mobile-nav-link, .offcanvas-nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });

            document.querySelectorAll('button').forEach(button => {
                button.addEventListener('click', function() {
                    if (!this.classList.contains('btn-close')) {
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    }
                });
            });

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            searchButton.addEventListener('click', function() {
                this.innerHTML = '<i class="bi bi-search"></i>';
                setTimeout(() => {
                    this.innerHTML = '<i class="bi bi-search"></i>';
                }, 300);
            });

            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        });
    </script>
</body>

</html>
