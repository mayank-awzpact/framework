<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('storage/img/apnoka-ca.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/backend.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    <link rel="stylesheet" href="{{ asset('css/subsceiber.css') }}">
    <link rel="stylesheet" href="{{ asset('css/comments.css') }}">
    <link rel="stylesheet" href="{{ asset('css/category.css') }}">
    <link rel="stylesheet" href="{{ asset('css/posts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/postform.css') }}">
</head>

<body>

    @php
        $site = session('selected_site', 'apnokaca'); // DEFAULT = ApnoKaCA
    @endphp

    <div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <div class="container-fluid">
        <div class="row flex-nowrap">

            <!-- SIDEBAR -->
            <nav class="col-md-2 sidebar d-md-block" id="sidebarMenu">
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('storage/img/ApnoKaCAcolor.svg') }}" class="img-fluid" style="width: 140px;">
                    </a>
                </div>

                <ul class="nav flex-column">

                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    <!-- APNOKACA MENU -->
                    @if($site == 'apnokaca')

                        <li class="nav-item">
                            <a href="{{ route('category.index') }}"
                                class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}">
                                <i class="bi bi-bookmark-plus"></i> Categories
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('post.index') }}"
                                class="nav-link {{ request()->routeIs('post.*') ? 'active' : '' }}">
                                <i class="bi bi-journal-text"></i> Posts
                            </a>
                        </li>
                         <li class="nav-item">
                            <a href="{{ route('budget.index') }}"
                                class="nav-link {{ request()->routeIs('budget.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-text"></i> Budget
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('meta.index') }}"
                                class="nav-link {{ request()->routeIs('meta.*') ? 'active' : '' }}">
                                <i class="bi bi-tags"></i> Meta
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('comment.index') }}"
                                class="nav-link {{ request()->routeIs('comment.*') ? 'active' : '' }}">
                                <i class="bi bi-chat-dots"></i> Comments
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('subscribers.index') }}"
                                class="nav-link {{ request()->routeIs('subscribers.*') ? 'active' : '' }}">
                                <i class="bi bi-envelope"></i> Subscribers
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
                                <i class="bi bi-people"></i> Users
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('users.index') }}">
                                        <i class="bi bi-person-plus me-2"></i> Manage Users
                                    </a>
                                </li>
                            </ul>
                        </li>

                    @endif

                    <!-- MYITR NEWS MENU -->
                    @if($site == 'myitr')

                        <li class="nav-item">
                            <a href="{{ route('myitr_news.index') }}"
                                class="nav-link {{ request()->routeIs('myitr_news.*') ? 'active' : '' }}">
                                <i class="bi bi-newspaper"></i> News
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('news_categories.index') }}"
                                class="nav-link {{ request()->routeIs('news_categories.*') ? 'active' : '' }}">
                                <i class="bi bi-paperclip"></i> News Categories
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('circular.index') }}"
                                class="nav-link {{ request()->routeIs('circular.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-text"></i> Circular
                            </a>
                        </li>
                    @endif

                </ul>
            </nav>

            <!-- MAIN CONTENT -->
            <div class="col px-0">

                <!-- TOP NAVBAR -->
                <nav class="navbar navbar-expand-lg shadow-sm border-bottom">
                    <div class="container-fluid">

                        <button class="btn btn-outline-primary d-md-none" onclick="toggleSidebar()">
                            <i class="bi bi-list"></i>
                        </button>


                        <ul class="navbar-nav">
                            <li class="nav-item dropdown me-3">
                                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-diagram-3-fill"></i>
                                    {{ $site == 'apnokaca' ? 'ApnoKaCA' : 'MyITR News' }}
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ url('/set-site/apnokaca') }}">ApnoKaCA</a></li>
                                    <li><a class="dropdown-item" href="{{ url('/set-site/myitr') }}">MyITR News</a></li>
                                </ul>
                            </li>
                        </ul>

                        <ul class="navbar-nav ms-auto">
                            @auth
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                                        <div class="user-avatar me-2">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div class="d-none d-lg-block">
                                            <div class="fw-semibold">{{ Auth::user()->name }}</div>
                                            <small class="text-muted">{{ Auth::user()->email }}</small>
                                        </div>
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li class="dropdown-item-text">
                                            <div class="fw-semibold">{{ Auth::user()->name }}</div>
                                            <small>{{ Auth::user()->email }}</small>
                                        </li>

                                        <li><hr class="dropdown-divider"></li>

                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button class="dropdown-item text-danger">
                                                    <i class="bi bi-power me-2"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            @endauth
                        </ul>

                    </div>
                </nav>

                <main class="content">
                    @yield('content')
                </main>

            </div>
        </div>
    </div>

     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarMenu');
            const overlay = document.getElementById('sidebarOverlay');

            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebarMenu');
            const toggle = document.querySelector('.btn-outline-primary');

            if (window.innerWidth <= 767 &&
                !sidebar.contains(event.target) &&
                !toggle.contains(event.target) &&
                sidebar.classList.contains('show')) {
                toggleSidebar();
            }
        });


        document.addEventListener('DOMContentLoaded', function() {

            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
        });

        $(document).ready(function() {
            $('#content').summernote({
                height: 300,
                placeholder: 'Write your content here...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            $('#lfm_intro_btn, #lfm_image_btn, #lfm_meta_image_btn, #lfm').filemanager('image');

            $('#image').on('change', function() {
                $('#image-preview').attr('src', $(this).val()).show();
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    background: '#f0fdf4',
                    color: '#166534',
                    iconColor: '#10b981'
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: '{{ session('error') }}',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    background: '#fef2f2',
                    color: '#dc2626',
                    iconColor: '#ef4444'
                });
            @endif
        });
    </script>

</body>

</html>
