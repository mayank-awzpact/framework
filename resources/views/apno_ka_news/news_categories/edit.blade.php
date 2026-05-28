@extends('backend.app')
@section('content')
    <div class="category-form-container">
        <div class="category-form-card">

            <div class="category-form-header">
                <h2 class="category-form-title">
                    <i class="bi bi-pencil-square me-2"></i>Edit News Category
                </h2>
                <p class="category-form-subtitle">
                    Update information about this news category
                </p>

                <div class="form-progress">
                    <div class="form-progress-bar" id="formProgress"></div>
                </div>
            </div>

            <div class="category-form-body">
                <form action="{{ route('news_categories.update', Crypt::encryptString($category->id)) }}" method="POST"
                    id="categoryForm">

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
                                    value="{{ $category->name }}" placeholder="Enter category name..." required>
                            </div>
                        </div>

                        <div class="form-section form-grid-half">
                            <h3 class="section-title">
                                <i class="bi bi-gear"></i>Category Settings
                            </h3>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-toggle-on me-1"></i>Status
                                </label>
                                <select class="form-select" name="status" id="status" required>
                                    <option value="active" {{ $category->status == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ $category->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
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
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter description...">{{ $category->description }}</textarea>

                                <div class="character-counter" id="descriptionCounter">
                                    0 / 500 characters
                                </div>
                            </div>

                        </div>

                    </div>

                </form>
            </div>

            <div class="submit-section">
                <button type="submit" form="categoryForm" class="submit-btn">
                    <i class="bi bi-check-circle me-2"></i>Update Category
                </button>

                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Make sure all required fields are correctly filled.
                    </small>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            function updateProgress() {
                const form = document.getElementById('categoryForm');
                const requiredFields = form.querySelectorAll('[required]');
                let filled = 0;

                requiredFields.forEach(field => {
                    if (field.value.trim() !== '') filled++;
                });

                const progress = (filled / requiredFields.length) * 100;
                document.getElementById('formProgress').style.width = progress + '%';
            }

            const inputs = document.querySelectorAll(
                '#categoryForm input, #categoryForm textarea, #categoryForm select');
            inputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('change', updateProgress);
            });

            const desc = document.getElementById('description');
            const counter = document.getElementById('descriptionCounter');

            function updateCounter() {
                let length = desc.value.length;
                counter.textContent = `${length} / 500 characters`;

                if (length > 500) {
                    counter.classList.add('danger');
                } else if (length > 350) {
                    counter.classList.add('warning');
                    counter.classList.remove('danger');
                } else {
                    counter.classList.remove('warning');
                    counter.classList.remove('danger');
                }
            }

            desc.addEventListener('input', updateCounter);
            updateCounter();

            updateProgress();

            const sections = document.querySelectorAll('.form-section');
            sections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    section.style.transition = 'all .6s ease';
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 200);
            });

        });
    </script>
@endsection
