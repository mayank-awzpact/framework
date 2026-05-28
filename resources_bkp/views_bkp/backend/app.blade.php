<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/img/apnoka-ca.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f3f5;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background-color: #fff;
            border-right: 1px solid #dee2e6;
            padding-top: 1.5rem;
            position: sticky;
            top: 0;
        }

        .sidebar h4 {
            font-weight: bold;
            color: #003366;
            text-align: center;
        }

        .sidebar .nav-link {
            color: #333;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 0.3rem;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #e9ecef;
            font-weight: 600;
        }

        .content {
            padding: 2rem;
            background-color: #fff;
            min-height: 100vh;
            border-left: 1px solid #dee2e6;
        }

        .navbar {
            padding: 0.75rem 1.5rem;
        }

        .navbar-brand h1 {
            font-size: 1.5rem;
            margin: 0;
        }

        .navbar .dropdown-menu-end {
            right: 0;
            left: auto;
        }

        .dropdown-item-text strong {
            display: block;
            font-size: 1rem;
        }

        .dropdown-item-text small {
            color: #6c757d;
        }

        #image-preview {
            max-height: 150px;
            margin-top: 1rem;
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                height: auto;
                border-right: none;
            }

            .content {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 sidebar">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{  asset('storage/img/ApnoKaCAcolor.svg') }}" alt="Logo" class="img-fluid" style="width: 150px;">

                </a>
                <ul class="nav flex-column mt-4">
                    <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('tag.index') }}" class="nav-link {{ request()->routeIs('tag.*') ? 'active' : '' }}"><i class="bi bi-tag me-2"></i>Tags</a></li>
                    <li class="nav-item"><a href="{{ route('category.index') }}" class="nav-link {{ request()->routeIs('category.*') ? 'active' : '' }}"><i class="bi bi-bookmark-plus me-2"></i>Category</a></li>
                    <li class="nav-item"><a href="{{ route('post.index') }}" class="nav-link {{ request()->routeIs('post.*') ? 'active' : '' }}"><i class="bi bi-journal-text me-2"></i>Posts</a></li>
                    <li class="nav-item"><a href="{{ route('comment.index') }}" class="nav-link {{ request()->routeIs('comment.*') ? 'active' : '' }}"><i class="bi bi-chat-dots me-2"></i>Comment</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person me-2"></i>Users
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="bi bi-person-plus me-2"></i>Manage Users</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Content -->
            <div class="col-md-10 p-0">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
                    <div class="container-fluid">
                        <img src="{{  asset('storage/img/ApnoKaCAcolor.svg') }}" alt="Logo" class="img-fluid" style="width: 200px;">

                        <ul class="navbar-nav ms-auto">
                            @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle fs-3"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li class="dropdown-item-text">
                                        <strong><i class="bi bi-person"></i> {{ Auth::user()->name }}</strong>
                                        <small>{{ Auth::user()->email }}</small>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="bi bi-pencil-square me-2"></i>Edit Profile</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item"><i class="bi bi-power me-2"></i>Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            @endauth
                            @guest
                            <li class="nav-item"><a class="nav-link" href="{{ route('administrator.login') }}">Login</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                            @endguest
                        </ul>
                    </div>
                </nav>

                <!-- Main Page Content -->
                <main class="content">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>

    <script>
        $(document).ready(function () {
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

            $('#image').on('change', function () {
                let imageUrl = $(this).val();
                $('#image-preview').attr('src', imageUrl).show();
            });
        });
    </script>
</body>
</html>
