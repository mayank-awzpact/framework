@extends('backend.app')
@section('content')

<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 11000;"></div>
<link href="{{ asset('css/post-form.css') }}" rel="stylesheet">

<div class="form-container min-vh-100">
    <div class="container-fluid py-4">
        <div class="form-card">
            <div class="form-header">
                <h2 class="form-title">
                    <i class="bi bi-plus-circle me-2"></i>Create New Meta Record
                </h2>
                <p class="form-subtitle">Fill in the details below to create a new meta record</p>

                <div class="form-progress">
                    <div class="form-progress-bar" id="formProgress"></div>
                </div>
            </div>

            <div class="form-body">
                <form method="POST" action="{{ route('meta.store') }}" id="metaForm" novalidate>
                    @csrf

                    <!-- Meta Information Section -->
                    <div class="form-section" data-section="basic">
                        <h3 class="section-title">
                            <i class="bi bi-info-circle"></i>Meta Information
                        </h3>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">
                                    <i class="bi bi-bookmark me-1"></i>Category <span class="text-danger">*</span>
                                </label>
                                <select name="category_id" id="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    @foreach ($category as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Section -->
                    <div class="form-section" data-section="seo">
                        <h3 class="section-title">
                            <i class="bi bi-search"></i>SEO Meta Data
                        </h3>
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">
                                <i class="bi bi-type-h1 me-1"></i>Meta Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="meta_title" id="meta_title"
                                   class="form-control" required
                                   placeholder="Enter meta title..." minlength="3" maxlength="255">
                            <div class="invalid-feedback"></div>
                            <small class="text-muted character-count">0/255 characters</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label">
                                <i class="bi bi-card-text me-1"></i>Meta Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="meta_description" id="meta_description" class="form-control" required
                                      placeholder="Write meta description..."
                                      minlength="10" maxlength="500" rows="4"></textarea>
                            <div class="invalid-feedback"></div>
                            <small class="text-muted character-count">0/500 characters (minimum 10)</small>
                        </div>

                        <div class="mb-3">
                            <label for="meta_tags" class="form-label">
                                <i class="bi bi-hash me-1"></i>Meta Tags
                            </label>
                            <input type="text" name="meta_tags" id="meta_tags" class="form-control"
                                   placeholder="e.g., tag1, tag2, tag3" maxlength="1000">
                            <div class="invalid-feedback"></div>
                            <small class="text-muted">Separate tags with commas (max 255 characters)</small>
                        </div>
                    </div>
                </form>
            </div>

            <div class="submit-section">
                <button type="submit" form="metaForm" class="submit-btn" id="submitBtn">
                    <i class="bi bi-check-circle me-2"></i>Create Meta Record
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

        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }

    const validationRules = {
        category_id: { required: true },
        meta_title: { required: true, minLength: 3, maxLength: 255 },
        meta_description: { required: true, minLength: 10, maxLength: 500 },
        meta_tags: { maxLength: 1000 }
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
        }
        else if (rules.minLength && value && value.length < rules.minLength) {
            isValid = false;
            errorMessage = `Must be at least ${rules.minLength} characters`;
        }
        else if (rules.maxLength && value && value.length > rules.maxLength) {
            isValid = false;
            errorMessage = `Cannot exceed ${rules.maxLength} characters`;
        }

        updateFieldValidation(field, isValid, errorMessage);
        return isValid;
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
                if (this.type !== 'file') {
                    validateField(this);
                    updateCharacterCount(this);
                }
                updateProgress();
            });

            input.addEventListener('change', function() {
                validateField(this);
                updateProgress();
            });

            input.addEventListener('blur', function() {
                if (this.type !== 'file') {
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
                if (!validateField(input)) {
                    isFormValid = false;
                    invalidFields.push(input.name);
                }
            });

            if (!isFormValid) {
                e.preventDefault();
                showToast('Please fix all errors before submitting', 'error');
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus();
                }
                return false;
            }

            showToast('Creating meta record...', 'success', 2000);
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Creating...';
            submitBtn.disabled = true;
        });

        updateProgress();
    });
</script>

@endsection
