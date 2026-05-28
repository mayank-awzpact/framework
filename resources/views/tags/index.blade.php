@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="border p-3 rounded bg-white shadow-sm">

        <!-- Display Success & Error Messages -->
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

        <!-- Page Title & Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="bi bi-tag"></i> Tags List</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('tag.form') }}" class="btn btn-success">
                    <i class="bi bi-plus-square"></i> Add Tag
                </a>
            </div>
        </div>

        <!-- Search Form (Small Input, Right Aligned) -->
        <form method="GET" action="{{ route('tag.index') }}" class="mb-3">
            <div class="d-flex justify-content-end">
                <div class="input-group input-group-sm" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Search tags..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                    @if(request('search'))
                        <a href="{{ route('tag.index') }}" class="btn btn-outline-secondary">Clear</a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Tags Table -->
        @if($tags->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Updated At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tags as $index => $tag)
                            <tr>
                                <td>{{ $tags->firstItem() + $index }}</td>
                                <td>{{ $tag->name }}</td>
                                <td>{{ $tag->description ?? 'No description' }}</td>
                                <td>
                                    <span class="badge bg-{{ $tag->status == 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($tag->status) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($tag->updated_at)->format('d M Y, h:i A') }}</td>
                                <td>
                                    <a href="{{ route('tag.edit', Crypt::encryptString($tag->id)) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                
                                    <form action="{{ route('tag.destroy', Crypt::encryptString($tag->id)) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $tags->links() }}
            </div>
        @else
            <div class="alert alert-info text-center">No tags found.</div>
        @endif
    </div>
</div>
@endsection
