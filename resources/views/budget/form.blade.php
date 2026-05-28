@extends('backend.app')
@section('content')

<!-- Toast Container -->
<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index:11000;"></div>

<link href="{{ asset('css/postform.css') }}" rel="stylesheet">

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h4 class="mb-0">
                <i class="bi bi-currency-rupee me-2"></i>Create New Budget
            </h4>
            <small class="text-muted">Add Budget details</small>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('budget.store') }}" enctype="multipart/form-data" id="budgetForm">
                @csrf

                <!-- TITLE -->
                <div class="mb-4">
                    <label class="form-label">
                        Budget Title <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control"
                           placeholder="Union Budget 2026 Highlights"
                           required
                           minlength="3"
                           maxlength="255"
                           onkeyup="generateSlug()">
                    <div class="invalid-feedback"></div>
                </div>

                <!-- SLUG -->
                <div class="mb-4">
                    <label class="form-label">Slug</label>
                    <input type="text"
                           name="slug"
                           id="slug"
                           class="form-control"
                           readonly>
                    <small class="text-muted">Auto-generated from title</small>
                </div>

                <!-- HEADING -->
                <div class="mb-4">
                    <label class="form-label">
                        Heading <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="heading"
                           class="form-control"
                           placeholder="Key Tax Reforms & Announcements"
                           required
                           minlength="3"
                           maxlength="255">
                    <div class="invalid-feedback"></div>
                </div>

                <!-- DESCRIPTION (SUMMERNOTE) -->
                <div class="mb-4">
                    <label class="form-label">
                        Description <span class="text-danger">*</span>
                    </label>

                    <textarea name="description"
                              id="content"
                              class="form-control"
                              required
                              placeholder="Write your budget content here..."
                              minlength="50"
                              rows="8"
                              data-summernote-field="true"></textarea>

                    <div class="invalid-feedback"></div>
                    <small class="text-muted character-count d-block mt-2">
                        0 characters (minimum 50)
                    </small>
                </div>

                <!-- PDF -->
                <div class="mb-4">
                    <label class="form-label">Budget PDF (optional)</label>

                    <div class="file-input-wrapper">
                        <input type="file"
                               name="pdf"
                               id="pdf"
                               accept="application/pdf">
                        <label for="pdf" class="file-input-label">
                            <i class="bi bi-cloud-upload"></i>
                            <span>Upload Budget PDF</span>
                            <small class="d-block mt-1">PDF only • Max 5MB</small>
                        </label>
                    </div>
                </div>

                <!-- STATUS -->
                <div class="mb-4">
                    <label class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status" class="form-select" required>
                        <option value="1">✅ Active</option>
                        <option value="0">❌ Inactive</option>
                    </select>
                </div>

                <!-- ACTIONS -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('budget.index') }}" class="btn btn-light">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-success" id="submitBtn">
                        <i class="bi bi-check-circle me-1"></i>Create Budget
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- SLUG JS --}}
<script>
function generateSlug() {
    let title = document.getElementById('title').value;

    let slug = title
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');

    document.getElementById('slug').value = slug;
}
</script>

{{-- SUMMERNOTE --}}
<script>
window.addEventListener('load', function () {
    if (typeof $ !== 'undefined' && typeof $.fn.summernote !== 'undefined') {
        $('#content').summernote({
            height: 300,
            placeholder: 'Write your budget content here...',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onChange: function(contents) {
                    const text = contents.replace(/<[^>]*>/g, '').trim();
                    document.querySelector('.character-count').innerText =
                        text.length + ' characters (minimum 50)';
                }
            }
        });
    }
});
</script>

{{-- SIMPLE VALIDATION --}}
<script>
document.getElementById('budgetForm').addEventListener('submit', function (e) {
    const content = $('#content').summernote('code').replace(/<[^>]*>/g, '').trim();
    if (content.length < 50) {
        e.preventDefault();
        showToast('Description must be at least 50 characters', 'error');
    }
});

function showToast(message, type = 'info', duration = 3000) {
    const container = document.getElementById('toast-container');
    const id = 'toast-' + Date.now();

    const bg = {
        success: 'bg-success',
        error: 'bg-danger',
        info: 'bg-info'
    }[type];

    container.insertAdjacentHTML('beforeend', `
        <div id="${id}" class="toast text-white ${bg}">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);

    const toastEl = document.getElementById(id);
    const toast = new bootstrap.Toast(toastEl, { delay: duration });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}
</script>

@endsection
