@extends('backend.app')

@section('content')
    <div class="posts-container">
        <div class="container py-4">
            <div class="card main-card">

                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h4 class="page-title">
                            <i class="bi bi-trash3 me-2"></i>Meta Trash
                        </h4>
                        <div class="header-actions">
                            <a href="{{ route('meta.index') }}" class="action-btn btn-add">
                                <i class="bi bi-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Search Section --}}
                <div class="search-section">
                    <form method="GET" action="{{ route('meta.trash') }}">
                        <div class="row justify-content-end">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control search-input"
                                           placeholder="🔍 Search meta..." value="{{ request('search') }}">
                                    <button type="submit" class="btn search-btn">
                                        <i class="bi bi-search"></i>
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('meta.trash') }}" class="btn clear-btn">
                                            <i class="bi bi-x-circle me-1"></i>Clear
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Table Section --}}
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table enhanced-table align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Category</th>
                                    <th>Meta Title</th>
                                    <th>Meta Description</th>
                                    <th class="text-center">Deleted Date</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($metas as $index => $item)
                                    <tr>
                                        <td class="text-center fw-bold text-primary">
                                            {{ $metas->firstItem() + $index }}
                                        </td>
                                        <td class="fw-semibold text-dark">
                                            {{ $item->category_name ?? '—' }}
                                        </td>
                                        <td class="fw-semibold text-dark">
                                            {{ Str::limit($item->meta_title, 50) }}
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ Str::limit($item->meta_description, 60) }}
                                            </small>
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
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <a href="{{ route('meta.restore', Crypt::encryptString($item->id)) }}"
                                                   class="table-action-btn btn-restore" data-bs-toggle="tooltip"
                                                   data-bs-placement="top" title="Restore Meta">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </a>
                                                <form action="{{ route('meta.force-delete', Crypt::encryptString($item->id)) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="table-action-btn btn-delete"
                                                            onclick="return confirm('Are you sure you want to permanently delete this meta?')"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Permanently Delete">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state text-center py-5">
                                                <i class="bi bi-inbox display-5 text-muted mb-3"></i>
                                                <h5>No Trashed Meta Found</h5>
                                                <p class="mb-0 text-muted">
                                                    {{ request('search') ? 'No trashed meta match your search criteria.' : 'Your trash is empty!' }}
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

    {{-- Animation & Tooltip JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(el => new bootstrap.Tooltip(el));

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
