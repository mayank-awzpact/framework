@extends('backend.app')
@section('content')
    <div class="category-form-container">
        <div class="category-form-card">

            <div class="category-form-header">
                <h2 class="category-form-title">
                    <i class="bi bi-plus-circle me-2"></i>Create News Category
                </h2>
                <p class="category-form-subtitle">
                    Add a new news category to organize your content effectively
                </p>

                <div class="form-progress">
                    <div class="form-progress-bar" id="formProgress"></div>
                </div>
            </div>
            <div class="category-form-body">
                <form action="{{ route('news_categories.store') }}" method="POST" id="categoryForm">
                    @csrf

                    <div class="form-grid">

                        <div class="form-section form-grid-half">
                            <h3 class="section-title">
                                <i class="bi bi-info-circle"></i>Basic Information
                            </h3>

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-tag me-1"></i>News Category Name
                                </label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter category name..." value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                        <div class="form-section form-grid-half">
                            <h3 class="section-title">
                                <i class="bi bi-gear"></i>Category Settings
                            </h3>

                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <i class="bi bi-toggle-on me-1"></i>Status
                                </label>

                                <select class="form-select" id="status" name="status" required>
                                    <option value="active">✅ Active - Visible</option>
                                    <option value="inactive">❌ Inactive - Hidden</option>
                                </select>
                            </div>

                        </div>

                        <div class="form-section form-grid-full">
                            <h3 class="section-title">
                                <i class="bi bi-file-text"></i>Description
                            </h3>

                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Description
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                    placeholder="Enter details about this news category...">{{ old('description') }}</textarea>

                                <div class="character-counter" id="descriptionCounter">
                                    0 / 500 characters
                                </div>

                                @error('description')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                    </div>
                </form>
            </div>

            <div class="submit-section">
                <button type="submit" form="categoryForm" class="submit-btn">
                    <i class="bi bi-check-circle me-2"></i>Create News Category
                </button>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            updateProgress();

            const form = document.getElementById('categoryForm');
            const inputs = form.querySelectorAll('input, select, textarea');

            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('change', updateProgress);
            });

            const description = document.getElementById('description');
            const counter = document.getElementById('descriptionCounter');

            description.addEventListener('input', function() {
                let len = this.value.length;
                counter.innerText = `${len} / 500 characters`;

                if (len > 500) {
                    counter.classList.add('danger');
                } else if (len > 350) {
                    counter.classList.add('warning');
                    counter.classList.remove('danger');
                } else {
                    counter.classList.remove('warning', 'danger');
                }
            });

            function updateProgress() {
                const requiredFields = form.querySelectorAll('[required]');
                let filled = 0;

                requiredFields.forEach(field => {
                    if (field.value.trim() !== '') filled++;
                });

                const progress = (filled / requiredFields.length) * 100;
                document.getElementById('formProgress').style.width = progress + '%';
            }
        });
    </script>
@endsection
