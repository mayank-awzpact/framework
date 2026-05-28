@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="border p-3 rounded bg-white shadow-sm">

        <!-- Success & Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="bi bi-trash"></i> Trashed Posts</h2>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('post.trash') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search posts..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
                @if(request('search'))
                    <a href="{{ route('post.trash') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>

        <!-- Bootstrap Table -->
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $index => $post)
                        <tr>
                            <td>{{ $posts->firstItem() + $index }}</td>
                            <td>{{ $post->blog_title }}</td>
                            <td>{{ \Carbon\Carbon::parse($post->updated_at)->format('d M Y, h:i A') }}</td>
                            <td>
                                <form action="{{ route('post.restore', Crypt::encryptString($post->id)) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-info btn-sm" onclick="return confirm('Are you sure you want to restore this post?')">
                                        <i class="bi bi-arrow-clockwise"></i> Restore
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No trashed posts found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Laravel Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $posts->links() }}
        </div>

    </div>
</div>
@endsection
