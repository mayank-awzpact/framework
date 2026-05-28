@extends('backend.app')
@section('content')

<!-- Toast Container -->
<div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index:11000;"></div>

<link href="{{ asset('css/postform.css') }}" rel="stylesheet">

<div class="container-fluid py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square me-2"></i>Edit Budget
            </h4>
            <small class="text-muted">Update Budget details</small>
        </div>

        <div class="card-body">
            <form method="POST"
                  action="{{ route('budget.update', Crypt::encryptString($budget->id)) }}"
                  enctype="multipart/form-data"
                  id="budgetForm">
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
                           value="{{ $budget->title }}"
                           required
                           minlength="3"
                           maxlength="255"
                           onkeyup="generateSlug()">
                </div>

                <!-- SLUG -->
                <div class="mb-4">
                    <label class="form-label">Slug</label>
                    <input type="text"
                           name="slug"
                           id="slug"
                           class="form-control"
                           value="{{ $budget->slug }}"
                           readonly>
                    <small class="text-muted">Slug auto-updates with title</small>
                </div>

                <!-- HEADING -->
                <div class="mb-4">
                    <label class="form-label">
                        Heading <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="heading"
                           class="form-control"
                           value="{{ $budget->heading }}"
                           required
                           minlength="3"
                           maxlength="255">
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-4">
                    <label class="form-label">
                        Description <span class="text-danger">*</span>
                    </label>

                    <textarea name="description"
                              id="content"
                              class="form-control"
                              required
                              minlength="50"
                              rows="8"
                              data-summernote-field="true">{{ $budget->description }}</textarea>

                    <div class="invalid-feedback"></div>
                    <small class="text-muted character-count d-block mt-2">
                        0 characters (minimum 50)
                    </small>
                </div>

                <!-- PDF -->
                <div class="mb-4">
                    <label class="form-label">Budget PDF</label>

                    @if($budget->pdf)
                        <div class="mb-2">
                            <a href="{{ asset('storage/'.$budget->pdf) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-pdf"></i> View Existing PDF
                            </a>
                        </div>
                    @endif

                    <div class="file-input-wrapper">
                        <input type="file"
                               name="pdf"
                               id="pdf"
                               accept="application/pdf">
                        <label for="pdf" class="file-input-label">
                            <i class="bi bi-cloud-upload"></i>
                            <span>Replace PDF (optional)</span>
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
                        <option value="1" {{ $budget->status == 1 ? 'selected' : '' }}>✅ Active</option>
                        <option value="0" {{ $budget->status == 0 ? 'selected' : '' }}>❌ Inactive</option>
                    </select>
                </div>

                <!-- ACTIONS -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('budget.index') }}" class="btn btn-light">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-success" id="submitBtn">
                        <i class="bi bi-check-circle me-1"></i> Update Budget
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
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onInit: function() {
                    const text = $('#content').summernote('code')
                        .replace(/<[^>]*>/g, '').trim();
                    document.querySelector('.character-count').innerText =
                        text.length + ' characters (minimum 50)';
                },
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

{{-- VALIDATION --}}
<script>
document.getElementById('budgetForm').addEventListener('submit', function (e) {
    const content = $('#content').summernote('code')
        .replace(/<[^>]*>/g, '').trim();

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
