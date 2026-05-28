@extends('backend.app')
@section('content')


    <div class="category-form-container">
        <div class="category-form-card">

            <div class="category-form-header">
                <h2 class="category-form-title">
                    <i class="bi bi-plus-circle me-2"></i>Create New Category
                </h2>
                <p class="category-form-subtitle">Add a new category to organize your content</p>

                <div class="form-progress">
                    <div class="form-progress-bar" id="formProgress"></div>
                </div>
            </div>

            <div class="category-form-body">
                <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data" id="categoryForm">
                    @csrf

                    <div class="form-grid">

                        <div class="form-section form-grid-half" data-section="basic">
                            <h3 class="section-title">
                                <i class="bi bi-info-circle"></i>Basic Information
                            </h3>
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag me-1"></i>Category Name
                                </label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name') }}" required onkeyup="generateSlug()"
                                    placeholder="Enter category name...">
                                @error('name')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="slug" class="form-label">
                                    <i class="bi bi-link-45deg me-1"></i>Slug
                                </label>
                                <input type="text" class="form-control slug-input" id="slug" name="slug"
                                    value="{{ old('slug') }}" readonly placeholder="Auto-generated from name">
                                @error('slug')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-section form-grid-half" data-section="settings">
                            <h3 class="section-title">
                                <i class="bi bi-gear"></i>Category Settings
                            </h3>
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <i class="bi bi-toggle-on me-1"></i>Status
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                        ✅ Active - Visible to users
                                    </option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                        ❌ Inactive - Hidden from users
                                    </option>
                                </select>
                                @error('status')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="sort_order" class="form-label">
                                    <i class="bi bi-sort-numeric-up me-1"></i>Sort Order
                                </label>
                                <input type="number" class="form-control" id="sort_order" name="sort_order"
                                    value="{{ old('sort_order', 0) }}" min="0" placeholder="0">
                                <small class="text-muted">Lower numbers appear first</small>
                            </div>
                        </div>

                        <div class="form-section form-grid-half" data-section="image">
                            <h3 class="section-title">
                                <i class="bi bi-image"></i>Category Image
                            </h3>
                            <div class="image-upload-section">
                                <div class="image-upload-icon">
                                    <i class="bi bi-cloud-upload"></i>
                                </div>
                                <div class="image-upload-text">
                                    <strong>Choose a category image</strong>
                                    <br>
                                    <small>Recommended: 400x300px, Max: 2MB</small>
                                </div>
                                <div class="input-group">
                                    <input id="image" class="form-control" type="text" name="image"
                                        value="{{ old('image') }}" placeholder="Image URL or browse...">
                                    <button class="browse-btn" type="button" id="lfm" data-input="image"
                                        data-preview="image-preview">
                                        <i class="bi bi-folder2-open me-1"></i>Browse
                                    </button>
                                </div>
                                @error('image')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="image-preview-container">
                                    <img id="image-preview" src="{{ old('image') }}" class="image-preview"
                                        style="display: {{ old('image') ? 'block' : 'none' }};">
                                </div>
                            </div>
                        </div>

                        <div class="form-section form-grid-full" data-section="description">
                            <h3 class="section-title">
                                <i class="bi bi-file-text"></i>Description
                            </h3>
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Category Description
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                    placeholder="Describe what this category is about...">{{ old('description') }}</textarea>
                                <div class="character-counter" id="descriptionCounter">0 / 500 characters</div>
                                @error('description')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="submit-section">
                <button type="submit" form="categoryForm" class="submit-btn">
                    <i class="bi bi-check-circle me-2"></i>Create Category
                </button>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Make sure all required fields are filled before submitting
                    </small>
                </div>
            </div>
        </div>
    </div>


    <script>
        function generateSlug() {
            let name = document.getElementById('name').value;
            let slug = name.toLowerCase()
                .replace(/[^a-z0-9\s&-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/&/g, '-and-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            document.getElementById('slug').value = slug;
            updateProgress();
        }

        function updateProgress() {
            const form = document.getElementById('categoryForm');
            const requiredFields = form.querySelectorAll('[required]');
            let filledFields = 0;

            requiredFields.forEach(field => {
                if (field.value.trim() !== '') {
                    filledFields++;
                }
            });

            const progress = (filledFields / requiredFields.length) * 100;
            document.getElementById('formProgress').style.width = progress + '%';
        }


        function updateCharacterCounter() {
            const description = document.getElementById('description');
            const counter = document.getElementById('descriptionCounter');
            const maxLength = 500;
            const currentLength = description.value.length;

            counter.textContent = `${currentLength} / ${maxLength} characters`;

            if (currentLength > maxLength * 0.9) {
                counter.className = 'character-counter danger';
            } else if (currentLength > maxLength * 0.7) {
                counter.className = 'character-counter warning';
            } else {
                counter.className = 'character-counter';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {

            const sections = document.querySelectorAll('.form-section');
            sections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    section.style.transition = 'all 0.6s ease';
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 200);
            });


            const form = document.getElementById('categoryForm');
            const inputs = form.querySelectorAll('input, select, textarea');

            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('change', updateProgress);


                input.addEventListener('blur', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.classList.add('is-invalid');
                    } else if (this.value.trim()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });
            });


            const description = document.getElementById('description');
            description.addEventListener('input', updateCharacterCounter);
            updateCharacterCounter();


            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');

            imageInput.addEventListener('input', function() {
                if (this.value) {
                    imagePreview.src = this.value;
                    imagePreview.style.display = 'block';
                } else {
                    imagePreview.style.display = 'none';
                }
            });


            const statusSelect = document.getElementById('status');
            statusSelect.addEventListener('change', function() {
                this.className = `form-select status-${this.value}`;
            });


            statusSelect.className = `form-select status-${statusSelect.value}`;


            form.addEventListener('submit', function(e) {
                const submitBtn = document.querySelector('.submit-btn');
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Creating Category...';
                submitBtn.disabled = true;
            });


            updateProgress();


            document.getElementById('name').focus();
        });


        document.addEventListener('DOMContentLoaded', function() {
            const lfmButton = document.getElementById('lfm');
            if (lfmButton) {
                lfmButton.addEventListener('click', function(e) {
                    e.preventDefault();


                    const input = document.getElementById(this.dataset.input);
                    const preview = document.getElementById(this.dataset.preview);


                    const demoUrl = '/placeholder.svg?height=300&width=400&text=Category+Image';
                    input.value = demoUrl;
                    preview.src = demoUrl;
                    preview.style.display = 'block';

                    input.dispatchEvent(new Event('input'));
                });
            }
        });
    </script>
@endsection
