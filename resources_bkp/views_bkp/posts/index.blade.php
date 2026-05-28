@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="p-4 rounded bg-white shadow-sm border">

        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0 text-primary"><i class="bi bi-journal-text me-2"></i>Posts List</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('post.form') }}" class="btn btn-success" data-bs-toggle="tooltip" title="Add New Post">
                    <i class="bi bi-plus-lg"></i> Add Post
                </a>
                <a href="{{ route('post.trash') }}" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="View Deleted Posts">
                    <i class="bi bi-trash3"></i> Trash
                </a>
            </div>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('post.index') }}" class="mb-3">
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search posts..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        @if(request('search'))
                            <a href="{{ route('post.index') }}" class="btn btn-outline-secondary">Clear</a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        {{-- Posts Table --}}
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th scope="col" style="width: 5%;">#</th>
                        <th scope="col">Title</th>
                        <th scope="col" style="width: 20%;">Published At</th>
                        <th scope="col" style="width: 15%;">Category</th>
                        <th scope="col" style="width: 15%;">Status</th>
                        <th scope="col" style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $index => $post)
                        <tr>
                            <td class="text-center">{{ $posts->firstItem() + $index }}</td>
                            <td>{{ $post->blog_title }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($post->updated_at)->format('d M Y') }}</td>

                            {{-- Category with badge --}}
                            <td class="text-center">
                                <span class="badge rounded-pill
                                    @if($post->category == 'Pan & Aadhaar News') bg-warning text-dark
                                    @elseif($post->category == 'Finance') bg-primary
                                    @elseif($post->category == 'Notice') bg-danger
                                    @elseif($post->category == 'Budget') bg-success
                                    @elseif($post->category == 'Sports') bg-info
                                    @elseif($post->category == 'RBI') bg-danger
                                    @elseif($post->category == 'Income tax') bg-info
                                    @else bg-secondary
                                    @endif
                                ">
                                    {{ $post->category }}
                                </span>
                            </td>

                            {{-- Status with badge --}}
                            <td class="text-center">
                                @if($post->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($post->status == 'draft')
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @elseif($post->status == 'unpublished')
                                    <span class="badge bg-danger">Unpublished</span>
                                @else
                                    <span class="badge bg-secondary">Unknown</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="text-center">
                                <a href="{{ route('post.edit', Crypt::encryptString($post->id)) }}"
                                   class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="tooltip" title="Edit Post">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('post.destroy', Crypt::encryptString($post->id)) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete this post?')"
                                            data-bs-toggle="tooltip" title="Delete Post">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No posts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $posts->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>

<style>
    .badge {
        font-size: 0.75rem;
        padding: 0.45em 0.7em;
    }
    .table td, .table th {
        vertical-align: middle;
    }
</style>
@endsection
