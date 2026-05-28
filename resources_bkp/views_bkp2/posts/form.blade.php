@extends('backend.app')
@section('content')

<!-- Added toaster notification container -->
<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

<div class="form-container min-vh-100">
    <div class="container-fluid py-4">
        <div class="form-card">
            <!-- Form Header -->
            <div class="form-header">
                <h2 class="form-title">
                    <i class="bi bi-plus-circle me-2"></i>Create New Post
                </h2>
                <p class="form-subtitle">Fill in the details below to create a new blog post</p>

                <!-- Progress Bar -->
                <div class="form-progress">
                    <div class="form-progress-bar" id="formProgress"></div>
                </div>
            </div>

            <!-- Form Body -->
            <div class="form-body">
                <form method="POST" action="{{ route('post.store') }}" enctype="multipart/form-data" id="postForm" novalidate>
                    @csrf

                    <!-- Basic Information Section -->
                    <div class="form-section" data-section="basic">
                        <h3 class="section-title">
                            <i class="bi bi-info-circle"></i>Basic Information
                        </h3>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="blog_title" class="form-label">
                                    <i class="bi bi-type me-1"></i>Blog Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="blog_title" id="blog_title"
                                       class="form-control" required onkeyup="generateSlug()"
                                       placeholder="Enter your blog title..." minlength="3" maxlength="255">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Minimum 3 characters, maximum 255 characters</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="slug" class="form-label">
                                    <i class="bi bi-link-45deg me-1"></i>Slug
                                </label>
                                <input type="text" name="slug" id="slug"
                                       class="form-control slug-input" readonly
                                       placeholder="Auto-generated from title">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Auto-generated URL-friendly version</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="blog_heading" class="form-label">
                                    <i class="bi bi-header me-1"></i>Blog Heading <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="blog_heading" id="blog_heading"
                                       class="form-control" required
                                       placeholder="Enter blog heading..." minlength="3" maxlength="255">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Minimum 3 characters, maximum 255 characters</small>
                            </div>
                        </div>
                    </div>

                    <!-- Author & Media Section -->
                    <div class="form-section" data-section="media">
                        <h3 class="section-title">
                            <i class="bi bi-person-badge"></i>Author & Media
                        </h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="created_by_alias" class="form-label">
                                    <i class="bi bi-person me-1"></i>Author Alias <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="created_by_alias" id="created_by_alias"
                                       class="form-control readonly-input" required
                                       value="Krishna Gopal Varshney" readonly minlength="2" maxlength="255">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="intro_image" class="form-label">
                                    <i class="bi bi-image me-1"></i>Intro Image
                                </label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="intro_image" id="intro_image" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label for="intro_image" class="file-input-label">
                                        <i class="bi bi-cloud-upload"></i>
                                        <span>Choose intro image or drag & drop</span>
                                        <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                                    </label>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="form-section" data-section="content">
                        <h3 class="section-title">
                            <i class="bi bi-file-text"></i>Content
                        </h3>
                        <div class="mb-3">
                            <label for="synopsis" class="form-label">
                                <i class="bi bi-card-text me-1"></i>Synopsis <span class="text-danger">*</span>
                            </label>
                            <textarea name="synopsis" id="synopsis" class="form-control" required
                                      placeholder="Write a brief synopsis of your blog post..."
                                      minlength="10" maxlength="1000" rows="4"></textarea>
                            <div class="invalid-feedback"></div>
                            <small class="text-muted character-count">0/1000 characters (minimum 10)</small>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">
                                <i class="bi bi-journal-text me-1"></i>Content <span class="text-danger">*</span>
                            </label>
                            <textarea name="content" id="content" class="form-control" required
                                      placeholder="Write your blog content here..."
                                      minlength="50" rows="8"></textarea>
                            <div class="invalid-feedback"></div>
                            <small class="text-muted character-count">0 characters (minimum 50)</small>
                        </div>
                    </div>

                    <!-- Category & Type Section -->
                    <div class="form-section" data-section="category">
                        <h3 class="section-title">
                            <i class="bi bi-tags"></i>Category & Classification
                        </h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label">
                                    <i class="bi bi-image-fill me-1"></i>Main Image
                                </label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label for="image" class="file-input-label">
                                        <i class="bi bi-cloud-upload"></i>
                                        <span>Choose main image or drag & drop</span>
                                        <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                                    </label>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="category" class="form-label">
                                    <i class="bi bi-bookmark me-1"></i>Category <span class="text-danger">*</span>
                                </label>
                                <select name="category" id="category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    @foreach ($category as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="type" class="form-label">
                                    <i class="bi bi-collection me-1"></i>Type <span class="text-danger">*</span>
                                </label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="news">📰 News</option>
                                    <option value="article">📝 Article</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Publishing Section -->
                    <div class="form-section" data-section="publishing">
                        <h3 class="section-title">
                            <i class="bi bi-gear"></i>Publishing Settings
                        </h3>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="tags" class="form-label">
                                    <i class="bi bi-hash me-1"></i>Tags
                                </label>
                                <input type="text" name="tags" id="tags" class="form-control"
                                       placeholder="e.g., tax, finance, update" maxlength="500">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Separate tags with commas (max 500 characters)</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">
                                    <i class="bi bi-toggle-on me-1"></i>Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="2" class="status-draft">📝 Draft</option>
                                    <option value="1" class="status-published">✅ Published</option>
                                    <option value="3" class="status-unpublished">❌ Unpublished</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="published_at" class="form-label">
                                    <i class="bi bi-calendar-event me-1"></i>Publish Date
                                </label>
                                <input type="datetime-local" name="published_at" id="published_at"
                                       class="form-control">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Leave empty for immediate publishing</small>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Section -->
                    <div class="form-section" data-section="seo">
                        <h3 class="section-title">
                            <i class="bi bi-search"></i>SEO Optimization
                        </h3>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="meta_title" class="form-label">
                                    <i class="bi bi-type-h1 me-1"></i>Meta Title
                                </label>
                                <input type="text" name="meta_title" id="meta_title"
                                       class="form-control" placeholder="SEO title..."
                                       minlength="3" maxlength="60">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted character-count">0/60 characters (recommended: 50-60)</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="meta_keywords" class="form-label">
                                    <i class="bi bi-key me-1"></i>Meta Keywords
                                </label>
                                <input type="text" name="meta_keywords" id="meta_keywords"
                                       class="form-control" placeholder="keyword1, keyword2..." maxlength="255">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted">Separate keywords with commas</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="meta_description" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Meta Description
                                </label>
                                <input type="text" name="meta_description" id="meta_description"
                                       class="form-control" placeholder="Brief description..."
                                       minlength="10" maxlength="160">
                                <div class="invalid-feedback"></div>
                                <small class="text-muted character-count">0/160 characters (recommended: 150-160)</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="meta_image" class="form-label">
                                    <i class="bi bi-image me-1"></i>Meta Image
                                </label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="meta_image" id="meta_image" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label for="meta_image" class="file-input-label">
                                        <i class="bi bi-cloud-upload"></i>
                                        <span>Choose meta image</span>
                                        <small class="d-block mt-1">For social media sharing (max 2MB)</small>
                                    </label>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Submit Section -->
            <div class="submit-section">
                <button type="submit" form="postForm" class="submit-btn" id="submitBtn">
                    <i class="bi bi-check-circle me-2"></i>Create Post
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
</div>

<!-- Enhanced Scripts with toaster notifications -->
<script>
    function showToast(message, type = 'error', duration = 5000) {
        const toastContainer = document.getElementById('toast-container');
        const toastId = 'toast-' + Date.now();

        const toastHtml = `
            <div class="toast align-items-center text-white bg-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'warning'} border-0"
                 role="alert" aria-live="assertive" aria-atomic="true" id="${toastId}">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-${type === 'error' ? 'exclamation-triangle' : type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, { delay: duration });
        toast.show();

        // Remove toast element after it's hidden
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    function showFieldError(fieldName, message) {
        const fieldLabel = getFieldLabel(fieldName);
        showToast(`${fieldLabel}: ${message}`, 'error');
    }

    const validationRules = {
        blog_title: { required: true, minLength: 3, maxLength: 255 },
        blog_heading: { required: true, minLength: 3, maxLength: 255 },
        created_by_alias: { required: true, minLength: 2, maxLength: 255 },
        synopsis: { required: true, minLength: 10, maxLength: 1000 },
        content: { required: true, minLength: 50 },
        category: { required: true },
        type: { required: true },
        status: { required: true },
        meta_title: { minLength: 3, maxLength: 60 },
        meta_description: { minLength: 10, maxLength: 160 },
        meta_keywords: { maxLength: 255 },
        tags: { maxLength: 500 },
        published_at: { dateValidation: true }
    };

    function validateField(field) {
        const fieldName = field.name;
        const value = field.value.trim();
        const rules = validationRules[fieldName];

        if (!rules) return true;

        let isValid = true;
        let errorMessage = '';

        // Required field validation
        if (rules.required && !value) {
            isValid = false;
            errorMessage = 'This field is required';
            showFieldError(fieldName, errorMessage);
        }
        // Minimum length validation
        else if (rules.minLength && value && value.length < rules.minLength) {
            isValid = false;
            errorMessage = `Must be at least ${rules.minLength} characters`;
            showFieldError(fieldName, errorMessage);
        }
        // Maximum length validation
        else if (rules.maxLength && value && value.length > rules.maxLength) {
            isValid = false;
            errorMessage = `Cannot exceed ${rules.maxLength} characters`;
            showFieldError(fieldName, errorMessage);
        }
        // Date validation
        else if (rules.dateValidation && value) {
            const selectedDate = new Date(value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (selectedDate < today) {
                isValid = false;
                errorMessage = 'Cannot be in the past';
                showFieldError(fieldName, errorMessage);
            }
        }
        // Slug validation
        else if (fieldName === 'slug' && value && !/^[a-z0-9-]+$/.test(value)) {
            isValid = false;
            errorMessage = 'Can only contain lowercase letters, numbers, and hyphens';
            showFieldError(fieldName, errorMessage);
        }

        // Update field appearance
        updateFieldValidation(field, isValid, errorMessage);
        return isValid;
    }

    function validateFile(fileInput) {
        const file = fileInput.files[0];
        if (!file) return true;

        let isValid = true;
        let errorMessage = '';
        const fieldLabel = getFieldLabel(fileInput.name);

        // File size validation (2MB = 2048KB)
        if (file.size > 2048 * 1024) {
            isValid = false;
            errorMessage = 'File size cannot exceed 2MB';
            showFieldError(fileInput.name, errorMessage);
        }
        // File type validation
        else if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif'].includes(file.type)) {
            isValid = false;
            errorMessage = 'File must be JPEG, PNG, JPG, or GIF format';
            showFieldError(fileInput.name, errorMessage);
        }

        updateFieldValidation(fileInput, isValid, errorMessage);
        return isValid;
    }

    function getFieldLabel(fieldName) {
        const labels = {
            blog_title: 'Blog Title',
            blog_heading: 'Blog Heading',
            created_by_alias: 'Author Alias',
            synopsis: 'Synopsis',
            content: 'Content',
            category: 'Category',
            type: 'Type',
            status: 'Status',
            meta_title: 'Meta Title',
            meta_description: 'Meta Description',
            meta_keywords: 'Meta Keywords',
            tags: 'Tags',
            intro_image: 'Intro Image',
            image: 'Main Image',
            meta_image: 'Meta Image',
            published_at: 'Publish Date'
        };
        return labels[fieldName] || fieldName.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    }

    function updateFieldValidation(field, isValid, errorMessage) {
        const feedbackElement = field.parentElement.querySelector('.invalid-feedback');

        if (isValid) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            if (feedbackElement) feedbackElement.textContent = '';
        } else {
            field.classList.remove('is-valid');
            field.classList.add('is-invalid');
            if (feedbackElement) feedbackElement.textContent = errorMessage;
        }
    }

    function updateCharacterCount(field) {
        const wrapper = field.parentElement;
        const counter = wrapper.querySelector('.character-count');
        if (!counter) return;

        const length = field.value.length;
        const maxLength = field.getAttribute('maxlength');
        const minLength = field.getAttribute('minlength');

        if (maxLength) {
            counter.textContent = `${length}/${maxLength} characters`;
            if (minLength) {
                counter.textContent += ` (minimum ${minLength})`;
            }
            counter.className = `text-muted character-count ${length > maxLength ? 'text-danger' : ''}`;
        } else if (minLength) {
            counter.textContent = `${length} characters (minimum ${minLength})`;
            counter.className = `text-muted character-count ${length < minLength ? 'text-warning' : ''}`;
        }
    }

    // Slug generator (keeping existing functionality)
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

    // Form progress tracking (keeping existing functionality)
    function updateProgress() {
        const form = document.getElementById('postForm');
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

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize form animations (keeping existing)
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

        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const label = this.nextElementSibling;
                const fileName = this.files[0]?.name;

                // Validate file
                const isValid = validateFile(this);

                if (fileName && isValid) {
                    label.innerHTML = `
                        <i class="bi bi-check-circle text-success"></i>
                        <span class="text-success">${fileName}</span>
                        <small class="d-block mt-1">File selected successfully</small>
                    `;
                    label.style.background = 'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)';
                    label.style.borderColor = '#28a745';
                } else if (fileName && !isValid) {
                    label.innerHTML = `
                        <i class="bi bi-exclamation-circle text-danger"></i>
                        <span class="text-danger">${fileName}</span>
                        <small class="d-block mt-1">Invalid file</small>
                    `;
                    label.style.background = 'linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%)';
                    label.style.borderColor = '#dc3545';
                }
                updateProgress();
            });
        });

        const form = document.getElementById('postForm');
        const inputs = form.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            // Real-time validation
            input.addEventListener('input', function() {
                if (this.type !== 'file') {
                    validateField(this);
                    updateCharacterCount(this);
                }
                updateProgress();
            });

            input.addEventListener('change', function() {
                if (this.type === 'file') {
                    validateFile(this);
                } else {
                    validateField(this);
                }
                updateProgress();
            });

            // Blur validation
            input.addEventListener('blur', function() {
                if (this.type !== 'file') {
                    validateField(this);
                }
            });

            // Initialize character counters
            if (input.hasAttribute('maxlength') || input.hasAttribute('minlength')) {
                updateCharacterCount(input);
            }
        });

        // Auto-fill meta title from blog title (keeping existing)
        document.getElementById('blog_title').addEventListener('input', function() {
            const metaTitle = document.getElementById('meta_title');
            if (!metaTitle.value) {
                metaTitle.value = this.value.substring(0, 60); // Limit to 60 chars
                updateCharacterCount(metaTitle);
            }
        });

        form.addEventListener('submit', function(e) {
            let isFormValid = true;
            const submitBtn = document.getElementById('submitBtn');
            const invalidFields = [];

            inputs.forEach(input => {
                let fieldValid = true;
                if (input.type === 'file') {
                    fieldValid = validateFile(input);
                } else {
                    fieldValid = validateField(input);
                }

                if (!fieldValid) {
                    isFormValid = false;
                    invalidFields.push(getFieldLabel(input.name));
                }
            });

            if (!isFormValid) {
                e.preventDefault();

                if (invalidFields.length === 1) {
                    showToast(`Please fix the error in: ${invalidFields[0]}`, 'error');
                } else if (invalidFields.length > 1) {
                    showToast(`Please fix errors in these fields: ${invalidFields.join(', ')}`, 'error');
                }

                // Scroll to first invalid field
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus();
                }

                return false;
            }

            showToast('Creating post...', 'success', 2000);
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Creating Post...';
            submitBtn.disabled = true;
        });

        updateProgress();
    });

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
            label.style.background = 'linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%)';
            label.style.borderColor = '#667eea';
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
