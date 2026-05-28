@extends('backend.app')

@section('content')
<div class="posts-container">
    <div class="container py-4">
        <div class="card main-card">

            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h4 class="page-title">
                        <i class="bi bi-file-earmark-text me-2"></i> Circular Management
                    </h4>

                    <div class="header-actions">
                        <a href="{{ route('circular.form') }}" class="action-btn btn-add">
                            <i class="bi bi-plus-square"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="search-section">
                <form method="GET" action="{{ route('circular.index') }}">
                    <div class="row justify-content-end">
                        <div class="col-md-6 col-lg-4">
                            <div class="input-group">
                                <input type="text" name="search"
                                       class="form-control search-input"
                                       placeholder="🔍 Search circular..."
                                       value="{{ request('search') }}">
                                <button type="submit" class="btn search-btn">
                                    <i class="bi bi-search"></i>
                                </button>

                                @if(request('search'))
                                    <a href="{{ route('circular.index') }}" class="btn clear-btn">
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
                                <th class="text-center">Date</th>
                                <th class="text-center">Category</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($circulars as $index => $circular)
                            <tr>
                                <td class="text-center fw-bold text-primary">
                                    {{ $circulars->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $circular->circular_title }}
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="fw-semibold">
                                        {{ \Carbon\Carbon::parse($circular->circular_date)->format('d M Y') }}
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info text-dark">
                                        {{ $circular->category_name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($circular->status == 1)
                                        <span class="status-badge badge-published">
                                            <i class="bi bi-check-circle me-1"></i>Active
                                        </span>
                                    @else
                                        <span class="status-badge badge-unpublished">
                                            <i class="bi bi-x-circle me-1"></i>Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('circular.edit', Crypt::encryptString($circular->id)) }}"
                                           class="table-action-btn btn-edit"
                                           data-bs-toggle="tooltip"
                                           title="Edit Circular">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="{{ asset('storage/'.$circular->pdf_file) }}"
                                           target="_blank"
                                           class="table-action-btn btn-view"
                                           data-bs-toggle="tooltip"
                                           title="View PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>No Circular Found</h5>
                                        <p>
                                            {{ request('search') ? 'No circular match your search.' : 'Start by adding your first circular.' }}
                                        </p>

                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($circulars->hasPages())
                <div class="pagination-container">
                    <div class="d-flex justify-content-center">
                        {{ $circulars->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
    document.querySelectorAll('.enhanced-table tbody tr').forEach((row, i) => {
        if (!row.querySelector('.empty-state')) {
            row.style.opacity = 0;
            row.style.transform = 'translateY(20px)';
            setTimeout(() => {
                row.style.transition = 'all 0.4s ease';
                row.style.opacity = 1;
                row.style.transform = 'translateY(0)';
            }, i * 100);
        }
    });

});
</script>
@endsection
