@extends('backend.app')

@section('content')
    <div class="container mt-4">
        <div class="border p-3 rounded bg-white shadow-sm">

            <!-- Success & Error Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Page Title & Action Buttons -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2><i class="bi bi-people"></i> Users List</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('users.form') }}" class="btn btn-success">
                        <i class="bi bi-plus-square"></i> Add User
                    </a>
                    <a href="{{ route('users.trash') }}" class="btn btn-danger">
                        <i class="bi bi-trash"></i> View Trash
                    </a>
                </div>
            </div>

            <!-- Search Form (Small Input, Right Aligned) -->
            <form method="GET" action="{{ route('users.index') }}" class="mb-3">
                <div class="d-flex justify-content-end">
                    <div class="input-group input-group-sm" style="max-width: 300px;">
                        <input type="text" name="search" class="form-control" placeholder="Search users..."
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        @if(request('search'))
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Clear</a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Users Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y, h:i A') }}</td>
                                <td>
                                    <!-- Edit Button -->
                                    <a href="{{ route('users.edit', Crypt::encryptString($user->id)) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <!-- Delete Form -->
                                    <form action="{{ route('users.destroy', Crypt::encryptString($user->id)) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @if ($users->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center text-muted">No records found</td>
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
