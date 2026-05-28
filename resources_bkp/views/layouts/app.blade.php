<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Latest ITR and Income Tax Updates: News, Filing Tips, and More | APNOKACA</title>
        <meta name="title" content="{{ $meta->meta_title ?? 'Latest ITR and Income Tax Updates: News, Filing Tips, and More | APNOKACA' }}">
    <meta name="description" content="{{ $meta->meta_description ?? 'Default ApnoKaCA description' }}">
    <meta name="keywords" content="{{ $meta->meta_tags ?? 'ApnoKaCA, Tax News, Finance Updates' }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/img/apnoka-ca.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    @livewireStyles
    @include('includes.head')
</head>

<body>
    @livewire('navbar')
    <main class="py-1">

        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                customClass: {
                    popup: 'swal2-toast'
                }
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
                customClass: {
                    popup: 'swal2-toast'
                }
            });
        @endif
    </script>

    @livewireScripts
</body>

</html>
