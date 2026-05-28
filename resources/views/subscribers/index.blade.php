@extends('backend.app')
@section('content')



    <div class="subscribers-page">
        <div class="subscribers-container">
            <div class="page-header fade-in-up">
                <h1 class="page-title">
                    <i class="bi bi-person-lines-fill"></i>
                    Subscribers Management
                </h1>
                <p class="page-subtitle">Manage your newsletter subscribers and track engagement</p>
                <div class="text-center">
                    <span class="subscriber-count">
                        <i class="bi bi-people-fill me-1"></i>
                        {{ $subscribers->total() }} Total Subscribers
                    </span>
                </div>
            </div>

            <div class="stats-container fade-in-up">
                <div class="stat-card total">
                    <div class="stat-icon" style="background: var(--purple-gradient);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-number">{{ $subscribers->total() }}</div>
                    <div class="stat-label">Total Subscribers</div>
                </div>
                <div class="stat-card recent">
                    <div class="stat-icon" style="background: var(--success-gradient);">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div class="stat-number">{{ $subscribers->where('created_at', '>=', now()->subDays(7))->count() }}</div>
                    <div class="stat-label">This Week</div>
                </div>
                <div class="stat-card today">
                    <div class="stat-icon" style="background: var(--info-gradient);">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-number">{{ $subscribers->where('created_at', '>=', now()->startOfDay())->count() }}
                    </div>
                    <div class="stat-label">Today</div>
                </div>
            </div>

            <div class="search-section fade-in-up">
                <div class="search-container">
                    <button class="export-btn" onclick="exportSubscribers()">
                        <i class="bi bi-download"></i>
                        Export CSV
                    </button>

                    <form method="GET" action="{{ route('subscribers.index') }}" class="search-form">
                        <input type="text" name="search" class="search-input" placeholder="Search by email address..."
                            value="{{ request('search') }}">
                        <button type="submit" class="search-btn">
                            <i class="bi bi-search"></i>
                        </button>
                        @if (request('search'))
                            <a href="{{ route('subscribers.index') }}" class="clear-btn">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            @if ($subscribers->count() > 0)
                <div class="subscribers-table-container fade-in-up">
                    <table class="subscribers-table">
                        <thead>
                            <tr>
                                <th style="text-align: center;">#</th>
                                <th>Subscriber Details</th>
                                <th style="text-align: center;">Subscription Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subscribers as $index => $user)
                                <tr>
                                    <td style="text-align: center;">
                                        <div class="subscriber-number">{{ $subscribers->firstItem() + $index }}</div>
                                    </td>
                                    <td>
                                        <div class="subscriber-email">
                                            <div class="email-avatar">
                                                {{ strtoupper(substr($user->email, 0, 1)) }}
                                            </div>
                                            <div class="email-details">
                                                <div class="email-address">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-display">
                                            <div class="date-primary">
                                                {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</div>
                                            <div class="date-secondary">
                                                {{ \Carbon\Carbon::parse($user->created_at)->format('h:i A') }}</div>
                                            <div class="mt-2">
                                                @php
                                                    $daysDiff = \Carbon\Carbon::parse($user->created_at)->diffInDays(
                                                        now(),
                                                    );
                                                @endphp
                                                @if ($daysDiff == 0)
                                                    <span class="date-badge date-today">Today</span>
                                                @elseif($daysDiff <= 7)
                                                    <span class="date-badge date-recent">{{ $daysDiff }}d ago</span>
                                                @else
                                                    <span class="date-badge date-old">{{ $daysDiff }}d ago</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($subscribers->hasPages())
                    <div class="pagination-container fade-in-up">
                        {{ $subscribers->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @else
                <div class="subscribers-table-container fade-in-up">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-person-x-fill"></i>
                        </div>
                        <h5>No Subscribers Found</h5>
                        <p>
                            {{ request('search') ? 'No subscribers match your search criteria.' : 'No one has subscribed to your newsletter yet.' }}
                        </p>
                        @if (!request('search'))
                            <button class="export-btn" onclick="shareSubscriptionLink()">
                                <i class="bi bi-share"></i>
                                Share Subscription Link
                            </button>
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


            const emailAddresses = document.querySelectorAll('.email-address');
            emailAddresses.forEach(email => {
                email.addEventListener('click', function() {
                    navigator.clipboard.writeText(this.textContent).then(() => {

                        const originalText = this.textContent;
                        this.textContent = 'Copied!';
                        this.style.color = '#10b981';
                        setTimeout(() => {
                            this.textContent = originalText;
                            this.style.color = '';
                        }, 1000);
                    });
                });
            });
        });

        function exportSubscribers() {
            const csvContent = "data:text/csv;charset=utf-8,Email,Subscribed Date\n";
            const subscribers = @json($subscribers->items());

            let csvData = csvContent;
            subscribers.forEach(subscriber => {
                csvData += `${subscriber.email},${subscriber.created_at}\n`;
            });

            const encodedUri = encodeURI(csvData);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "subscribers.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function exportSingleSubscriber(email) {

            const csvContent = `data:text/csv;charset=utf-8,Email\n${email}`;
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `subscriber_${email}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function deleteSubscriber(id) {
            if (confirm('Are you sure you want to remove this subscriber?')) {

                console.log('Deleting subscriber:', id);

            }
        }

        function shareSubscriptionLink() {
            const subscriptionUrl = window.location.origin + '/subscribe';
            if (navigator.share) {
                navigator.share({
                    title: 'Subscribe to Newsletter',
                    text: 'Join our newsletter for updates!',
                    url: subscriptionUrl
                });
            } else {
                navigator.clipboard.writeText(subscriptionUrl).then(() => {
                    alert('Subscription link copied to clipboard!');
                });
            }
        }
    </script>

@endsection
