<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/img/apnoka-ca.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @livewireStyles
    <style>


@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.2);
    }
    100% {
        transform: scale(1);
    }
}
.bi-bookmark-star , .bi-megaphone , .bi-images{
    display: inline-block;
    animation: pulse 1.5s infinite ease-in-out;
}



.tiny-slider {
    position: relative;
    color: rgb(7, 7, 7);
    text-decoration: none;
    display: inline; 
    background-image: linear-gradient(to right, rgb(8, 8, 8) 100%, transparent 0%);
    background-position: 0 100%;  
    background-size: 0% 1px;      
    background-repeat: no-repeat;
    transition: background-size 1.5s ease;  
}

.tiny-slider:hover {
    background-size: 100% 1px; 
}


.card-fold {
  position: relative;
  -webkit-transform: translateZ(0);
          transform: translateZ(0);
  -webkit-box-shadow: 0 0 1px rgba(0, 0, 0, 0);
          box-shadow: 0 0 1px rgba(0, 0, 0, 0);
}

.card-fold:after {
  position: absolute;
  content: "";
  height: 0;
  width: 0;
  bottom: 0;
  right: 0;
  z-index: 1000;
  background: linear-gradient(-45deg, var(--bs-body-bg) 45%, var(--bs-body-bg) 45%, #d0d4d9 50%, #fff 70%);
  -webkit-box-shadow: -5px -5px 5px rgba(0, 0, 0, 0.4);
          box-shadow: -5px -5px 5px rgba(0, 0, 0, 0.4);
  -webkit-transition: 0.3s;
  transition: 0.3s;
  border-radius: 0.7rem 0px 0px 0px;
}

.card:hover .card-fold:after,
.card:focus .card-fold:after,
.card:active .card-fold:after,
.card:hover.card-fold:after,
.card:focus.card-fold:after,
.card:active.card-fold:after {
  width: 40px;
  height: 40px;
}

.bg-dark .card-fold:after {
  --bs-bg-opacity: 1;
  background: linear-gradient(-45deg, rgba(var(--bs-dark-rgb), var(--bs-bg-opacity)) 45%, #000 45%, #d0d4d9 50%, #fff 70%);
}

.card-bg-scale {
        transition: transform 0.2s ease-in-out;
        background-size: contain;
    }

    .card-bg-scale:hover {
        transform: scale(1.1); /* Zoom in on hover */
    }

    .post-header {
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
        }
        .post-title {
            font-weight: 700;
            line-height: 1.3;
        }
        .post-meta a {
            color: #6c757d;
            text-decoration: none;
        }
        .post-meta a:hover {
            color: #0d6efd;
        }
        .post-content {
            background-color: #fff;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
        }
        .author-img {
            width: 80px;
            height: 80px;
        }
        .tag-link {
            display: inline-block;
            background-color: #f8f9fa;
            padding: 0.35rem 0.85rem;
            border-radius: 0.25rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            text-decoration: none;
            color: #495057;
        }
        .tag-link:hover {
            background-color: #e9ecef;
            color: #0d6efd;
        }
        .social-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            border-radius: 50%;
            color: #495057;
            margin-right: 0.5rem;
        }
        .social-icon:hover {
            background-color: #0d6efd;
            color: white;
        }
        .card-post {
            transition: transform 0.3s;
        }
        .card-post:hover {
            transform: translateY(-5px);
        }


        /* Custom styles for the slider */
.slider-section {
  background-color: #f8f9fa;
}

.slider-box {
  transition: all 0.3s ease;
}

.slider-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
}

.item-title a {
  transition: color 0.3s ease;
}

.item-title a:hover {
  color: #0d6efd !important;
}

/* Make the carousel controls more visible */
.carousel-control-prev,
.carousel-control-next {
  width: 5%;
  opacity: 0.8;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
  width: 2rem;
  height: 2rem;
}

/* Responsive adjustments */
@media (min-width: 768px) {
  .item-img {
    flex: 0 0 50%;
  }

  .item-content {
    flex: 0 0 50%;
  }
}

@media (max-width: 767px) {
  .item-img img {
    max-height: 250px !important;
  }
}

/* Badge styling */
.badge {
  font-weight: 500;
  padding: 0.35em 0.65em;
}

/* Read more button hover effect */
.btn-primary {
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateX(5px);
}

.post-header {
  position: relative;
}
.post-header .container {
  position: relative;
  z-index: 2;
}
.post-header::after {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.4); /* dark overlay on the image */
  z-index: 1;
}


    </style>
    
    
      
</head>
<body>
    @livewire('navbar')
    <main class="py-1">

        @yield('content') 
    </main>
    
    @include('layouts.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>

    
    @livewireScripts
</body>
</html>
