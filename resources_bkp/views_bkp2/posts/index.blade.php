@extends('backend.app')
@section('content')
    <div class="posts-container">
        <div class="container py-4">
            <div class="card main-card">

                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h4 class="page-title">
                            <i class="bi bi-journal-text me-2"></i>Posts Management
                        </h4>
                        {{-- <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('post.form') }}" class="btn action-btn btn-add">
                                <i class="bi bi-plus-circle me-2"></i> Add New Post
                            </a>
                            <a href="{{ route('post.trash') }}" class="btn action-btn btn-trash">
                                <i class="bi bi-trash me-2"></i> View Trash
                            </a>
                        </div> --}}
                        <div class="header-actions">
                        <a href="{{ route('post.form') }}" class="action-btn btn-add">
                            <i class="bi bi-plus-square"></i>

                        </a>
                        <a href="{{ route('post.trash') }}" class="action-btn btn-trash">
                            <i class="bi bi-trash"></i>

                        </a>
                    </div>
                    </div>
                </div>


                <div class="search-section">
                    <form method="GET" action="{{ route('post.index') }}">
                        <div class="row justify-content-end">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control search-input"
                                        placeholder="🔍 Search posts..." value="{{ request('search') }}">
                                    <button type="submit" class="btn search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('post.index') }}" class="btn clear-btn">
                                            <i class="bi bi-x-circle me-1"></i>Clear
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table enhanced-table">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Title</th>
                                    <th class="text-center">Published At</th>
                                    <th class="text-center">Category</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($posts as $index => $post)
                                    <tr>
                                        <td class="text-center">
                                            <div class="fw-bold text-primary">{{ $posts->firstItem() + $index }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $post->blog_title }}</div>
                                        </td>
                                        <td class="text-center">
                                            <div class="fw-semibold">
                                                {{ \Carbon\Carbon::parse($post->updated_at)->format('d M Y') }}</div>
                                            <small
                                                class="text-muted">{{ \Carbon\Carbon::parse($post->updated_at)->format('h:i A') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ getCategoryBadgeColor($post->category_name) }}">
                                                {{ $post->category_name }}
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            @if ($post->status == '1')
                                                <span class="status-badge badge-published">
                                                    <i class="bi bi-check-circle me-1"></i>Published
                                                </span>
                                            @elseif($post->status == '2')
                                                <span class="status-badge badge-draft">
                                                    <i class="bi bi-pencil me-1"></i>Draft
                                                </span>
                                            @elseif($post->status == 'u3')
                                                <span class="status-badge badge-unpublished">
                                                    <i class="bi bi-x-circle me-1"></i>Unpublished
                                                </span>
                                            @else
                                                <span class="status-badge" style="background: #6c757d; color: white;">
                                                    <i class="bi bi-question-circle me-1"></i>Unknown
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <a href="{{ route('post.edit', Crypt::encryptString($post->id)) }}"
                                                    class="table-action-btn btn-edit" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" title="Edit Post">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form action="{{ route('post.destroy', Crypt::encryptString($post->id)) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="table-action-btn btn-delete"
                                                        onclick="return confirm('Are you sure you want to delete this post?')"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Delete Post">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="bi bi-inbox"></i>
                                                <h5>No Posts Found</h5>
                                                <p class="mb-0">
                                                    {{ request('search') ? 'No posts match your search criteria.' : 'Start by creating your first post!' }}
                                                </p>
                                                @if (!request('search'))
                                                    <a href="{{ route('post.form') }}" class="btn action-btn btn-add mt-3">
                                                        <i class="bi bi-plus-circle me-2"></i>Create First Post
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            const tableRows = document.querySelectorAll('.enhanced-table tbody tr');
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

            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });

                searchInput.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            }


            const buttons = document.querySelectorAll('.action-btn, .table-action-btn');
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
        });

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
