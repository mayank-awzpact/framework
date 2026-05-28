@extends('backend.app')
@section('content')



    <div class="categories-page">
        <div class="categories-container">
            <!-- Page Header -->
            <div class="page-header fade-in-up">
                <h1 class="page-title">
                    <i class="bi bi-folder2-open"></i>
                    Categories Management
                </h1>
                <p class="page-subtitle">Organize and manage your content categories</p>
            </div>

            <!-- Alert Messages -->

            <!-- Search and Add Section -->
            <div class="search-section fade-in-up">
                <div class="search-container">
                    <form method="GET" action="{{ route('category.index') }}" class="search-form">
                        <input type="text" name="search" class="search-input" placeholder="Search categories..."
                            value="{{ request('search') }}">
                        <button type="submit" class="search-btn">
                            <i class="bi bi-search"></i>
                        </button>
                        @if (request('search'))
                            <a href="{{ route('category.index') }}" class="clear-btn">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </form>

                    <a href="{{ route('category.form') }}" class="add-category-btn">
                        <i class="bi bi-plus-circle"></i>
                        Add Category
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
                                            <div class="category-number">{{ $categories->firstItem() + $index }}</div>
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
                                            {{ Str::limit($category->description ?? 'No description available', 50) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        <span
                                            class="status-badge status-{{ $category->status == 'active' ? 'active' : 'inactive' }}">
                                            <i
                                                class="bi bi-{{ $category->status == 'active' ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                                            {{ ucfirst($category->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="date-display">
                                            <div class="date-primary">
                                                {{ \Carbon\Carbon::parse($category->created_at)->format('d M Y') }}</div>
                                            <div class="date-secondary">
                                                {{ \Carbon\Carbon::parse($category->created_at)->format('h:i A') }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('category.edit', Crypt::encryptString($category->id)) }}"
                                                class="action-btn btn-edit" data-bs-toggle="tooltip" title="Edit Category">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form
                                                action="{{ route('category.destroy', Crypt::encryptString($category->id)) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this category?')"
                                                    data-bs-toggle="tooltip" title="Delete Category">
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
                @if ($categories->hasPages())
                    <div class="pagination-container fade-in-up">
                        {{ $categories->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="categories-table-container fade-in-up">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-folder-x"></i>
                        </div>
                        <h5>No Categories Found</h5>
                        <p>
                            {{ request('search') ? 'No categories match your search criteria.' : 'Start organizing your content by creating your first category!' }}
                        </p>
                        @if (!request('search'))
                            <a href="{{ route('category.form') }}" class="add-category-btn">
                                <i class="bi bi-plus-circle"></i>
                                Create First Category
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap Tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });

            // Add loading state to delete buttons
            const deleteForms = document.querySelectorAll('form[method="POST"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.btn-delete');
                    if (button) {
                        button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                        button.disabled = true;
                    }
                });
            });

            // Enhanced search input focus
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
