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
                            <i class="bi bi-pencil-square me-2"></i>Edit News Article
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

                        <form method="POST" action="{{ route('myitr_news.update', Crypt::encryptString($news->id)) }}"
                            enctype="multipart/form-data" id="postForm" novalidate>

                            @csrf

                            <div class="wizard-step active" id="step-1" data-step="1">
                                <h3 class="section-title mb-4">
                                    <span class="step-badge">1</span> Basic Information
                                </h3>

                                <div class="form-card-inner">

                                    <div class="mb-4">
                                        <label class="form-label">News Title *</label>
                                        <input type="text" name="news_title" id="news_title"
                                            value="{{ $news->news_title }}" class="form-control" required minlength="3"
                                            maxlength="255" onkeyup="generateNewsSlug()">
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Slug</label>
                                        <input type="text" id="slug" name="slug" class="form-control"
                                            value="{{ $news->slug }}" readonly>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">News Heading *</label>
                                        <input type="text" name="news_heading" value="{{ $news->news_heading }}"
                                            class="form-control" required minlength="3" maxlength="255">
                                    </div>

                                </div>
                            </div>

                            <div class="wizard-step" id="step-2" data-step="2">

                                <h3 class="section-title mb-4">
                                    <span class="step-badge">2</span> Author & Intro Image
                                </h3>

                                <div class="form-card-inner">

                                    <div class="mb-4">
                                        <label class="form-label">Author *</label>
                                        <input type="text" name="created_by_alias" class="form-control readonly-input"
                                            value="{{ $news->created_by_alias }}" readonly required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Intro Image (570×400px)</label>

                                        <div class="mb-3">
                                            @if ($news->intro_image)
                                                <img src="{{ asset($news->intro_image) }}" width="150"
                                                    class="rounded border mb-2">
                                            @endif
                                        </div>

                                        <div class="file-input-wrapper">
                                            <input type="file" name="intro_image" id="intro_image" accept="image/*">
                                            <label for="intro_image" class="file-input-label">
                                                <i class="bi bi-cloud-upload"></i>
                                                <span>Choose Intro Image</span>
                                            </label>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="wizard-step" id="step-3" data-step="3">

                                <h3 class="section-title mb-4">
                                    <span class="step-badge">3</span> Content
                                </h3>

                                <div class="form-card-inner">

                                    <div class="mb-4">
                                        <label class="form-label">Synopsis *</label>
                                        <textarea name="synopsis" class="form-control" minlength="10" maxlength="1000" required>{{ $news->synopsis }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Content *</label>
                                        <textarea name="content" id="content" class="form-control" required minlength="50" data-summernote-field="true">{{ $news->content }}</textarea>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                </div>
                            </div>

                            <div class="wizard-step" id="step-4" data-step="4">

                                <h3 class="section-title mb-4">
                                    <span class="step-badge">4</span> Category & Publishing
                                </h3>

                                <div class="form-card-inner">

                                    <div class="mb-4">
                                        <label class="form-label">Category *</label>
                                        <select name="category" class="form-select" required>
                                            <option value="">Select Category</option>

                                            @php
                                                $allCats = DB::table('news_categories')->get();
                                            @endphp

                                            @foreach ($allCats as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ $cat->id == $news->category ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label">Type *</label>
                                        <select name="type" class="form-select" required>
                                            <option value="">Select Type</option>
                                            <option value="news" {{ ($news->type ?? '') == 'news' ? 'selected' : '' }}>News</option>
                                            <option value="article" {{ ($news->type ?? '') == 'article' ? 'selected' : '' }}>Article</option>
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Tags</label>
                                        <input type="text" name="tags" class="form-control"
                                            value="{{ $news->tags }}">
                                    </div>

                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Status *</label>
                                            <select name="status" class="form-select" required>
                                                <option value="1" {{ $news->status == 1 ? 'selected' : '' }}>
                                                    Published</option>
                                                <option value="2" {{ $news->status == 2 ? 'selected' : '' }}>Draft
                                                </option>
                                                <option value="3" {{ $news->status == 3 ? 'selected' : '' }}>
                                                    Unpublished</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Publish Date</label>
                                            <input type="date" name="published_at" class="form-control"
                                                value="{{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('Y-m-d') : '' }}">
                                        </div>


                                    </div>

                                </div>
                            </div>

                            <div class="wizard-step" id="step-5" data-step="5">

                                <h3 class="section-title mb-4">
                                    <span class="step-badge">5</span> SEO Optimization
                                </h3>

                                <div class="form-card-inner">

                                    <label class="form-label">Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control" maxlength="260"
                                        value="{{ $news->meta_title }}">

                                    <div class="mt-4">
                                        <label class="form-label">Meta Keywords</label>
                                        <input type="text" name="meta_keywords" class="form-control" maxlength="360"
                                            value="{{ $news->meta_keywords }}">
                                    </div>

                                    <div class="mt-4">
                                        <label class="form-label">Meta Description</label>
                                        <textarea name="meta_description" class="form-control" maxlength="360" rows="3">{{ $news->meta_description }}</textarea>
                                    </div>

                                </div>
                            </div>

                            <div class="wizard-footer mt-5 pt-4 border-top">
                                <div class="d-flex justify-content-between align-items-center">

                                    <button type="button" class="btn btn-secondary btn-lg" id="prevBtn"
                                        onclick="changeStep(-1)" style="display:none;">
                                        <i class="bi bi-chevron-left"></i> Previous
                                    </button>

                                    <button type="button" class="btn btn-secondary btn-lg" id="nextBtn"
                                        onclick="changeStep(1)">
                                        Next <i class="bi bi-chevron-right"></i>
                                    </button>

                                    <button type="submit" class="btn btn-success btn-lg" id="submitBtn"
                                        style="display:none;">
                                        <i class="bi bi-check-circle"></i> Update News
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
                    placeholder: 'Edit news content...',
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

            document.querySelectorAll('.wizard-step').forEach(s => s.classList.remove('active'));
            document.getElementById(`step-${step}`).classList.add('active');

            document.getElementById('currentStep').textContent = step;
            updateNavigationButtons();
            updateProgress();
        }

        function changeStep(dir) {
            const next = currentStep + dir;

            if (dir === 1 && !validateStep(currentStep)) {
                showToast('Please fill required fields');
                return;
            }

            currentStep = next;
            showStep(next);
        }

        function validateStep(step) {
            const area = document.getElementById(`step-${step}`);
            const required = area.querySelectorAll('[required]');
            let valid = true;

            required.forEach(field => {
                if (!validateField(field)) valid = false;
            });

            return valid;
        }

        function validateField(field) {
            let value = field.value.trim();
            let valid = true;
            let msg = '';

            if (value === '') {
                valid = false;
                msg = 'Required field';
            }

            updateFieldValidation(field, valid, msg);
            return valid;
        }

        function updateFieldValidation(field, valid, msg) {
            const fb = field.parentElement.querySelector('.invalid-feedback');

            if (valid) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
                if (fb) fb.textContent = '';
            } else {
                field.classList.add('is-invalid');
                if (fb) fb.textContent = msg;
            }
        }

        function updateNavigationButtons() {
            document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'inline-block';
            document.getElementById('nextBtn').style.display = currentStep === totalSteps ? 'none' : 'inline-block';
            document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'inline-block' : 'none';
        }

        function updateProgress() {
            const required = document.querySelectorAll('[required]').length;
            let filled = 0;

            document.querySelectorAll('[required]').forEach(f => {
                if (f.value.trim() !== '') filled++;
            });

            const percent = (filled / required) * 100;
            document.getElementById('formProgress').style.width = percent + '%';
        }

        function generateNewsSlug() {
            let title = document.getElementById('news_title').value;
            let slug = title.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();

            document.getElementById('slug').value = slug;
        }

        function showToast(message) {
            const id = 'toast-' + Date.now();
            const toast = `
        <div class="toast bg-danger text-white" id="${id}">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-exclamation-circle"></i> ${message}</div>
                <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

            document.getElementById('toast-container').insertAdjacentHTML('beforeend', toast);
            new bootstrap.Toast(document.getElementById(id)).show();
        }

        document.addEventListener('DOMContentLoaded', function() {
            showStep(1);
        });
    </script>
@endsection
