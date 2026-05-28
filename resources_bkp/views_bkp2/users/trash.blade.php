@extends('backend.app')
@section('content')

<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    --danger-gradient: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --red-gradient: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    --card-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    --card-hover-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    --border-radius: 20px;
    --input-border-radius: 15px;
}

.users-trash-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 2rem;
}

.users-trash-container {
    width: 100%;
    margin: 0;
}

/* Header Section */
.page-header {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid #e5e7eb;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: var(--red-gradient);
}

.page-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 65, 108, 0.1) 0%, transparent 70%);
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    background: var(--red-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    position: relative;
    z-index: 2;
}

.page-subtitle {
    color: #6b7280;
    margin-top: 0.5rem;
    font-size: 1rem;
    position: relative;
    z-index: 2;
}

.breadcrumb-nav {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 1rem;
    position: relative;
    z-index: 2;
}

.breadcrumb-link {
    color: #6b7280;
    text-decoration: none;
    font-size: 0.875rem;
    transition: color 0.2s ease;
}

.breadcrumb-link:hover {
    color: #ff416c;
}

.breadcrumb-separator {
    color: #d1d5db;
}

.breadcrumb-current {
    color: #ff416c;
    font-weight: 500;
    font-size: 0.875rem;
}

.header-actions {
    display: flex;
    gap: 1rem;
    position: relative;
    z-index: 2;
}

.action-btn {
    padding: 0.75rem 1.5rem;
    border-radius: var(--input-border-radius);
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-back {
    background: #6b7280;
    color: white;
}

.btn-back:hover {
    background: #4b5563;
    transform: translateY(-2px);
    color: white;
}

/* Alert Messages */
.alert {
    padding: 1rem 1.5rem;
    border-radius: var(--border-radius);
    margin-bottom: 1.5rem;
    border: none;
    font-weight: 500;
    position: relative;
    overflow: hidden;
}

.alert::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    width: 4px;
}

.alert-success {
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    color: #065f46;
}

.alert-success::before {
    background: var(--success-gradient);
}

.alert-info {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    color: #1e40af;
}

.alert-info::before {
    background: var(--info-gradient);
}

/* Search Section */
.search-section {
    background: white;
    border-radius: var(--border-radius);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid #e5e7eb;
}

.search-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.search-form {
    display: flex;
    gap: 0.5rem;
    flex: 1;
    max-width: 400px;
    margin-left: auto;
}

.search-input {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: var(--input-border-radius);
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.search-input:focus {
    outline: none;
    border-color: #ff416c;
    box-shadow: 0 0 0 3px rgba(255, 65, 108, 0.1);
}

.search-btn, .clear-btn {
    padding: 0.75rem 1rem;
    border-radius: var(--input-border-radius);
    font-weight: 500;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.search-btn {
    background: var(--red-gradient);
    color: white;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 65, 108, 0.3);
}

.clear-btn {
    background: #f3f4f6;
    color: #6b7280;
    text-decoration: none;
}

.clear-btn:hover {
    background: #e5e7eb;
    color: #374151;
}

/* Statistics Cards */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--card-shadow);
    border: 1px solid #e5e7eb;
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--card-hover-shadow);
}

.stat-card.deleted::before {
    background: var(--red-gradient);
}

.stat-card.recent::before {
    background: var(--warning-gradient);
}

.stat-card.today::before {
    background: var(--info-gradient);
}

.stat-icon {
    width: 4rem;
    height: 4rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
    color: white;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

/* Users Table */
.users-table-container {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.users-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}

.users-table thead {
    background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
    color: white;
}

.users-table th {
    padding: 1.25rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    border: none;
}

.users-table tbody tr {
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.2s ease;
    opacity: 0.7;
}

.users-table tbody tr:hover {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    opacity: 1;
}

.users-table tbody tr:last-child {
    border-bottom: none;
}

.users-table td {
    padding: 1.25rem;
    vertical-align: middle;
    border: none;
}

/* User Details */
.user-number {
    width: 2.5rem;
    height: 2.5rem;
    background: var(--red-gradient);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
    margin: 0 auto;
    opacity: 0.7;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 3rem;
    height: 3rem;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1rem;
    flex-shrink: 0;
    position: relative;
}

.user-avatar::after {
    content: '';
    position: absolute;
    top: -2px;
    right: -2px;
    width: 12px;
    height: 12px;
    background: var(--red-gradient);
    border-radius: 50%;
    border: 2px solid white;
}

.user-details {
    flex: 1;
}

.user-name {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
    text-decoration: line-through;
    opacity: 0.7;
}

.user-status {
    color: #ef4444;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    font-weight: 500;
}

.user-email {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    font-size: 0.875rem;
    text-decoration: line-through;
    opacity: 0.7;
}

/* Date Display */
.date-display {
    text-align: center;
}

.date-primary {
    font-weight: 600;
    color: #ef4444;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.date-secondary {
    color: #6b7280;
    font-size: 0.75rem;
}

.date-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    margin-top: 0.5rem;
}

.date-today {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
}

.date-recent {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
}

.date-old {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #4b5563;
}

/* Action Buttons */
.table-actions {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.table-action-btn {
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    text-decoration: none;
}

.btn-restore {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    color: #166534;
}

.btn-restore:hover {
    background: var(--success-gradient);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(17, 153, 142, 0.3);
}

.btn-permanent-delete {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #991b1b;
}

.btn-permanent-delete:hover {
    background: var(--danger-gradient);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 8px 25px rgba(255, 65, 108, 0.3);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #6b7280;
}

.empty-state-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
    background: var(--red-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.empty-state h5 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.empty-state p {
    margin-bottom: 1.5rem;
}

/* Pagination */
.pagination-container {
    background: white;
    border-radius: var(--border-radius);
    padding: 1.5rem;
    margin-top: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid #e5e7eb;
    display: flex;
    justify-content: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .users-trash-page {
        padding: 1rem;
    }

    .page-header {
        padding: 1.5rem;
    }

    .page-title {
        font-size: 1.5rem;
    }

    .header-actions {
        flex-direction: column;
        gap: 0.5rem;
    }

    .search-container {
        flex-direction: column;
        align-items: stretch;
    }

    .search-form {
        max-width: none;
    }

    .stats-container {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .stat-card {
        padding: 1.5rem;
    }

    .stat-icon {
        width: 3rem;
        height: 3rem;
        font-size: 1.25rem;
    }

    .stat-number {
        font-size: 1.5rem;
    }

    .users-table-container {
        overflow-x: auto;
    }

    .users-table {
        min-width: 700px;
    }

    .user-number {
        width: 2rem;
        height: 2rem;
        font-size: 0.75rem;
    }

    .user-avatar {
        width: 2.5rem;
        height: 2.5rem;
        font-size: 0.875rem;
    }

    .table-action-btn {
        width: 2rem;
        height: 2rem;
        font-size: 0.75rem;
    }
}

/* Loading Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.5s ease-out;
}

/* Loading States */
.loading-btn {
    position: relative;
    pointer-events: none;
}

.loading-btn::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    margin: auto;
    border: 2px solid transparent;
    border-top-color: currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Deleted User Styling */
.deleted-user-row {
    position: relative;
}

.deleted-user-row::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    width: 100%;
    height: 1px;
    background: #ef4444;
    opacity: 0.3;
    z-index: 1;
}

/* Restore Animation */
@keyframes restore {
    0% { opacity: 0.7; transform: scale(0.95); }
    50% { opacity: 1; transform: scale(1.02); }
    100% { opacity: 1; transform: scale(1); }
}

.restoring {
    animation: restore 0.5s ease-out;
}
</style>

<div class="users-trash-page">
    <div class="users-trash-container">
        <div class="page-header fade-in-up">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1 class="page-title">
                        <i class="bi bi-trash"></i>
                        Deleted Users
                    </h1>
                    <p class="page-subtitle">Manage and restore deleted user accounts</p>
                    <nav class="breadcrumb-nav">
                        <a href="{{ route('users.index') }}" class="breadcrumb-link">
                            <i class="bi bi-people me-1"></i>Users
                        </a>
                        <span class="breadcrumb-separator">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                        <span class="breadcrumb-current">Trash</span>
                    </nav>
                </div>
                <div class="header-actions">
                    <a href="{{ route('users.index') }}" class="action-btn btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Back to Users
                    </a>
                </div>
            </div>
        </div>

        <div class="search-section fade-in-up">
            <div class="search-container">
                <form method="GET" action="{{ route('users.trash') }}" class="search-form">
                    <input type="text" name="search" class="search-input"
                           placeholder="Search deleted users by name or email..." value="{{ request('search') }}">
                    <button type="submit" class="search-btn">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('users.trash') }}" class="clear-btn">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        @if($users->count() > 0)
            <div class="users-table-container fade-in-up">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th style="text-align: center;">#</th>
                            <th>User Details</th>
                            <th>Email Address</th>
                            <th style="text-align: center;">Deleted Date</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr class="deleted-user-row">
                                <td style="text-align: center;">
                                    <div class="user-number">{{ $users->firstItem() + $index }}</div>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div class="user-details">
                                            <div class="user-name">{{ $user->name }}</div>
                                            <div class="user-status">
                                                <i class="bi bi-trash-fill me-1"></i>Deleted User
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="user-email">
                                        <i class="bi bi-envelope me-1"></i>
                                        {{ $user->email }}
                                    </div>
                                </td>
                                <td>
                                    <div class="date-display">
                                        <div class="date-primary">{{ \Carbon\Carbon::parse($user->updated_at)->format('d M Y') }}</div>
                                        <div class="date-secondary">{{ \Carbon\Carbon::parse($user->updated_at)->format('h:i A') }}</div>
                                        @php
                                            $daysDiff = \Carbon\Carbon::parse($user->updated_at)->diffInDays(now());
                                        @endphp
                                        @if($daysDiff == 0)
                                            <div class="date-badge date-today">Today</div>
                                        @elseif($daysDiff <= 7)
                                            <div class="date-badge date-recent">{{ $daysDiff }}d ago</div>
                                        @else
                                            <div class="date-badge date-old">{{ $daysDiff }}d ago</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <form action="{{ route('users.restore', Crypt::encryptString($user->id)) }}"
                                              method="POST" class="d-inline restore-form">
                                            @csrf
                                            <button type="submit" class="table-action-btn btn-restore"
                                                    onclick="return confirm('Are you sure you want to restore this user?')"
                                                    title="Restore User">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            @if ($users->hasPages())
                <div class="pagination-container fade-in-up">
                    {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="users-table-container fade-in-up">
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-trash"></i>
                    </div>
                    <h5>No Deleted Users Found</h5>
                    <p>
                        {{ request('search') ? 'No deleted users match your search criteria.' : 'The trash is empty. No users have been deleted.' }}
                    </p>
                    @if(!request('search'))
                        <a href="{{ route('users.index') }}" class="action-btn btn-back">
                            <i class="bi bi-people"></i>
                            View All Users
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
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

    const restoreForms = document.querySelectorAll('.restore-form');
    restoreForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('.btn-restore');
            const row = this.closest('tr');

            if (button) {
                button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                button.disabled = true;
                button.classList.add('loading-btn');

                row.classList.add('restoring');
            }
        });
    });

    const restoreButtons = document.querySelectorAll('.btn-restore');
    restoreButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const row = this.closest('tr');
            const userName = row.querySelector('.user-name').textContent;

            if (!confirm(`Are you sure you want to restore "${userName}"? This will make the user account active again.`)) {
                e.preventDefault();
            }
        });
    });

    const tableRows = document.querySelectorAll('.users-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });

        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }

        if (e.key === 'Escape' && searchInput === document.activeElement) {
            const clearBtn = document.querySelector('.clear-btn');
            if (clearBtn) {
                clearBtn.click();
            }
        }
    });
});


function selectAllUsers() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const selectAllCheckbox = document.querySelector('.select-all-checkbox');

    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });

    updateBulkActions();
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
    const bulkActions = document.querySelector('.bulk-actions');

    if (bulkActions) {
        bulkActions.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
    }
}

function autoRefresh() {

    const hasDeletedUsers = document.querySelectorAll('.users-table tbody tr').length > 0;

    if (hasDeletedUsers) {
        setTimeout(() => {
            window.location.reload();
        }, 30000);
    }
}

</script>

@endsection
