@extends('backend.app')
@section('content')
    <div class="posts-container">
        <div class="container py-4">
            <div class="card main-card">

                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h4 class="page-title">
                            <i class="bi bi-newspaper me-2"></i>News Management
                        </h4>

                        <div class="header-actions">
                            <a href="{{ route('myitr_news.form') }}" class="action-btn btn-add">
                                <i class="bi bi-plus-square"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="search-section">
                    <form method="GET" action="{{ route('myitr_news.index') }}">
                        <div class="row justify-content-end">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control search-input"
                                        placeholder="🔍 Search news..." value="{{ request('search') }}">
                                    <button type="submit" class="btn search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>

                                    @if (request('search'))
                                        <a href="{{ route('myitr_news.index') }}" class="btn clear-btn">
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
                                @forelse ($news as $index => $item)
                                    <tr>
                                        <td class="text-center fw-bold text-primary">
                                            {{ $news->firstItem() + $index }}
                                        </td>

                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->news_title }}</div>
                                        </td>

                                        <td class="text-center">
                                            <div class="fw-semibold">
                                                {{ \Carbon\Carbon::parse($item->updated_at)->format('d M Y') }}
                                            </div>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($item->updated_at)->format('h:i A') }}
                                            </small>
                                        </td>

                                        <td class="text-center">
                                            <span class="badge bg-info">
                                                {{ $item->category_name  }}
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            @if ($item->status == 1)
                                                <span class="status-badge badge-published">
                                                    <i class="bi bi-check-circle me-1"></i>Published
                                                </span>
                                            @elseif($item->status == 2)
                                                <span class="status-badge badge-draft">
                                                    <i class="bi bi-pencil me-1"></i>Draft
                                                </span>
                                            @else
                                                <span class="status-badge badge-unpublished">
                                                    <i class="bi bi-x-circle me-1"></i>Unpublished
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">

                                                <a href="{{ route('myitr_news.edit', Crypt::encryptString($item->id)) }}"
                                                    class="table-action-btn btn-edit" data-bs-toggle="tooltip"
                                                    title="Edit News">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form action="{{ route('myitr_news.destroy', Crypt::encryptString($item->id)) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="table-action-btn btn-delete"
                                                        onclick="return confirm('Are you sure you want to delete this news?')"
                                                        data-bs-toggle="tooltip" title="Delete News">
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
                                                <h5>No News Found</h5>
                                                <p class="mb-0">
                                                    {{ request('search') ? 'No news match your search criteria.' : 'Start by creating your first news article!' }}
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                @if ($news->hasPages())
                    <div class="pagination-container">
                        <div class="d-flex justify-content-center">
                            {{ $news->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- JavaScript Effects --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(el) {
                return new bootstrap.Tooltip(el);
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
        });
    </script>
@endsection
