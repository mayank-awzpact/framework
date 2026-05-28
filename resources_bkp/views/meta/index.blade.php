@extends('backend.app')
@section('content')
    <div class="meta-container">
        <div class="container py-4">
            <div class="card main-card">

                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h4 class="page-title">
                            <i class="bi bi-search me-2"></i>Meta Management
                        </h4>
                        <div class="header-actions">
                            <a href="{{ route('meta.form') }}" class="action-btn btn-add">
                                <i class="bi bi-plus-square"></i>
                            </a>
                            <a href="{{ route('meta.trash') }}" class="action-btn btn-trash">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="search-section">
                    <form method="GET" action="{{ route('meta.index') }}">
                        <div class="row justify-content-end">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control search-input"
                                        placeholder="🔍 Search meta..." value="{{ request('search') }}">
                                    <button type="submit" class="btn search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('meta.index') }}" class="btn clear-btn">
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
                                    <th>Meta Title</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Meta Tags</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($metas as $index => $meta)
                                    <tr>
                                        <td class="text-center">
                                            <div class="fw-bold text-primary">{{ $metas->firstItem() + $index }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $meta->meta_title }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ getCategoryBadgeColor($meta->category_name) }}">
                                                {{ $meta->category_name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ Str::limit($meta->meta_description, 50) }}</small>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $meta->meta_tags ?? 'N/A' }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <a href="{{ route('meta.edit', Crypt::encryptString($meta->id)) }}"
                                                    class="table-action-btn btn-edit" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" title="Edit Meta">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form action="{{ route('meta.destroy', Crypt::encryptString($meta->id)) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="table-action-btn btn-delete"
                                                        onclick="return confirm('Are you sure you want to delete this meta record?')"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Delete Meta">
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
                                                <h5>No Meta Records Found</h5>
                                                <p class="mb-0">
                                                    {{ request('search') ? 'No meta records match your search criteria.' : 'Start by creating your first meta record!' }}
                                                </p>

                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($metas->hasPages())
                    <div class="pagination-container">
                        <div class="d-flex justify-content-center">
                            {{ $metas->onEachSide(1)->links('pagination::bootstrap-5') }}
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
        });
    </script>
@endsection
