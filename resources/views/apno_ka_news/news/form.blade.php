@extends('backend.app')
@section('content')

<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index:11000;"></div>

<link href="{{ asset('css/postform.css') }}" rel="stylesheet">

<div class="wizard-container min-vh-100 d-flex flex-column">

    <div class="wizard-header bg-light border-bottom">
        <div class="container-fluid py-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="form-title mb-1">
                        <i class="bi bi-newspaper me-2"></i>Create News Article
                    </h2>
                    <p class="form-subtitle mb-0">Step <span id="currentStep">1</span> of 5</p>
                </div>
                <div class="col-md-6">
                    <div class="progress" style="height:6px;">
                        <div class="progress-bar" id="formProgress" style="width:20%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="wizard-content flex-grow-1 d-flex align-items-center">
        <div class="container-fluid py-5">
            <div class="row justify-content-center">
                <div class="w-100">

                    <form method="POST" action="{{ route('myitr_news.store') }}" enctype="multipart/form-data" id="postForm" novalidate>
                        @csrf

                        <div class="wizard-step active" id="step-1" data-step="1">
                            <h3 class="section-title mb-4">
                                <span class="step-badge">1</span>
                                <i class="bi bi-info-circle me-2"></i>Basic Information
                            </h3>

                            <div class="form-card-inner">
                                <div class="mb-4">
                                    <label class="form-label">News Title *</label>
                                    <input type="text" name="news_title" id="news_title"
                                           class="form-control" required minlength="3" maxlength="255"
                                           onkeyup="generateNewsSlug()">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Slug</label>
                                    <input type="text" name="slug" id="slug"
                                           class="form-control" readonly>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">News Heading *</label>
                                    <input type="text" name="news_heading" class="form-control"
                                           required minlength="3" maxlength="255">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="wizard-step" id="step-2" data-step="2">
                            <h3 class="section-title mb-4">
                                <span class="step-badge">2</span>
                                <i class="bi bi-person-badge me-2"></i>Author & Intro Image
                            </h3>

                            <div class="form-card-inner">

                                <div class="mb-4">
                                    <label class="form-label">Author *</label>
                                    <input type="text" name="created_by_alias"
                                           class="form-control readonly-input"
                                           value="Krishna Gopal Varshney" readonly required>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Intro Image (570×400px)</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="intro_image" id="intro_image" accept="image/*">
                                        <label for="intro_image" class="file-input-label">
                                            <i class="bi bi-cloud-upload"></i>
                                            <span>Choose intro image or drag & drop</span>
                                            <small class="d-block mt-1">PNG, JPG max 2MB</small>
                                        </label>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>

                            </div>
                        </div>

                        <div class="wizard-step" id="step-3" data-step="3">
                            <h3 class="section-title mb-4">
                                <span class="step-badge">3</span>
                                <i class="bi bi-journal-text me-2"></i>Content
                            </h3>

                            <div class="form-card-inner">

                                <div class="mb-4">
                                    <label class="form-label">Synopsis *</label>
                                    <textarea name="synopsis" class="form-control" minlength="10" maxlength="1000"
                                              required rows="4"></textarea>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted character-count">0/1000</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Content *</label>
                                    <textarea name="content" id="content" class="form-control"
                                              data-summernote-field="true"
                                              minlength="50" required rows="8"></textarea>
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted character-count">0 characters</small>
                                </div>

                            </div>
                        </div>

                        <div class="wizard-step" id="step-4" data-step="4">
                            <h3 class="section-title mb-4">
                                <span class="step-badge">4</span>
                                <i class="bi bi-tags me-2"></i>Category & Publishing
                            </h3>

                            <div class="form-card-inner">

                                <div class="mb-4">
                                    <label class="form-label">Category *</label>
                                    <select name="category" class="form-select" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <!-- Add type dropdown with News and Article options -->
                                <div class="mb-4">
                                    <label class="form-label">Type *</label>
                                    <select name="type" class="form-select" required>
                                        <option value="">Select Type</option>
                                        <option value="news">News</option>
                                        <option value="article">Article</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Tags</label>
                                    <input type="text" name="tags" class="form-control"
                                           placeholder="tax, budget, finance">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status *</label>
                                        <select name="status" class="form-select" required>
                                            <option value="2">Draft</option>
                                            <option value="1">Published</option>
                                            <option value="3">Unpublished</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Publish Date</label>
                                        <input type="date" name="published_at" class="form-control">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="wizard-step" id="step-5" data-step="5">
                            <h3 class="section-title mb-4">
                                <span class="step-badge">5</span>
                                <i class="bi bi-search me-2"></i>SEO Optimization
                            </h3>

                            <div class="form-card-inner">

                                <div class="mb-4">
                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" maxlength="260" class="form-control">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Meta Keywords</label>
                                    <input type="text" name="meta_keywords" maxlength="360" class="form-control">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Meta Description</label>
                                    <textarea name="meta_description" maxlength="360" rows="3"
                                              class="form-control"></textarea>
                                </div>

                            </div>
                        </div>

                        <div class="wizard-footer mt-5 pt-4 border-top">
                            <div class="d-flex justify-content-between align-items-center">

                                <button type="button" class="btn btn-secondary btn-lg"
                                        id="prevBtn" onclick="changeStep(-1)" style="display:none;">
                                    <i class="bi bi-chevron-left me-2"></i>Previous
                                </button>

                                <button type="button" class="btn btn-secondary btn-lg"
                                        id="nextBtn" onclick="changeStep(1)">
                                    Next<i class="bi bi-chevron-right ms-2"></i>
                                </button>

                                <button type="submit" class="btn btn-success btn-lg"
                                        id="submitBtn" style="display:none;">
                                    <i class="bi bi-check-circle me-2"></i>Publish News
                                </button>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
window.addEventListener('load', function() {
    if (typeof $ !== 'undefined' && $.fn.summernote) {
        $('#content').summernote({
            height: 300,
            placeholder: 'Write your News Article...',
            toolbar: [
                ['style', ['bold','italic','underline']],
                ['para', ['ul','ol','paragraph']],
                ['insert', ['link','picture']],
                ['view', ['fullscreen','codeview']]
            ]
        });
    }
});
</script>

<script>

let currentStep = 1;
const totalSteps = 5;

function showStep(step) {
    if (step < 1) step = 1;
    if (step > totalSteps) step = totalSteps;

    document.querySelectorAll('.wizard-step').forEach(el => el.classList.remove('active'));
    document.getElementById(`step-${step}`).classList.add('active');

    document.getElementById('currentStep').textContent = step;

    updateNavigationButtons();
    updateProgress();
}

function changeStep(direction) {
    const nextStep = currentStep + direction;

    if (direction === 1 && !validateStep(currentStep)) {
        showToast('Please fill required fields', 'error');
        return;
    }

    currentStep = nextStep;
    showStep(currentStep);
}

function validateStep(step) {
    const stepSection = document.getElementById(`step-${step}`);
    const requiredFields = stepSection.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
        if (!validateField(field)) valid = false;
    });

    return valid;
}

function validateField(field) {
    let value = field.value.trim();
    let isValid = true;
    let errorMessage = '';

    if (value === '') {
        isValid = false;
        errorMessage = 'This field is required';
    }

    if (field.hasAttribute('minlength') && value.length < field.minLength) {
        isValid = false;
        errorMessage = `Minimum ${field.minLength} characters`;
    }

    if (field.hasAttribute('maxlength') && value.length > field.maxLength) {
        isValid = false;
        errorMessage = `Maximum ${field.maxLength} characters`;
    }

    updateFieldValidation(field, isValid, errorMessage);
    return isValid;
}

function updateFieldValidation(field, valid, message) {
    const feedback = field.parentElement.querySelector('.invalid-feedback');

    if (valid) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        if (feedback) feedback.textContent = '';
    } else {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
        if (feedback) feedback.textContent = message;
    }
}

function updateProgress() {
    const required = document.querySelectorAll('[required]').length;
    let filled = 0;

    document.querySelectorAll('[required]').forEach(field => {
        if (field.value.trim() !== '') filled++;
    });

    const progress = (filled / required) * 100;
    document.getElementById('formProgress').style.width = progress + '%';
}

function updateNavigationButtons() {
    document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'inline-block';
    document.getElementById('nextBtn').style.display = currentStep === totalSteps ? 'none' : 'inline-block';
    document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'inline-block' : 'none';
}

function generateNewsSlug() {
    let title = document.getElementById('news_title').value;
    let slug = title.toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/--+/g, '-')
        .trim('-');

    document.getElementById('slug').value = slug;
    updateProgress();
}

function showToast(message, type = 'error') {
    const id = 'toast-' + Date.now();
    const bg = type === 'success' ? 'bg-success' : 'bg-danger';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';

    const toast = `
        <div class="toast align-items-center text-white ${bg}" id="${id}">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-${icon} me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    document.getElementById('toast-container').insertAdjacentHTML('beforeend', toast);

    const t = new bootstrap.Toast(document.getElementById(id), { delay: 3000 });
    t.show();
}

document.addEventListener('DOMContentLoaded', function() {

    showStep(1);
});
</script>

@endsection
