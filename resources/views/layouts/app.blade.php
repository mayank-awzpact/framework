<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 @yield('meta')
    <title>
        {{ $meta->meta_title ?? 'Latest ITR and Income Tax Updates | APNOKACA' }}
    </title>

    <meta name="title"
        content="{{ $meta->meta_title ?? 'Apnokaca: Expert Analysis & News on Income Tax, GST, Finance, RBI & Compliance' }}">

    <meta name="description"
        content="{{ $meta->meta_description ?? 'Your trusted source for expert financial news, tax compliance guides, GST regulations, and RBI policy analysis in India.' }}">

    <meta name="keywords"
        content="{{ $meta->meta_tags ?? 'Income Tax, GST, RBI, Finance, Compliance, Apnokaca' }}">
   
    
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/img/apnoka-ca.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Google tag (gtag.js) -->
   <meta name="google-site-verification" content="TWi3nYHtXNT8vcuCqCkyUFcfDGB_cfhQigKPy2A6xys">

     
     @if(url()->current() == url('/'))
        
    <meta property="og:image" content="{{ asset('storage/img/apnoka-ca.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('storage/img/apnoka-ca.png') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta property="og:type" content="article">
    <meta property="og:title" content="Apnokaca: Expert Analysis & News on Income Tax, GST, Finance, RBI & Compliance">
    <meta property="og:description" content="Your trusted source for expert financial news, tax compliance guides, GST regulations, and RBI policy analysis in India.">
    <meta property="og:url" content="{{ url('/') }}">
    @endif


<script async src="https://www.googletagmanager.com/gtag/js?id=G-FXLEQR2VPQ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-FXLEQR2VPQ');
</script>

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
