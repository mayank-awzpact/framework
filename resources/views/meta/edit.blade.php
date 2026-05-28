@extends('backend.app')
@section('content')
    <!-- Added toaster notification container -->
    <div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>

    <!-- Include custom CSS (Bootstrap-only styling helpers) -->
    <link href="{{ asset('css/post-form.css') }}" rel="stylesheet">

    <div class="form-container min-vh-100">
        <div class="container-fluid py-4">
            <div class="form-card">
                <!-- Form Header -->
                <div class="form-header">
                    <h2 class="form-title">
                        <i class="bi bi-pencil-square me-2"></i>Edit Meta
                    </h2>
                    <p class="form-subtitle">Update the meta information for your category</p>

                    <!-- Progress Bar -->
                    <div class="form-progress">
                        <div class="form-progress-bar" id="formProgress"></div>
                    </div>
                </div>

                <!-- Form Body -->
                <div class="form-body">
                    <form method="POST" action="{{ route('meta.update', Crypt::encryptString($meta->id)) }}" id="metaForm"
                        novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Basic Information Section -->
                        <div class="form-section" data-section="basic">
                            <h3 class="section-title">
                                <i class="bi bi-info-circle"></i>Basic Information
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label">
                                        <i class="bi bi-bookmark me-1"></i>Category <span class="text-danger">*</span>
                                    </label>
                                    <select name="category_id" id="category_id" class="form-select" required>
                                        <option value="">Select Category</option>
                                        @foreach ($category as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ $meta->category_id == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                            </div>
                        </div>

                        <!-- Meta Information Section -->
                        <div class="form-section" data-section="meta">
                            <h3 class="section-title">
                                <i class="bi bi-search"></i>Meta Information
                            </h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="meta_title" class="form-label">
                                        <i class="bi bi-type-h1 me-1"></i>Meta Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control" required
                                        value="{{ $meta->meta_title ?? '' }}" placeholder="SEO title..." minlength="3"
                                        maxlength="160">
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted character-count">0/60 characters (recommended: 50-60)</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="meta_description" class="form-label">
                                        <i class="bi bi-card-text me-1"></i>Meta Description <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="meta_description" id="meta_description" class="form-control"
                                        required value="{{ $meta->meta_description ?? '' }}"
                                        placeholder="Brief description..." minlength="10" maxlength="260">
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted character-count">0/160 characters (recommended:
                                        150-160)</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="meta_tags" class="form-label">
                                        <i class="bi bi-hash me-1"></i>Meta Tags <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="meta_tags" id="meta_tags" class="form-control" required
                                        value="{{ $meta->meta_tags ?? '' }}" placeholder="e.g., category, meta, tags"
                                        maxlength="1000">
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Separate tags with commas (max 500 characters)</small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Submit Section -->
                <div class="submit-section">
                    <button type="submit" form="metaForm" class="submit-btn" id="submitBtn">
                        <i class="bi bi-check-circle me-2"></i>Update Meta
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

    <!-- Updated validation and form submission for meta editing -->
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
            category_name: {
                required: true,
                minLength: 2,
                maxLength: 255
            },
            meta_title: {
                required: true,
                minLength: 3,
                maxLength: 160
            },
            meta_description: {
                required: true,
                minLength: 10,
                maxLength: 260
            },
            meta_tags: {
                required: true,
                maxLength: 1000
            }
        };

        function validateField(field) {
            const fieldName = field.name;
            const value = field.value.trim();
            const rules = validationRules[fieldName];

            if (!rules) return true;

            let isValid = true;
            let errorMessage = '';

            if (rules.required && !value) {
                isValid = false;
                errorMessage = 'This field is required';
                showFieldError(fieldName, errorMessage);
            } else if (rules.minLength && value && value.length < rules.minLength) {
                isValid = false;
                errorMessage = `Must be at least ${rules.minLength} characters`;
                showFieldError(fieldName, errorMessage);
            } else if (rules.maxLength && value && value.length > rules.maxLength) {
                isValid = false;
                errorMessage = `Cannot exceed ${rules.maxLength} characters`;
                showFieldError(fieldName, errorMessage);
            }

            updateFieldValidation(field, isValid, errorMessage);
            return isValid;
        }

        function getFieldLabel(fieldName) {
            const labels = {
                category_name: 'Category Name',
                meta_title: 'Meta Title',
                meta_description: 'Meta Description',
                meta_tags: 'Meta Tags'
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

        function updateProgress() {
            const form = document.getElementById('metaForm');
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

            const form = document.getElementById('metaForm');
            const inputs = form.querySelectorAll('input, select, textarea');

            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    validateField(this);
                    updateCharacterCount(this);
                    updateProgress();
                });

                input.addEventListener('change', function() {
                    validateField(this);
                    updateProgress();
                });

                input.addEventListener('blur', function() {
                    validateField(this);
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
                    const fieldValid = validateField(input);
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

                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstInvalid.focus();
                    }

                    return false;
                }

                showToast('Updating meta...', 'success', 2000);
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Updating Meta...';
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
    </script>
@endsection
