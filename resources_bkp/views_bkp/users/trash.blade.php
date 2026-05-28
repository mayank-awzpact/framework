@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="border p-4 rounded bg-white shadow-sm">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="bi bi-trash"></i> Deleted Users</h2>
        </div>

        <!-- Search Form -->
        <form method="GET" action="{{ route('users.trash') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search users by name or email..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
                @if(request('search'))
                    <a href="{{ route('users.trash') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>

        <!-- Deleted Users Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ \Carbon\Carbon::parse($user->updated_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <!-- Restore Button -->
                                <form action="{{ route('users.restore', Crypt::encryptString($user->id)) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @if ($users->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center text-muted">No deleted users found</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $users->links() }}
        </div>

    </div>
</div>
@endsection
