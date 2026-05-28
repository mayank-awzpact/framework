@extends('backend.app')
@section('content')


    <div class="trash-container">
        <div class="container py-4">
            <div class="trash-main-card">
                <!-- Enhanced Header -->
                <div class="trash-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h2 class="trash-title">
                                <i class="bi bi-trash3 me-2"></i>Trashed Posts
                            </h2>
                            <p class="trash-subtitle">Manage and restore deleted posts</p>
                        </div>
                        <div class="stats-card">
                            <div class="stats-number">{{ $posts->total() }}</div>
                            <div class="stats-label">Total Trashed</div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Alert Messages -->
                @if (session('success'))
                    <div class="alert alert-success enhanced-alert alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger enhanced-alert alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Enhanced Search Section -->
                <div class="search-section">
                    <form method="GET" action="{{ route('post.trash') }}">
                        <div class="row justify-content-end">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control search-input"
                                        placeholder="🔍 Search trashed posts..." value="{{ request('search') }}">
                                    <button type="submit" class="btn search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('post.trash') }}" class="btn clear-btn">
                                            <i class="bi bi-x-circle me-1"></i>Clear
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Enhanced Table Container -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table enhanced-trash-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Post Details</th>
                                    <th class="text-center">Deleted At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($posts as $index => $post)
                                    <tr>
                                        <td class="text-center">
                                            <div class="row-number">{{ $posts->firstItem() + $index }}</div>
                                        </td>
                                        <td>
                                            <div class="post-title">{{ Str::limit($post->blog_title, 60) }}</div>
                                            <div class="post-meta">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                Originally created
                                                {{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="date-display">
                                                <div class="date-time">
                                                    {{ \Carbon\Carbon::parse($post->updated_at)->format('d M Y') }}</div>
                                                <div class="date-time">
                                                    {{ \Carbon\Carbon::parse($post->updated_at)->format('h:i A') }}</div>
                                                <div class="date-relative">
                                                    {{ \Carbon\Carbon::parse($post->updated_at)->diffForHumans() }}</div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('post.restore', Crypt::encryptString($post->id)) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="restore-btn"
                                                    onclick="return confirm('Are you sure you want to restore this post? It will be moved back to your active posts.')"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Post">
                                                    <i class="bi bi-arrow-clockwise me-1"></i>Restore
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <div class="empty-state-icon">
                                                    <i class="bi bi-trash3"></i>
                                                </div>
                                                <h5>No Trashed Posts Found</h5>
                                                <p class="mb-0">
                                                    {{ request('search') ? 'No trashed posts match your search criteria.' : 'Your trash is empty! All posts are safe and sound.' }}
                                                </p>
                                                @if (!request('search'))
                                                    <a href="{{ route('post.index') }}" class="back-to-posts-btn mt-3">
                                                        <i class="bi bi-arrow-left me-2"></i>Back to Posts
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Enhanced Pagination -->
                @if ($posts->hasPages())
                    <div class="pagination-container">
                        <div class="d-flex justify-content-center">
                            {{ $posts->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Enhanced Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap Tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Add loading animation to table rows
            const tableRows = document.querySelectorAll('.enhanced-trash-table tbody tr');
            tableRows.forEach((row, index) => {
                if (!row.querySelector('.empty-state')) {
                    row.style.opacity = '0';
                    row.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        row.style.transition = 'all 0.5s ease';
                        row.style.opacity = '1';
                        row.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });

            // Enhanced search functionality
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });

                searchInput.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            }

            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.restore-btn, .search-btn, .clear-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');

                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Enhanced restore confirmation
            const restoreForms = document.querySelectorAll('form[action*="restore"]');
            restoreForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.restore-btn');
                    button.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Restoring...';
                    button.disabled = true;
                });
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.enhanced-alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });
        });

        // Add CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
        document.head.appendChild(style);
    </script>
@endsection
