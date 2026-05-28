<div class="container pt-2">
<div class="row g-0">
    <div class="col-12 bg-primary bg-opacity-10 p-2 rounded">
      <div class="d-sm-flex align-items-center text-center text-sm-start">
        <div class="me-3">
          <span class="badge p-2 px-3" style="font-family: 'Poppins', sans-serif; background-color: #2e3192; color: white;">
            Trending:
        </span>        
        </div>
        <div class="tiny-slider arrow-end arrow-xs arrow-white arrow-round arrow-md-none">
          <div class="tiny-slider-inner" data-autoplay="true" data-hoverpause="true" data-gutter="0" data-arrow="false" data-dots="false" data-items="1">
            
            @foreach (getSmallPosts()->take(4) as $post)
            <a href="{{ url('posts/' . $post->slug . '/' . encrypt($post->id)) }}" class="tiny-slider text-black">
              {{ Str::limit($post->synopsis, 162, '...') }}
          </a>
          
            @endforeach
           </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var slider = tns({
        container: '.tiny-slider-inner',
        items: 1,
        slideBy: 'page',
        autoplay: true,
        autoplayHoverPause: true,
        autoplayButtonOutput: false,
        controls: false, 
        nav: false,      
        gutter: 0,
        mouseDrag: true,
        loop: true,
        speed: 0.1,
      });
    });
  </script>