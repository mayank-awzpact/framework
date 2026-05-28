@extends('backend.app')

@section('content')
<div class="posts-container">
    <div class="container py-4">
        <div class="card main-card">

            {{-- Header --}}
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h4 class="page-title">
                        <i class="bi bi-currency-rupee me-2"></i> Budget Amendment
                    </h4>

                    <div class="header-actions">
                        <a href="{{ route('budget.form') }}" class="action-btn btn-add">
                            <i class="bi bi-plus-square"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Search --}}
            <div class="search-section">
                <form method="GET" action="{{ route('budget.index') }}">
                    <div class="row justify-content-end">
                        <div class="col-md-6 col-lg-4">
                            <div class="input-group">
                                <input type="text" name="search"
                                       class="form-control search-input"
                                       placeholder="🔍 Search budget..."
                                       value="{{ request('search') }}">
                                <button type="submit" class="btn search-btn">
                                    <i class="bi bi-search"></i>
                                </button>

                                @if(request('search'))
                                    <a href="{{ route('budget.index') }}" class="btn clear-btn">
                                        <i class="bi bi-x-circle me-1"></i>Clear
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table enhanced-table">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Title</th>
                                <th>Heading</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($budgets as $index => $budget)
                            <tr>
                                <td class="text-center fw-bold text-primary">
                                    {{ $budgets->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $budget->title }}
                                    </div>
                                </td>

                                <td>
                                    {{ $budget->heading }}
                                </td>

                                <td class="text-center">
                                    @if($budget->status == 1)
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
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('budget.edit', Crypt::encryptString($budget->id)) }}"
                                           class="table-action-btn btn-edit"
                                           data-bs-toggle="tooltip"
                                           title="Edit Budget">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        @if($budget->pdf)
                                            <a href="{{ asset('storage/'.$budget->pdf) }}"
                                               target="_blank"
                                               class="table-action-btn btn-view"
                                               data-bs-toggle="tooltip"
                                               title="View PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>No Budget Found</h5>
                                        <p>
                                            {{ request('search') ? 'No budget match your search.' : 'Start by adding your first budget.' }}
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
            @if($budgets->hasPages())
                <div class="pagination-container">
                    <div class="d-flex justify-content-center">
                        {{ $budgets->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

{{-- Script --}}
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
