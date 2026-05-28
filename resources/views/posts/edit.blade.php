@extends('backend.app')
@section('content')
    <!-- Added toaster notification container -->
    <div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

    <!-- Include custom CSS -->
    <link href="{{ asset('css/postform.css') }}" rel="stylesheet">

    <div class="wizard-container min-vh-100 d-flex flex-column">
        <!-- Wizard Header with title and step indicator -->
        <div class="wizard-header bg-light border-bottom">
            <div class="container-fluid py-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h2 class="form-title mb-1">
                            <i class="bi bi-pencil-square me-2"></i>Edit Post
                        </h2>
                        <p class="form-subtitle mb-0">Step <span id="currentStep">1</span> of 5</p>
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-calendar3 me-1"></i>
                            Created: {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}
                        </small>
                    </div>
                    <div class="col-md-6">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" id="formProgress" role="progressbar" style="width: 20%;"
                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wizard Main Content Area -->
        <div class="wizard-content flex-grow-1 d-flex align-items-center">
            <div class="container-fluid py-5">
                <div class="row justify-content-center">
                    <div class="w-100">
                        <form method="POST" action="{{ route('post.update', Crypt::encryptString($post->id)) }}"
                            enctype="multipart/form-data" id="editPostForm" novalidate>
                            @csrf

                            <!-- Step 1: Basic Information -->
                            <div class="wizard-step active" id="step-1" data-step="1">
                                <h3 class="section-title mb-4">
                                    <span class="step-badge">1</span>
                                    <i class="bi bi-info-circle me-2"></i>Basic Information
                                </h3>
                                <div class="form-card-inner">
                                    <div class="mb-4">
                                        <label for="blog_title" class="form-label">
                                            <i class="bi bi-type me-1"></i>Blog Title <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="blog_title" id="blog_title" class="form-control"
                                            required onkeyup="generateSlug()" placeholder="Enter your blog title..."
                                            minlength="3" maxlength="255"
                                            value="{{ old('blog_title', $post->blog_title) }}"
                                            data-original="{{ $post->blog_title }}">
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted d-block mt-2">Minimum 3 characters, maximum 255
                                            characters</small>
                                    </div>
                                    <div class="mb-4">
                                        <label for="slug" class="form-label">
                                            <i class="bi bi-link-45deg me-1"></i>Slug
                                        </label>
                                        <input type="text" name="slug" id="slug" class="form-control slug-input"
                                            readonly placeholder="Auto-generated from title"
                                            value="{{ old('slug', $post->slug) }}" data-original="{{ $post->slug }}">
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted d-block mt-2">Auto-generated URL-friendly version</small>
                                    </div>
                                    <div class="mb-4">
                                        <label for="blog_heading" class="form-label">
                                            <i class="bi bi-header me-1"></i>Blog Heading <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="blog_heading" id="blog_heading" class="form-control"
                                            required placeholder="Enter blog heading..." minlength="3" maxlength="255"
                                            value="{{ old('blog_heading', $post->blog_heading) }}"
                                            data-original="{{ $post->blog_heading }}">
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted d-block mt-2">Minimum 3 characters, maximum 255
                                            characters</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 2: Author & Media -->
                            <div class="wizard-step" id="step-2" data-step="2">
                                <h3 class="section-title mb-4">
                                    <span class="step-badge">2</span>
                                    <i class="bi bi-person-badge me-2"></i>Author & Media
                                </h3>
                                <div class="form-card-inner">
                                    <div class="mb-4">
                                        <label for="created_by_alias" class="form-label">
                                            <i class="bi bi-person me-1"></i>Author Alias <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="created_by_alias" id="created_by_alias"
                                            class="form-control readonly-input" required
                                            value="{{ old('created_by_alias', $post->created_by_alias ?? 'Krishna Gopal Varshney') }}"
                                            readonly minlength="2" maxlength="255"
                                            data-original="{{ $post->created_by_alias ?? 'Krishna Gopal Varshney' }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="intro_image" class="form-label">
                                            <i class="bi bi-image me-1"></i>Intro Image(570*400 px)
                                        </label>
                                        <div class="file-input-wrapper">
                                            <input type="file" name="intro_image" id="intro_image"
                                                accept="image/jpeg,image/png,image/jpg,image/gif"
                                                data-original="{{ $post->intro_image ?? '' }}">
                                            <label for="intro_image" class="file-input-label">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Choose new intro image or drag & drop</span>
                                                <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                                            </label>
                                        </div>
                                        @if ($post->intro_image)
                                            <div class="image-preview-container mt-3">
                                                <img src="{{ asset('storage/' . $post->intro_image) }}"
                                                    class="img-fluid image-preview" alt="Current intro image"
                                                    style="max-height: 250px;">
                                                <div class="image-overlay">
                                                    <i class="bi bi-eye me-1"></i>Current Image
                                                </div>
                                            </div>
                                        @endif
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3: Content -->
                            <div class="wizard-step" id="step-3" data-step="3">
                                <h3 class="section-title mb-4">
                                    <span class="step-badge">3</span>
                                    <i class="bi bi-file-text me-2"></i>Content
                                </h3>
                                <div class="form-card-inner">
                                    <div class="mb-4">
                                        <label for="synopsis" class="form-label">
                                            <i class="bi bi-card-text me-1"></i>Synopsis <span
                                                class="text-danger">*</span>
                                        </label>
                                        <textarea name="synopsis" id="synopsis" class="form-control" required
                                            placeholder="Write a brief synopsis of your blog post..." minlength="10" maxlength="1000" rows="4"
                                            data-original="{{ $post->synopsis }}">{{ old('synopsis', $post->synopsis) }}</textarea>
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted character-count d-block mt-2">0/1000 characters</small>
                                    </div>
                                    <div class="mb-4">
                                        <label for="content" class="form-label">
                                            <i class="bi bi-journal-text me-1"></i>Content <span
                                                class="text-danger">*</span>
                                        </label>
                                        <textarea name="content" id="content" class="form-control" required placeholder="Write your blog content here..."
                                            minlength="50" rows="8" data-summernote-field="true" data-original="{{ $post->content }}">{{ old('content', $post->content) }}</textarea>
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted character-count d-block mt-2">0 characters (minimum
                                            50)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 4: Category & Publishing -->
                            <div class="wizard-step" id="step-4" data-step="4">
                                <h3 class="section-title mb-4">
                                    <span class="step-badge">4</span>
                                    <i class="bi bi-tags me-2"></i>Category & Classification
                                </h3>
                                <div class="form-card-inner">
                                    <div class="mb-4">
                                        <label for="image" class="form-label">
                                            <i class="bi bi-image-fill me-1"></i>Main Image(1900*627 px)
                                        </label>
                                        <div class="file-input-wrapper">
                                            <input type="file" name="image" id="image"
                                                accept="image/jpeg,image/png,image/jpg,image/gif"
                                                data-original="{{ $post->image ?? '' }}">
                                            <label for="image" class="file-input-label">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Choose new main image or drag & drop</span>
                                                <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                                            </label>
                                        </div>
                                        @if ($post->image)
                                            <div class="image-preview-container mt-3">
                                                <img src="{{ asset('storage/' . $post->image) }}"
                                                    class="img-fluid image-preview" alt="Current main image"
                                                    style="max-height: 250px;">
                                                <div class="image-overlay">
                                                    <i class="bi bi-eye me-1"></i>Current Image
                                                </div>
                                            </div>
                                        @endif
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="category" class="form-label">
                                            <i class="bi bi-bookmark me-1"></i>Category <span class="text-danger">*</span>
                                        </label>
                                        <select name="category" id="category" class="form-select" required
                                            data-original="{{ $post->category }}">
                                            <option value="">Select Category</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ old('category', $post->category) == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="mb-4">
                                        <h5 class="mb-3"><i class="bi bi-gear me-2"></i>Publishing Settings</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="tags" class="form-label">
                                                    <i class="bi bi-hash me-1"></i>Tags
                                                </label>
                                                <input type="text" name="tags" id="tags" class="form-control"
                                                    placeholder="e.g., tax, finance, update" maxlength="500"
                                                    value="{{ old('tags', $post->tags) }}"
                                                    data-original="{{ $post->tags }}">
                                                <div class="invalid-feedback"></div>
                                                <small class="text-muted d-block mt-2">Separate tags with commas</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="status" class="form-label">
                                                    <i class="bi bi-toggle-on me-1"></i>Status <span
                                                        class="text-danger">*</span>
                                                </label>
                                                <select name="status" id="status" class="form-select" required
                                                    data-original="{{ $post->status }}">
                                                    <option value="2"
                                                        {{ old('status', $post->status) == 2 ? 'selected' : '' }}>📝 Draft
                                                    </option>
                                                    <option value="1"
                                                        {{ old('status', $post->status) == 1 ? 'selected' : '' }}>✅
                                                        Published</option>
                                                    <option value="3"
                                                        {{ old('status', $post->status) == 3 ? 'selected' : '' }}>❌
                                                        Unpublished</option>
                                                </select>
                                                <div class="invalid-feedback"></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="published_at" class="form-label">
                                                <i class="bi bi-calendar-event me-1"></i>Publish Date
                                            </label>
                                            <input type="datetime-local" name="published_at" id="published_at"
                                                class="form-control"
                                                value="{{ old('published_at', \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i')) }}"
                                                data-original="{{ \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') }}">
                                            <div class="invalid-feedback"></div>
                                            <small class="text-muted d-block mt-2">Leave empty for immediate
                                                publishing</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 5: SEO Optimization -->
                            <div class="wizard-step" id="step-5" data-step="5">
                                <h3 class="section-title mb-4">
                                    <span class="step-badge">5</span>
                                    <i class="bi bi-search me-2"></i>SEO Optimization
                                </h3>
                                <div class="form-card-inner">
                                    <div class="mb-4">
                                        <label for="meta_title" class="form-label">
                                            <i class="bi bi-type-h1 me-1"></i>Meta Title
                                        </label>
                                        <input type="text" name="meta_title" id="meta_title" class="form-control"
                                            placeholder="SEO title..." minlength="3" maxlength="160"
                                            value="{{ old('meta_title', $post->meta_title) }}"
                                            data-original="{{ $post->meta_title }}">
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted character-count d-block mt-2">0/160 characters</small>
                                    </div>
                                    <div class="mb-4">
                                        <label for="meta_keywords" class="form-label">
                                            <i class="bi bi-key me-1"></i>Meta Keywords
                                        </label>
                                        <input type="text" name="meta_keywords" id="meta_keywords"
                                            class="form-control" placeholder="keyword1, keyword2..." maxlength="255"
                                            value="{{ old('meta_keywords', $post->meta_keywords) }}"
                                            data-original="{{ $post->meta_keywords }}">
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted d-block mt-2">Separate keywords with commas</small>
                                    </div>
                                    <div class="mb-4">
                                        <label for="meta_description" class="form-label">
                                            <i class="bi bi-card-text me-1"></i>Meta Description
                                        </label>
                                        <input type="text" name="meta_description" id="meta_description"
                                            class="form-control" placeholder="Brief description..." minlength="10"
                                            maxlength="260"
                                            value="{{ old('meta_description', $post->meta_description) }}"
                                            data-original="{{ $post->meta_description }}">
                                        <div class="invalid-feedback"></div>
                                        <small class="text-muted character-count d-block mt-2">0/260 characters</small>
                                    </div>
                                    <div class="mb-4">
                                        <label for="meta_image" class="form-label">
                                            <i class="bi bi-image me-1"></i>Meta Image
                                        </label>
                                        <div class="file-input-wrapper">
                                            <input type="file" name="meta_image" id="meta_image"
                                                accept="image/jpeg,image/png,image/jpg,image/gif"
                                                data-original="{{ $post->meta_image ?? '' }}">
                                            <label for="meta_image" class="file-input-label">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Choose meta image</span>
                                                <small class="d-block mt-1">For social media sharing (max 2MB)</small>
                                            </label>
                                        </div>
                                        @if ($post->meta_image)
                                            <div class="image-preview-container mt-3">
                                                <img src="{{ asset('storage/' . $post->meta_image) }}"
                                                    class="img-fluid image-preview" alt="Current meta image"
                                                    style="max-height: 250px;">
                                                <div class="image-overlay">
                                                    <i class="bi bi-eye me-1"></i>Current Meta Image
                                                </div>
                                            </div>
                                        @endif
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Wizard Navigation Buttons -->
                            <div class="wizard-footer mt-5 pt-4 border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <button type="button" class="btn btn-secondary btn-lg" id="prevBtn"
                                        onclick="changeStep(-1)" style="display: none;">
                                        <i class="bi bi-chevron-left me-2"></i>Previous
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-lg" id="nextBtn"
                                        onclick="changeStep(1)">
                                        Next <i class="bi bi-chevron-right ms-2"></i>
                                    </button>
                                    <button type="submit" class="btn btn-success btn-lg" id="submitBtn"
                                        style="display: none;">
                                        <i class="bi bi-check-circle me-2"></i>Update Post
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-3 text-center">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Make sure all required fields are filled before updating
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summernote initialization -->
    <script>
        window.addEventListener('load', function() {
            if (typeof $ !== 'undefined' && typeof $.fn.summernote !== 'undefined') {
                $('#content').summernote({
                    height: 300,
                    placeholder: 'Write your blog content here...',
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough', 'superscript', 'subscript']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    callbacks: {
                        onChange: function(contents, $editable) {
                            const contentField = document.getElementById('content');
                            contentField.value = contents;
                            updateCharacterCount(contentField);
                            updateProgress();
                            validateField(contentField);
                        }
                    }
                });
            }
        });
    </script>

    <!-- Enhanced Scripts with wizard functionality, change tracking, and validation -->
    <script>
        let currentStep = 1;
        const totalSteps = 5;

        function showStep(step) {
            if (step < 1) step = 1;
            if (step > totalSteps) step = totalSteps;

            document.querySelectorAll('.wizard-step').forEach(el => {
                el.classList.remove('active');
            });

            document.getElementById(`step-${step}`).classList.add('active');
            document.getElementById('currentStep').textContent = step;

            updateProgress();
            updateNavigationButtons();

            document.querySelector('.wizard-content').scrollIntoView({
                behavior: 'smooth'
            });
        }

        function changeStep(direction) {
            const nextStep = currentStep + direction;

            if (direction === 1) {
                if (!validateStep(currentStep)) {
                    showToast('Please fill in all required fields before proceeding', 'error');
                    return;
                }
            }

            currentStep = nextStep;
            showStep(currentStep);
        }

        function validateStep(step) {
            const stepElement = document.getElementById(`step-${step}`);
            const requiredFields = stepElement.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!validateField(field)) {
                    isValid = false;
                }
            });

            return isValid;
        }

        function updateNavigationButtons() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            if (currentStep === 1) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'inline-block';
            }

            if (currentStep === totalSteps) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-block';
            } else {
                nextBtn.style.display = 'inline-block';
                submitBtn.style.display = 'none';
            }
        }

        function showToast(message, type = 'error', duration = 5000) {
            const toastContainer = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();

            const bgClass = {
                'error': 'bg-danger',
                'success': 'bg-success',
                'warning': 'bg-warning',
                'info': 'bg-info'
            } [type] || 'bg-danger';

            const iconClass = {
                'error': 'exclamation-triangle',
                'success': 'check-circle',
                'warning': 'exclamation-triangle',
                'info': 'info-circle'
            } [type] || 'exclamation-triangle';

            const toastHtml = `
            <div class="toast align-items-center text-white ${bgClass} border-0"
                 role="alert" aria-live="assertive" aria-atomic="true" id="${toastId}">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-${iconClass} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

            toastContainer.insertAdjacentHTML('beforeend', toastHtml);
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                delay: duration
            });
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        }

        function showFieldError(fieldName, message) {
            const fieldLabel = getFieldLabel(fieldName);
            showToast(`${fieldLabel}: ${message}`, 'error');
        }

        const validationRules = {
            blog_title: {
                required: true,
                minLength: 3,
                maxLength: 255
            },
            blog_heading: {
                required: true,
                minLength: 3,
                maxLength: 255
            },
            created_by_alias: {
                required: true,
                minLength: 2,
                maxLength: 255
            },
            synopsis: {
                required: true,
                minLength: 10,
                maxLength: 1000
            },
            content: {
                required: true,
                minLength: 50
            },
            category: {
                required: true
            },
            status: {
                required: true
            },
            meta_title: {
                minLength: 3,
                maxLength: 260
            },
            meta_description: {
                minLength: 10,
                maxLength: 360
            },
            meta_keywords: {
                maxLength: 255
            },
            tags: {
                maxLength: 500
            },
            published_at: {
                dateValidation: true
            }
        };

        function getSummernoteContent(fieldId) {
            if (typeof $ !== 'undefined' && $(fieldId).summernote) {
                return $('#' + fieldId).summernote('code');
            }
            return document.getElementById(fieldId).value;
        }

        function validateField(field) {
            const fieldName = field.name;
            let value = field.value.trim();

            if (fieldName === 'content' && field.dataset.summernoteField === 'true') {
                const summernoteContent = getSummernoteContent(field.id);
                value = summernoteContent.replace(/<[^>]*>/g, '').trim();
            }

            const rules = validationRules[fieldName];

            if (!rules) return true;

            let isValid = true;
            let errorMessage = '';

            if (rules.required && !value) {
                isValid = false;
                errorMessage = 'This field is required';
            } else if (rules.minLength && value && value.length < rules.minLength) {
                isValid = false;
                errorMessage = `Must be at least ${rules.minLength} characters`;
            } else if (rules.maxLength && value && value.length > rules.maxLength) {
                isValid = false;
                errorMessage = `Cannot exceed ${rules.maxLength} characters`;
            } else if (rules.dateValidation && value) {
                const selectedDate = new Date(value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                const originalValue = field.getAttribute('data-original');
                const originalDate = originalValue ? new Date(originalValue) : null;

                const isEditingOldPost = originalDate && originalDate < today;

                if (!isEditingOldPost && selectedDate < today) {
                    isValid = false;
                    errorMessage = 'Cannot be in the past';
                }
            } else if (fieldName === 'slug' && value && !/^[a-z0-9-]+$/.test(value)) {
                isValid = false;
                errorMessage = 'Can only contain lowercase letters, numbers, and hyphens';
            }

            updateFieldValidation(field, isValid, errorMessage);

            if (!isValid && field.dataset.blurred === 'true') {
                showFieldError(fieldName, errorMessage);
            }

            return isValid;
        }

        function validateFile(fileInput) {
            const file = fileInput.files[0];
            if (!file) return true;

            let isValid = true;
            let errorMessage = '';

            if (file.size > 2048 * 1024) {
                isValid = false;
                errorMessage = 'File size cannot exceed 2MB';
            } else if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif'].includes(file.type)) {
                isValid = false;
                errorMessage = 'File must be JPEG, PNG, JPG, or GIF format';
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

            let length = field.value.length;

            if (field.name === 'content' && field.dataset.summernoteField === 'true') {
                const summernoteContent = getSummernoteContent(field.id);
                length = summernoteContent.replace(/<[^>]*>/g, '').trim().length;
            }

            const maxLength = field.getAttribute('maxlength');

            if (maxLength) {
                counter.textContent = `${length}/${maxLength} characters`;
                counter.className = `text-muted character-count ${length > maxLength ? 'text-danger' : ''}`;
            } else {
                counter.textContent = `${length} characters (minimum 50)`;
                counter.className = 'text-muted character-count';
            }
        }

        function generateSlug() {
            let title = document.getElementById('blog_title').value;
            let slug = title
                .toLowerCase()
                .replace(/[^a-z0-9\u0900-\u097F\s-]/g, '')
                .replace(/\s+/g, '-')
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
                let value = field.value.trim();
                if (field.name === 'content' && field.dataset.summernoteField === 'true') {
                    value = getSummernoteContent(field.id).replace(/<[^>]*>/g, '').trim();
                }
                if (value !== '') {
                    filledFields++;
                }
            });

            const progress = (filledFields / requiredFields.length) * 100;
            document.getElementById('formProgress').style.width = progress + '%';
        }

        function trackChanges() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                const original = input.getAttribute('data-original');
                if (original !== null) {
                    input.addEventListener('input', function() {
                        const parent = this.closest('.mb-4') || this.closest('.mb-3');
                        if (!parent) return;

                        let currentValue = this.value;
                        if (this.name === 'content' && this.dataset.summernoteField === 'true') {
                            currentValue = getSummernoteContent(this.id);
                        }

                        if (currentValue !== original) {
                            this.classList.add('changed-field');
                            if (!parent.querySelector('.change-indicator')) {
                                const indicator = document.createElement('div');
                                indicator.className = 'change-indicator';
                                parent.style.position = 'relative';
                                parent.appendChild(indicator);
                            }
                        } else {
                            this.classList.remove('changed-field');
                            const indicator = parent.querySelector('.change-indicator');
                            if (indicator) {
                                indicator.remove();
                            }
                        }
                    });
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            showStep(1);
            trackChanges();

            const fileInputs = document.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const label = this.nextElementSibling;
                    const fileName = this.files[0]?.name;
                    const isValid = validateFile(this);

                    if (fileName && isValid) {
                        label.innerHTML = `
                        <i class="bi bi-check-circle text-success"></i>
                        <span class="text-success">${fileName}</span>
                        <small class="d-block mt-1">File selected successfully</small>
                    `;
                        label.style.background =
                            'linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%)';
                        label.style.borderColor = '#28a745';
                    } else if (fileName && !isValid) {
                        label.innerHTML = `
                        <i class="bi bi-exclamation-circle text-danger"></i>
                        <span class="text-danger">${fileName}</span>
                        <small class="d-block mt-1">Invalid file - Please select a valid image</small>
                    `;
                        label.style.background =
                            'linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%)';
                        label.style.borderColor = '#dc3545';
                    } else {
                        label.innerHTML = `
                        <i class="bi bi-cloud-upload"></i>
                        <span>Choose file or drag & drop</span>
                        <small class="d-block mt-1">PNG, JPG, GIF up to 2MB</small>
                    `;
                        label.style.background =
                            'linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%)';
                        label.style.borderColor = '#cbd5e1';
                    }
                    updateProgress();
                });
            });

            const form = document.getElementById('editPostForm');
            const inputs = form.querySelectorAll('input, select, textarea');

            inputs.forEach(input => {
                if (input.name === 'content' && input.dataset.summernoteField === 'true') {
                    return;
                }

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

                input.addEventListener('blur', function() {
                    if (this.type !== 'file') {
                        this.dataset.blurred = 'true';
                        validateField(this);
                    }
                });

                if (input.hasAttribute('maxlength') || input.hasAttribute('minlength')) {
                    updateCharacterCount(input);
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
                        showToast(`Please fix errors in these fields: ${invalidFields.join(', ')}`,
                            'error');
                    }

                    return false;
                }

                showToast('Updating post...', 'success', 2000);
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Updating Post...';
                submitBtn.disabled = true;
            });

            form.addEventListener('keydown', function(event) {
                const target = event.target;
                if (
                    event.key === 'Enter' &&
                    target.getAttribute('type') !== 'submit' &&
                    target.tagName !== 'TEXTAREA'
                ) {
                    event.preventDefault();
                }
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
