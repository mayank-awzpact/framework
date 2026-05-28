@extends('backend.app')
@section('content')



    <div class="users-page">
        <div class="users-container">
            <div class="page-header fade-in-up">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-people"></i>
                            Users Management
                        </h1>
                        <p class="page-subtitle">Manage system users and their permissions</p>
                    </div>
                    <div class="header-actions">
                        <a href="{{ route('users.form') }}" class="action-btn btn-add">
                            <i class="bi bi-plus-square"></i>

                        </a>
                        <a href="{{ route('users.trash') }}" class="action-btn btn-trash">
                            <i class="bi bi-trash"></i>

                        </a>
                    </div>
                </div>
            </div>


            {{-- <div class="stats-container fade-in-up">
            <div class="stat-card total">
                <div class="stat-icon" style="background: var(--orange-gradient);">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-number">{{ $users->total() }}</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card active">
                <div class="stat-icon" style="background: var(--success-gradient);">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div class="stat-number">{{ $users->count() }}</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card recent">
                <div class="stat-icon" style="background: var(--info-gradient);">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="stat-number">{{ $users->where('created_at', '>=', now()->subDays(7))->count() }}</div>
                <div class="stat-label">This Week</div>
            </div>
        </div> --}}

            <div class="search-section fade-in-up">
                <div class="search-container">
                    <form method="GET" action="{{ route('users.index') }}" class="search-form">
                        <input type="text" name="search" class="search-input"
                            placeholder="Search users by name or email..." value="{{ request('search') }}">
                        <button type="submit" class="search-btn">
                            <i class="bi bi-search"></i>
                        </button>
                        @if (request('search'))
                            <a href="{{ route('users.index') }}" class="clear-btn">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            @if ($users->count() > 0)
                <div class="users-table-container fade-in-up">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th style="text-align: center;">#</th>
                                <th>User Details</th>
                                <th>Email Address</th>
                                <th style="text-align: center;">Joined Date</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user)
                                <tr>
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
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="user-email" onclick="copyEmail('{{ $user->email }}')">
                                            <i class="bi bi-envelope me-1"></i>
                                            {{ $user->email }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-display">
                                            <div class="date-primary">
                                                {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</div>
                                            <div class="date-secondary">
                                                {{ \Carbon\Carbon::parse($user->created_at)->format('h:i A') }}</div>
                                            @php
                                                $daysDiff = \Carbon\Carbon::parse($user->created_at)->diffInDays(now());
                                            @endphp
                                            @if ($daysDiff == 0)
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
                                            <a href="{{ route('users.edit', Crypt::encryptString($user->id)) }}"
                                                class="table-action-btn btn-edit" title="Edit User">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('users.destroy', Crypt::encryptString($user->id)) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="table-action-btn btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this user?')"
                                                    title="Delete User">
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

                @if ($users->hasPages())
                    <div class="pagination-container fade-in-up">
                        {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="users-table-container fade-in-up">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-person-x-fill"></i>
                        </div>
                        <h5>No Users Found</h5>
                        <p>
                            {{ request('search') ? 'No users match your search criteria.' : 'No users have been created yet.' }}
                        </p>
                        @if (!request('search'))
                            <a href="{{ route('users.form') }}" class="action-btn btn-add">
                                <i class="bi bi-plus-square"></i>
                                Create First User
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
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

            const deleteForms = document.querySelectorAll('form[method="POST"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.btn-delete');
                    if (button) {
                        button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                        button.disabled = true;
                        button.classList.add('loading-btn');
                    }
                });
            });
        });


        function copyEmail(email) {
            navigator.clipboard.writeText(email).then(() => {

                const emailElement = event.target.closest('.user-email');
                const originalContent = emailElement.innerHTML;
                emailElement.innerHTML = '<i class="bi bi-check-circle me-1"></i>Copied!';
                emailElement.style.color = '#10b981';

                setTimeout(() => {
                    emailElement.innerHTML = originalContent;
                    emailElement.style.color = '';
                }, 1500);
            }).catch(err => {
                console.error('Failed to copy email: ', err);
            });
        }

        function confirmDelete(userName) {
            return confirm(`Are you sure you want to delete the user "${userName}"? This action cannot be undone.`);
        }
    </script>

@endsection
