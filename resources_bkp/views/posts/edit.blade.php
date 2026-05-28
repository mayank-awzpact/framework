@extends('backend.app')

@section('content')
    <div class="edit-form-container">
        <div class="container py-4">
            <div class="edit-form-card">
                <div class="edit-form-header">
                    <h2 class="edit-form-title">
                        <i class="bi bi-pencil-square me-2"></i>Edit Post
                    </h2>
                    <p class="edit-form-subtitle">Update your blog post details</p>
                    <div class="text-center">
                        <span class="post-info-badge">
                            <i class="bi bi-calendar3 me-1"></i>
                            Created: {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}
                        </span>
                    </div>
                    <div class="edit-progress">
                        <div class="edit-progress-bar" id="editFormProgress"></div>
                    </div>
                </div>

                <div class="edit-form-body">
                    <form method="POST" action="{{ route('post.update', Crypt::encryptString($post->id)) }}"
                        enctype="multipart/form-data" id="editPostForm">
                        @csrf

                        <!-- Basic Information Section -->
                        <div class="edit-form-section" data-section="basic">
                            <h3 class="edit-section-title">
                                <i class="bi bi-info-circle"></i>Basic Information
                            </h3>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="blog_title" class="form-label">
                                        <i class="bi bi-type me-1"></i>Blog Title
                                    </label>
                                    <input type="text" name="blog_title" id="blog_title" class="form-control" required
                                        value="{{ old('blog_title', $post->blog_title) }}" onkeyup="generateSlug()"
                                        data-original="{{ $post->blog_title }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="slug" class="form-label">
                                        <i class="bi bi-link-45deg me-1"></i>Slug
                                    </label>
                                    <input type="text" name="slug" id="slug" class="form-control slug-input"
                                        readonly value="{{ old('slug', $post->slug) }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="blog_heading" class="form-label">
                                        <i class="bi bi-header me-1"></i>Blog Heading
                                    </label>
                                    <input type="text" name="blog_heading" id="blog_heading" class="form-control"
                                        required value="{{ old('blog_heading', $post->blog_heading) }}"
                                        data-original="{{ $post->blog_heading }}">
                                </div>
                            </div>
                        </div>

                        <!-- Author & Media Section -->
                        <div class="edit-form-section" data-section="media">
                            <h3 class="edit-section-title">
                                <i class="bi bi-person-badge"></i>Author & Media
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="created_by_alias" class="form-label">
                                        <i class="bi bi-person me-1"></i>Author Alias
                                    </label>
                                    <input type="text" name="created_by_alias" id="created_by_alias"
                                        class="form-control readonly-input" value="Krishna Gopal Varshney" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="intro_image" class="form-label">
                                        <i class="bi bi-image me-1"></i>Intro Image
                                    </label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="intro_image" id="intro_image" accept="image/*">
                                        <label for="intro_image" class="file-input-label">
                                            <i class="bi bi-cloud-upload"></i>
                                            <span>Choose new intro image or drag & drop</span>
                                            <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                                        </label>
                                    </div>
                                    @if ($post->intro_image)
                                        <div class="image-preview-container">
                                            <img src="{{ asset('storage/' . $post->intro_image) }}"
                                                class="img-fluid image-preview" alt="Current intro image">
                                            <div class="image-overlay">
                                                <i class="bi bi-eye me-1"></i>Current Image
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="edit-form-section" data-section="content">
                            <h3 class="edit-section-title">
                                <i class="bi bi-file-text"></i>Content
                            </h3>
                            <div class="mb-3">
                                <label for="synopsis" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Synopsis
                                </label>
                                <textarea name="synopsis" id="synopsis" class="form-control" required data-original="{{ $post->synopsis }}">{{ old('synopsis', $post->synopsis) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">
                                    <i class="bi bi-journal-text me-1"></i>Content
                                </label>
                                <textarea name="content" id="content" class="form-control" required style="min-height: 300px;"
                                    data-original="{{ $post->content }}">{{ old('content', $post->content) }}</textarea>
                            </div>
                        </div>

                        <!-- Category & Classification Section -->
                        <div class="edit-form-section" data-section="category">
                            <h3 class="edit-section-title">
                                <i class="bi bi-tags"></i>Category & Classification
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="image" class="form-label">
                                        <i class="bi bi-image-fill me-1"></i>Main Image
                                    </label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="image" accept="image/*">
                                        <label for="image" class="file-input-label">
                                            <i class="bi bi-cloud-upload"></i>
                                            <span>Choose new main image or drag & drop</span>
                                            <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                                        </label>
                                    </div>
                                    @if ($post->image)
                                        <div class="image-preview-container">
                                            <img src="{{ asset('storage/' . $post->image) }}"
                                                class="img-fluid image-preview" alt="Current main image">
                                            <div class="image-overlay">
                                                <i class="bi bi-eye me-1"></i>Current Image
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label for="category" class="form-label">
                                        <i class="bi bi-bookmark me-1"></i>Category
                                    </label>
                                    <select name="category" id="category" class="form-select select2" required
                                        data-original="{{ $post->category }}">
                                        <option value="">Select Category</option>
                                        @foreach ($category as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category', $post->category) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- <div class="col-md-3 mb-3">
                                    <label for="type" class="form-label">
                                        <i class="bi bi-collection me-1"></i>Type
                                    </label>
                                    <select name="type" id="type" class="form-select" required
                                        data-original="{{ $post->type }}">
                                        <option value="">Select Type</option>
                                        <option value="1" {{ old('type', $post->type) == 1 ? 'selected' : '' }}>📰
                                            News</option>
                                        <option value="2" {{ old('type', $post->type) == 2 ? 'selected' : '' }}>📝
                                            Article</option>
                                    </select>
                                </div> --}}
                            </div>
                        </div>

                        <!-- Publishing Settings Section -->
                        <div class="edit-form-section" data-section="publishing">
                            <h3 class="edit-section-title">
                                <i class="bi bi-gear"></i>Publishing Settings
                            </h3>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="tags" class="form-label">
                                        <i class="bi bi-hash me-1"></i>Tags
                                    </label>
                                    <select name="tags" id="tags" class="form-select select2" multiple
                                        data-original="{{ $post->tags }}">
                                        @foreach ($post_tags as $tag)
                                            <option value="{{ $tag->name }}"
                                                {{ in_array($tag->name, old('tags', explode(',', $post->tags))) ? 'selected' : '' }}>
                                                {{ $tag->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Select multiple tags</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="status" class="form-label">
                                        <i class="bi bi-toggle-on me-1"></i>Status
                                    </label>
                                    <select name="status" id="status" class="form-select" required
                                        data-original="{{ $post->status }}">
                                        <option value="2" class="status-draft"
                                            {{ old('status', $post->status) == 2 ? 'selected' : '' }}>📝 Draft</option>
                                        <option value="1" class="status-published"
                                            {{ old('status', $post->status) == 1 ? 'selected' : '' }}>✅ Published</option>
                                        <option value="3" class="status-unpublished"
                                            {{ old('status', $post->status) == 3 ? 'selected' : '' }}>❌ Unpublished
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="published_at" class="form-label">
                                        <i class="bi bi-calendar-event me-1"></i>Publish Date
                                    </label>
                                    <input type="datetime-local" name="published_at" id="published_at"
                                        class="form-control"
                                        value="{{ old('published_at', \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i')) }}"
                                        data-original="{{ \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') }}">
                                </div>
                            </div>
                        </div>

                        <!-- SEO & Meta Information Section -->
                        <div class="edit-form-section" data-section="meta">
                            <h3 class="edit-section-title">
                                <i class="bi bi-search"></i>SEO & Meta Information
                            </h3>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="meta_title" class="form-label">
                                        <i class="bi bi-type-h1 me-1"></i>Meta Title
                                    </label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control"
                                        value="{{ old('meta_title', $post->meta_title) }}" placeholder="SEO title..."
                                        data-original="{{ $post->meta_title }}">
                                    <small class="text-muted">Recommended: 50-60 characters</small>
                                    <small class="character-count text-muted mt-1 d-block" id="meta_title_count"></small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="meta_keywords" class="form-label">
                                        <i class="bi bi-key me-1"></i>Meta Keywords
                                    </label>
                                    <input type="text" name="meta_keywords" id="meta_keywords" class="form-control"
                                        value="{{ old('meta_keywords', $post->meta_keywords) }}"
                                        placeholder="keyword1, keyword2..." data-original="{{ $post->meta_keywords }}">
                                    <small class="text-muted">Separate keywords with commas</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="meta_description" class="form-label">
                                        <i class="bi bi-card-text me-1"></i>Meta Description
                                    </label>
                                    <textarea name="meta_description" id="meta_description" class="form-control" rows="3"
                                        placeholder="Brief description for search engines..." data-original="{{ $post->meta_description }}">{{ old('meta_description', $post->meta_description) }}</textarea>
                                    <small class="text-muted">Recommended: 150-160 characters</small>
                                    <small class="character-count text-muted mt-1 d-block"
                                        id="meta_description_count"></small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="meta_image" class="form-label">
                                        <i class="bi bi-image me-1"></i>Meta Image
                                    </label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="meta_image" id="meta_image" accept="image/*">
                                        <label for="meta_image" class="file-input-label">
                                            <i class="bi bi-cloud-upload"></i>
                                            <span>Choose new meta image</span>
                                            <small class="d-block mt-1">For social media sharing (1200x630px
                                                recommended)</small>
                                        </label>
                                    </div>
                                    @if ($post->meta_image)
                                        <div class="image-preview-container">
                                            <img src="{{ asset('storage/' . $post->meta_image) }}"
                                                class="img-fluid image-preview" alt="Current meta image">
                                            <div class="image-overlay">
                                                <i class="bi bi-eye me-1"></i>Current Meta Image
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Submit Section -->
                <div class="submit-section">
                    <button type="submit" form="editPostForm" class="update-btn">
                        <i class="bi bi-check-circle me-2"></i>Update Post
                    </button>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Changes will be saved and the post will be updated
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <script>
            function generateSlug() {
                let title = document.getElementById('blog_title').value;
                let slug = title.toLowerCase()
                    .replace(/[^a-z0-9\s&-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/&/g, '-and-')
                    .replace(/-+/g, '-')
                    .replace(/^-|-$/g, '');
                document.getElementById('slug').value = slug;
                updateProgress();
            }

            function updateProgress() {
                const form = document.getElementById('editPostForm');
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

            function addCharacterCount(element, maxLength, counterId) {
                const counter = document.getElementById(counterId);

                function updateCount() {
                    const length = element.value.length;
                    counter.textContent = `${length}/${maxLength} characters`;
                    counter.className = `character-count mt-1 d-block ${length > maxLength ? 'text-danger' : 'text-muted'}`;
                }

                element.addEventListener('input', updateCount);
                updateCount();
            }

            $(document).ready(function() {
                // Initialize Select2
                $('.select2').select2({
                    placeholder: "Select...",
                    allowClear: true,
                    width: '100%'
                });

                // Section animations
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

                // File input handling
                const fileInputs = document.querySelectorAll('input[type="file"]');
                fileInputs.forEach(input => {
                    input.addEventListener('change', function() {
                        const label = this.nextElementSibling;
                        const fileName = this.files[0]?.name;
                        if (fileName) {
                            label.innerHTML = `
                            <i class="bi bi-check-circle text-success"></i>
                            <span class="text-success">${fileName}</span>
                            <small class="d-block mt-1">New file selected</small>
                        `;
                            label.style.background =
                            'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)';
                            label.style.borderColor = '#28a745';
                        }
                    });
                });

                // Form validation and progress
                const form = document.getElementById('editPostForm');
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

                // Character count for meta fields
                const metaTitle = document.getElementById('meta_title');
                const metaDescription = document.getElementById('meta_description');

                if (metaTitle) addCharacterCount(metaTitle, 60, 'meta_title_count');
                if (metaDescription) addCharacterCount(metaDescription, 160, 'meta_description_count');

                // Auto-fill meta title from blog title if meta title is empty
                document.getElementById('blog_title').addEventListener('input', function() {
                    const metaTitleField = document.getElementById('meta_title');
                    if (!metaTitleField.value.trim()) {
                        metaTitleField.value = this.value;
                    }
                });

                // Form submission
                form.addEventListener('submit', function(e) {
                    const submitBtn = document.querySelector('.update-btn');
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Updating Post...';
                    submitBtn.disabled = true;
                });

                // Initialize functions
                trackChanges();
                updateProgress();
            });

            // Drag and drop functionality
            document.querySelectorAll('.file-input-label').forEach(label => {
                const input = label.previousElementSibling;

                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    label.addEventListener(eventName, preventDefaults, false);
                });

                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                ['dragenter', 'dragover'].forEach(eventName => {
                    label.addEventListener(eventName, highlight, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    label.addEventListener(eventName, unhighlight, false);
                });

                function highlight(e) {
                    label.style.background = 'linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%)';
                    label.style.borderColor = '#f093fb';
                    label.style.transform = 'scale(1.02)';
                }

                function unhighlight(e) {
                    label.style.background = 'linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%)';
                    label.style.borderColor = '#dee2e6';
                    label.style.transform = 'scale(1)';
                }

                label.addEventListener('drop', handleDrop, false);

                function handleDrop(e) {
                    const dt = e.dataTransfer;
                    const files = dt.files;
                    input.files = files;
                    input.dispatchEvent(new Event('change'));
                }
            });
        </script>
@endsection


