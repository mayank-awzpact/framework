<section class="pt-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <div class="mb-4 d-md-flex justify-content-between align-items-center">
                    <h3 class="m-0"><i class="bi bi-megaphone"></i> Category</h3>
                
                </div>

                
                <div id="sponsoredNewsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner">

                        @php
                            $categories = getCategories();
                            $chunks = $categories->chunk(4);
                        @endphp

                        @foreach ($chunks as $key => $categoryChunk)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <div class="row">
                                    @foreach ($categoryChunk as $category)
                                    <div class="col-md-3 col-sm-6">
                                        <div class="card">
                                            <a href="{{ url('showCategory/' . $category->slug . '/' . encrypt($category->id)) }}" class="stretched-link text-reset btn-link">
                                                <img src="{{ Str::startsWith($category->image, 'http') ? str_replace('http://localhost/storage/', 'storage/', $category->image) : asset('storage/' . $category->image) }}" class="card-img-top" alt="Category Image">
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#sponsoredNewsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#sponsoredNewsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                </div>

            </div>
        </div>
    </div>
</section>
