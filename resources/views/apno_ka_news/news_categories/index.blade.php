@extends('backend.app')
@section('content')

<div class="categories-page">
    <div class="categories-container">

        <!-- Page Header -->
        <div class="page-header fade-in-up">
            <h1 class="page-title">
                <i class="bi bi-folder2-open"></i>
                News Categories Management
            </h1>
            <p class="page-subtitle">Manage your news categories easily</p>
        </div>

        <!-- Search + Add -->
        <div class="search-section fade-in-up">
            <div class="search-container">

                <form method="GET" action="{{ route('news_categories.index') }}" class="search-form">
                    <input type="text" name="search" class="search-input"
                           placeholder="Search news categories..."
                           value="{{ request('search') }}">

                    <button type="submit" class="search-btn">
                        <i class="bi bi-search"></i>
                    </button>

                    @if (request('search'))
                        <a href="{{ route('news_categories.index') }}" class="clear-btn">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </form>

                <a href="{{ route('news_categories.form') }}" class="add-category-btn">
                    <i class="bi bi-plus-circle"></i>
                    Add News Category
                </a>

            </div>
        </div>

        <!-- Categories Table -->
        @if ($categories->count() > 0)
            <div class="categories-table-container fade-in-up">
                <table class="categories-table">
                    <thead>
                        <tr>
                            <th>Category Details</th>
                            <th>Description</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Created At</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($categories as $index => $category)
                            <tr>
                                <td>
                                    <div class="category-details">
                                        <div class="category-number">
                                            {{ $categories->firstItem() + $index }}
                                        </div>

                                        <div class="category-icon">
                                            <i class="bi bi-folder"></i>
                                        </div>

                                        <div class="category-info">
                                            <h6>{{ $category->name }}</h6>
                                            <div class="category-meta">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ \Carbon\Carbon::parse($category->created_at)->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span title="{{ $category->description ?? 'No description' }}">
                                        {{ Str::limit($category->description ?? 'No description', 60) }}
                                    </span>
                                </td>

                                <td style="text-align:center;">
                                    <span class="status-badge status-{{ $category->status == 'active' ? 'active' : 'inactive' }}">
                                        <i class="bi bi-{{ $category->status == 'active' ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                                        {{ ucfirst($category->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="date-display">
                                        <div class="date-primary">
                                            {{ \Carbon\Carbon::parse($category->created_at)->format('d M Y') }}
                                        </div>
                                        <div class="date-secondary">
                                            {{ \Carbon\Carbon::parse($category->created_at)->format('h:i A') }}
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('news_categories.edit', Crypt::encryptString($category->id)) }}"
                                           class="action-btn btn-edit" title="Edit Category">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('news_categories.destroy', Crypt::encryptString($category->id)) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this category?')"
                                                    title="Delete Category">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-container fade-in-up">
                {{ $categories->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>

        @else

            <!-- Empty State -->
            <div class="categories-table-container fade-in-up">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-folder-x"></i>
                    </div>
                    <h5>No News Categories Found</h5>
                    <p>
                        {{ request('search') ? 'No categories match your search.' : 'Create your first news category.' }}
                    </p>
                </div>
            </div>

        @endif

    </div>
</div>

{{-- JS: Tooltip + Auto-hide Alerts --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    const tooltipList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipList.map(el => new bootstrap.Tooltip(el));

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.classList.contains('show')) {
                (new bootstrap.Alert(alert)).close();
            }
        }, 5000);
    });

});
</script>

@endsection
