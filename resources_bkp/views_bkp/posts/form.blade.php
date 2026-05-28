@extends('backend.app')

@section('content')
    <div class="container border p-3 rounded">
        <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="blog_title" class="form-label">Blog Title</label>
                    <input type="text" name="blog_title" id="blog_title" class="form-control" required
                        onkeyup="generateSlug()">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" readonly>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="blog_heading" class="form-label">Blog Heading</label>
                    <input type="text" name="blog_heading" id="blog_heading" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="created_by_alias" class="form-label">Author Alias</label>
                    <input type="text" name="created_by_alias" id="created_by_alias" class="form-control"
                        value="Krishna Gopal Varshney" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="lfm_intro_image" class="form-label">Intro Image</label>
                    <div class="input-group">
                        <input id="lfm_intro_image" class="form-control" type="text" name="intro_image">
                        <button class="btn btn-secondary" id="lfm_intro_btn" data-input="lfm_intro_image"
                            data-preview="lfm_intro_preview">
                            <i class="bi bi-upload"></i> Browse
                        </button>
                    </div>
                    <img id="lfm_intro_preview" src="" class="img-fluid mt-2" style="max-height: 200px;">
                </div>

            </div>

            <div class="mb-2">
                <label for="synopsis" class="form-label">Synopsis</label>
                <textarea name="synopsis" id="synopsis" class="form-control" required></textarea>
            </div>

            <div class="mb-2">
                <label for="content" class="form-label">Content</label>
                <textarea name="content" id="content" class="form-control" required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="lfm_image" class="form-label">Main Image</label>
                    <div class="input-group">
                        <input id="lfm_image" class="form-control" type="text" name="image">
                        <button class="btn btn-secondary" id="lfm_image_btn" data-input="lfm_image" data-preview="lfm_image_preview">
                            <i class="bi bi-upload"></i> Browse
                        </button>
                    </div>
                    <img id="lfm_image_preview" src="" class="img-fluid mt-2" style="max-height: 200px;">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-select select2" required>
                        <option value="">Select Category</option>
                        @foreach ($category as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                

                <div class="col-md-4 mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="news">News</option>
                        <option value="article">Article</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="tags" class="form-label">Tags</label>
                    <select name="tags" id="tags" class="form-select select2"  required>
                        <option value="">Select Tags</option>
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->name }}">{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>
                

                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="unpublished">Unpublished</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="published_at" class="form-label">Publish Date</label>
                    <input type="datetime-local" name="published_at" id="published_at" class="form-control">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <input type="text" name="meta_description" id="meta_description" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="meta_image" class="form-label">Meta Image</label>
                    <div class="input-group">
                        <input id="meta_image" class="form-control" type="text" name="meta_image">
                        <button class="btn btn-secondary" id="lfm_meta_image_btn" data-input="meta_image" data-preview="meta_image_preview">
                            <i class="bi bi-upload"></i> Browse
                        </button>
                    </div>
                    <img id="meta_image_preview" src="" class="img-fluid mt-2" style="max-height: 200px;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <script>
        function generateSlug() {
            let title = document.getElementById('blog_title').value;
            let slug = title.toLowerCase()
                .replace(/[^a-z0-9\s&-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/&/g, '-and-');
            document.getElementById('slug').value = slug;
        }
    </script>
@endsection
