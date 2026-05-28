@extends('backend.app')
@section('content')



    <div class="comments-page">
        <div class="comments-container">

            <div class="page-header fade-in-up">
                <h1 class="page-title">
                    <i class="bi bi-chat-dots"></i>
                    Comments Management
                </h1>
                <p class="page-subtitle">Manage and moderate user comments on your blog posts</p>
            </div>


            <div class="stats-container fade-in-up">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--info-gradient);">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <div class="stat-number">{{ $comments->total() }}</div>
                    <div class="stat-label">Total Comments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--success-gradient);">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-number">{{ $comments->where('status', 0)->count() }}</div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--warning-gradient);">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="stat-number">{{ $comments->where('status', 1)->count() }}</div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show fade-in-up" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show fade-in-up" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="search-section fade-in-up">
                <div class="search-container">
                    <form method="GET" action="{{ route('comment.index') }}" class="search-form">
                        <input type="text" name="search" class="search-input" placeholder="Search by blog title..."
                            value="{{ request('search') }}">
                        <button type="submit" class="search-btn">
                            <i class="bi bi-search"></i>
                        </button>
                        @if (request('search'))
                            <a href="{{ route('comment.index') }}" class="clear-btn">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Comments Table -->
            @if ($comments->count() > 0)
                <div class="comments-table-container fade-in-up">
                    <table class="comments-table">
                        <thead>
                            <tr>
                                <th style="text-align: center;">#</th>
                                <th>Post Title</th>
                                <th>Comment</th>
                                <th>Comment By</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Created At</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($comments as $index => $comment)
                                <tr>
                                    <td style="text-align: center;">
                                        <div class="comment-number">{{ $comments->firstItem() + $index }}</div>
                                    </td>
                                    <td>
                                        <div class="post-title" title="{{ $comment->blog_title }}">
                                            {{ $comment->blog_title }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="comment-text" title="{{ $comment->comment ?? 'No comment' }}">
                                            {{ $comment->comment ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="comment-author">
                                            <div class="author-avatar">
                                                {{ strtoupper(substr($comment->name, 0, 1)) }}
                                            </div>
                                            <div class="author-name">{{ $comment->name }}</div>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($comment->status == 1)
                                            <span class="status-badge status-unapproved">
                                                <i class="bi bi-clock-fill"></i>
                                                Pending
                                            </span>
                                        @else
                                            <span class="status-badge status-approved">
                                                <i class="bi bi-check-circle-fill"></i>
                                                Approved
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="date-display">
                                            <div class="date-primary">
                                                {{ \Carbon\Carbon::parse($comment->created_at)->format('d M Y') }}</div>
                                            <div class="date-secondary">
                                                {{ \Carbon\Carbon::parse($comment->created_at)->format('h:i A') }}</div>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <button class="action-btn" data-bs-toggle="modal"
                                            data-bs-target="#editStatusModal{{ $comment->id }}" title="Edit Status">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Edit Status Modal -->
                                <div class="modal fade" id="editStatusModal{{ $comment->id }}" tabindex="-1"
                                    aria-labelledby="editStatusLabel{{ $comment->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('comment.update', Crypt::encryptString($comment->id)) }}"
                                            method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editStatusLabel{{ $comment->id }}">
                                                        <i class="bi bi-gear me-2"></i>Update Comment Status
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <div class="comment-preview p-3 rounded"
                                                            style="background: #f8f9fa; border-left: 4px solid #4facfe;">
                                                            <strong>Comment:</strong>
                                                            {{ $comment->comment ?? 'No comment text' }}
                                                            <br><small class="text-muted">By: {{ $comment->name }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="status" class="form-label">
                                                            <i class="bi bi-toggle-on me-1"></i>Status
                                                        </label>
                                                        <select class="form-select" name="status" required>
                                                            <option value="1"
                                                                {{ $comment->status == 1 ? 'selected' : '' }}>
                                                                🕐 Pending Review
                                                            </option>
                                                            <option value="0"
                                                                {{ $comment->status == 0 ? 'selected' : '' }}>
                                                                ✅ Approved
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bi bi-check-circle me-1"></i>Update Status
                                                    </button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                        <i class="bi bi-x-circle me-1"></i>Cancel
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($comments->hasPages())
                    <div class="pagination-container fade-in-up">
                        {{ $comments->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="comments-table-container fade-in-up">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-chat-dots-fill"></i>
                        </div>
                        <h5>No Comments Found</h5>
                        <p>
                            {{ request('search') ? 'No comments match your search criteria.' : 'No comments have been posted yet.' }}
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });


            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });

                searchInput.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            }

            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.addEventListener('show.bs.modal', function() {
                    this.style.display = 'block';
                    this.style.opacity = '0';
                    setTimeout(() => {
                        this.style.opacity = '1';
                    }, 10);
                });
            });


            const forms = document.querySelectorAll('form[method="POST"]');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML =
                            '<i class="bi bi-hourglass-split me-1"></i>Updating...';
                        submitBtn.disabled = true;

                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 3000);
                    }
                });
            });
        });
    </script>

@endsection
