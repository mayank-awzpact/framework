@extends('backend.app')
@section('content')
    <div class="category-form-container">
        <div class="category-form-card">

            <!-- HEADER -->
            <div class="category-form-header">
                <h2 class="category-form-title">
                    <i class="bi bi-file-earmark-text me-2"></i>Create New Circular
                </h2>
                <p class="category-form-subtitle">
                    Add a new circular for MyITR News
                </p>

                <div class="form-progress">
                    <div class="form-progress-bar" id="formProgress"></div>
                </div>
            </div>

            <!-- BODY -->
            <div class="category-form-body">
                <form action="{{ route('circular.store') }}" method="POST" enctype="multipart/form-data" id="circularForm">
                    @csrf

                    <!-- ================= STEP 1 ================= -->
                    <div class="wizard-step active" data-step="1">
                        <h3 class="section-title">
                            <i class="bi bi-info-circle"></i> Basic Information
                        </h3>

                        <div class="mb-3">
                            <label class="form-label">
                                Category
                            </label>

                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Circular Title</label>
                            <input type="text" name="circular_title" class="form-control" placeholder="CBDT Circular"
                                required>
                        </div>
                    </div>

                    <!-- ================= STEP 2 ================= -->
                    <div class="wizard-step" data-step="2">
                        <h3 class="section-title">
                            <i class="bi bi-calendar-event"></i> Date & Status
                        </h3>

                        <div class="mb-3">
                            <label class="form-label">Circular Date</label>
                            <input type="date" name="circular_date" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="1">✅ Active</option>
                                <option value="0">❌ Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- ================= STEP 3 ================= -->
                    <div class="wizard-step" data-step="3">
                        <h3 class="section-title">
                            <i class="bi bi-file-text"></i> Content Details
                        </h3>

                        <div class="mb-3">
                            <label class="form-label">Circular Heading</label>
                            <input type="text" name="circular_heading" class="form-control"
                                placeholder="Section 80C – Deduction Clarification">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" required placeholder="Enter circular description..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text" name="tags" class="form-control"
                                placeholder="Investment, Deduction, Tax Savings">
                        </div>
                    </div>

                    <!-- ================= STEP 4 ================= -->
                    <div class="wizard-step" data-step="4">
                        <h3 class="section-title">
                            <i class="bi bi-file-earmark-pdf"></i> Upload PDF
                        </h3>

                        <div class="image-upload-section">
                            <div class="image-upload-icon">
                                <i class="bi bi-cloud-upload"></i>
                            </div>
                            <div class="image-upload-text">
                                <strong>Upload Circular PDF</strong><br>
                                <small>PDF only • Max 5MB</small>
                            </div>

                            <input type="file" name="pdf_file" class="form-control" accept=".pdf" required>
                        </div>
                    </div>

                    <!-- WIZARD BUTTONS -->
                    <div class="submit-section d-flex justify-content-between">
                        <button type="button" class="submit-btn btn-light" id="prevBtn" onclick="nextPrev(-1)" disabled>
                            <i class="bi bi-arrow-left"></i> Previous
                        </button>

                        <button type="button" class="submit-btn" id="nextBtn" onclick="nextPrev(1)">
                            Next <i class="bi bi-arrow-right"></i>
                        </button>

                        <button type="submit" class="submit-btn d-none" id="submitBtn">
                            <i class="bi bi-check-circle me-2"></i>Create Circular
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <style>
        .wizard-step {
            display: none;
        }

        .wizard-step.active {
            display: block;
            animation: fadeIn .5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script>
        let currentStep = 1;
        const totalSteps = document.querySelectorAll('.wizard-step').length;

        function showStep(step) {
            document.querySelectorAll('.wizard-step').forEach(s => s.classList.remove('active'));
            document.querySelector(`.wizard-step[data-step="${step}"]`).classList.add('active');

            document.getElementById('prevBtn').disabled = step === 1;
            document.getElementById('nextBtn').classList.toggle('d-none', step === totalSteps);
            document.getElementById('submitBtn').classList.toggle('d-none', step !== totalSteps);

            document.getElementById('formProgress').style.width =
                ((step - 1) / (totalSteps - 1)) * 100 + '%';
        }

        function nextPrev(n) {
            const steps = document.querySelectorAll('.wizard-step');
            const inputs = steps[currentStep - 1].querySelectorAll('[required]');

            if (n === 1) {
                for (let input of inputs) {
                    if (!input.value) {
                        input.classList.add('is-invalid');
                        return;
                    }
                }
            }

            currentStep += n;
            showStep(currentStep);
        }

        document.addEventListener('DOMContentLoaded', () => showStep(currentStep));
    </script>
@endsection
