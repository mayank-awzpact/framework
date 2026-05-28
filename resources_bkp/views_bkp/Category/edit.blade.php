@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Edit Category</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('category.update', Crypt::encryptString($category->id)) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required onkeyup="generateSlug()">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $category->slug) }}">
                        @error('slug')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Image Upload -->
                <div class="mb-3">
                    <label for="image" class="form-label">Category Image</label>
                    <div class="input-group">
                        <input id="image" class="form-control" type="text" name="image" value="{{ old('image', $category->image) }}">
                        <button class="btn btn-secondary" id="lfm" data-input="image" data-preview="image-preview">
                            <i class="bi bi-upload"></i> Browse
                        </button>
                    </div>
                    @if ($category->image)
                        <img id="image-preview" src="{{ asset($category->image) }}" class="img-fluid mt-2" style="max-height: 200px;">
                    @endif
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                

                <!-- Status -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="active" {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Update Category</button>
            </form>
        </div>
    </div>
</div>

<script>
    function generateSlug() {
        let name = document.getElementById('name').value;
        let slug = name.toLowerCase()
                        .replace(/[^a-z0-9\s&-]/g, '')
                        .replace(/\s+/g, '-') 
                        .replace(/&/g, '-and-'); 
        document.getElementById('slug').value = slug;
    }
</script>

@endsection
