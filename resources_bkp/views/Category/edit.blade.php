@extends('backend.app')
@section('content')


    <div class="category-edit-container">
        <div class="category-edit-card">
            <!-- Form Header -->
            <div class="category-edit-header">
                <h2 class="category-edit-title">
                    <i class="bi bi-pencil-square me-2"></i>Edit Category
                </h2>
                <p class="category-edit-subtitle">Update category information and settings</p>
                <div class="text-center">
                    <span class="category-info-badge">
                        <i class="bi bi-calendar3 me-1"></i>
                        Created: {{ \Carbon\Carbon::parse($category->created_at)->format('M d, Y') }}
                    </span>
                </div>

                <!-- Progress Bar -->
                <div class="edit-progress">
                    <div class="edit-progress-bar" id="editFormProgress"></div>
                </div>
            </div>

            <!-- Form Body -->
            <div class="category-edit-body">
                <form action="{{ route('category.update', Crypt::encryptString($category->id)) }}" method="POST"
                    enctype="multipart/form-data" id="categoryEditForm">
                    @csrf
                    @method('POST')

                    <!-- Full Width Grid Layout -->
                    <div class="form-grid">
                        <!-- Basic Information Section -->
                        <div class="edit-form-section form-grid-half" data-section="basic">
                            <h3 class="edit-section-title">
                                <i class="bi bi-info-circle"></i>Basic Information
                            </h3>
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag me-1"></i>Category Name
                                </label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $category->name) }}" required onkeyup="generateSlug()"
                                    data-original="{{ $category->name }}">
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
                                    value="{{ old('slug', $category->slug) }}" data-original="{{ $category->slug }}">
                                @error('slug')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Settings Section -->
                        <div class="edit-form-section form-grid-half" data-section="settings">
                            <h3 class="edit-section-title">
                                <i class="bi bi-gear"></i>Category Settings
                            </h3>
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <i class="bi bi-toggle-on me-1"></i>Status
                                </label>
                                <select class="form-select" id="status" name="status" required
                                    data-original="{{ $category->status }}">
                                    <option value="active"
                                        {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>
                                        ✅ Active - Visible to users
                                    </option>
                                    <option value="inactive"
                                        {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>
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

                        </div>

                        <div class="edit-form-section form-grid-half" data-section="image">
                            <h3 class="edit-section-title">
                                <i class="bi bi-image"></i>Category Image
                            </h3>
                            <div class="image-upload-section">
                                <div class="image-upload-icon">
                                    <i class="bi bi-cloud-upload"></i>
                                </div>
                                <div class="image-upload-text">
                                    <strong>Update category image</strong>
                                    <br>
                                    <small>Recommended: 400x300px, Max: 2MB</small>
                                </div>
                                <div class="input-group">
                                    <input id="image" class="form-control" type="text" name="image"
                                        value="{{ old('image', $category->image) }}"
                                        data-original="{{ $category->image }}">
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

                                @if ($category->image)
                                    <div class="image-preview-container">
                                        <img id="image-preview" src="{{ asset($category->image) }}" class="image-preview"
                                            alt="Current category image">
                                        <div class="image-overlay">
                                            <i class="bi bi-eye me-1"></i>Current Image
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="edit-form-section form-grid-full" data-section="description">
                            <h3 class="edit-section-title">
                                <i class="bi bi-file-text"></i>Description
                            </h3>
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Category Description
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                    data-original="{{ $category->description }}">{{ old('description', $category->description) }}</textarea>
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
                <button type="submit" form="categoryEditForm" class="update-btn">
                    <i class="bi bi-check-circle me-2"></i>Update Category
                </button>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Changes will be saved and the category will be updated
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
            const form = document.getElementById('categoryEditForm');
            const requiredFields = form.querySelectorAll('[required]');
            let filledFields = 0;

            requiredFields.forEach(field => {
                if (field.value.trim() !== '') {
                    filledFields++;
                }
            });

            const progress = (filledFields / requiredFields.length) * 100;
            document.getElementById('editFormProgress').style.width = progress + '%';
        }


        function trackChanges() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const original = input.getAttribute('data-original');
                if (original !== null) {
                    input.addEventListener('input', function() {
                        const wrapper = this.closest('.mb-3');
                        if (this.value !== original) {
                            this.classList.add('changed-field');
                            if (!wrapper.querySelector('.change-indicator')) {
                                const indicator = document.createElement('div');
                                indicator.className = 'change-indicator';
                                wrapper.style.position = 'relative';
                                wrapper.appendChild(indicator);
                            }
                        } else {
                            this.classList.remove('changed-field');
                            const indicator = wrapper.querySelector('.change-indicator');
                            if (indicator) {
                                indicator.remove();
                            }
                        }
                    });
                }
            });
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

            const sections = document.querySelectorAll('.edit-form-section');
            sections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    section.style.transition = 'all 0.6s ease';
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 200);
            });

            const form = document.getElementById('categoryEditForm');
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
                    if (imagePreview) {
                        imagePreview.src = this.value;
                    } else {

                        const container = document.querySelector('.image-upload-section');
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'image-preview-container';
                        previewContainer.innerHTML = `
                    <img id="image-preview" src="${this.value}" class="image-preview" alt="New category image">
                    <div class="image-overlay">
                        <i class="bi bi-eye me-1"></i>New Image
                    </div>
                `;
                        container.appendChild(previewContainer);
                    }
                }
            });

            const statusSelect = document.getElementById('status');
            statusSelect.addEventListener('change', function() {
                this.className = `form-select status-${this.value}`;
            });


            statusSelect.className = `form-select status-${statusSelect.value}`;

            form.addEventListener('submit', function(e) {
                const submitBtn = document.querySelector('.update-btn');
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Updating Category...';
                submitBtn.disabled = true;
            });

            trackChanges();

            updateProgress();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const lfmButton = document.getElementById('lfm');
            if (lfmButton) {
                lfmButton.addEventListener('click', function(e) {
                    e.preventDefault();


                    const input = document.getElementById(this.dataset.input);
                    const preview = document.getElementById(this.dataset.preview);

                    const demoUrl = '/placeholder.svg?height=300&width=400&text=Updated+Category+Image';
                    input.value = demoUrl;

                    if (preview) {
                        preview.src = demoUrl;
                    } else {

                        const container = document.querySelector('.image-upload-section');
                        const previewContainer = document.createElement('div');
                        previewContainer.className = 'image-preview-container';
                        previewContainer.innerHTML = `
                    <img id="image-preview" src="${demoUrl}" class="image-preview" alt="Updated category image">
                    <div class="image-overlay">
                        <i class="bi bi-eye me-1"></i>Updated Image
                    </div>
                `;
                        container.appendChild(previewContainer);
                    }

                    input.dispatchEvent(new Event('input'));
                });
            }
        });
    </script>
@endsection
