@extends('backend.app')

@section('content')
<div class="container mt-4">
    <div class="p-4 rounded bg-white shadow-sm border">

        {{-- Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0 text-primary"><i class="bi bi-chat-dots me-2"></i>Comments List</h2>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('comment.index') }}" class="mb-3">
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search by blog title..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        @if(request('search'))
                            <a href="{{ route('comment.index') }}" class="btn btn-outline-secondary">Clear</a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th>Post Title</th>
                        <th>Comment</th>
                        <th>Comment By</th>
                        <th>Status</th>
                        <th style="width: 20%;">Created At</th>
                        <th style="width: 10%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comments as $index => $comment)
                        <tr>
                            <td class="text-center">{{ $comments->firstItem() + $index }}</td>
                            <td>{{ $comment->blog_title }}</td>
                            <td>{{ $comment->comment ?? '-' }}</td>
                            <td>{{ $comment->name }}</td>
                            <td class="text-center">
                                @if($comment->status == 1)
                                    <span class="badge bg-warning">Unapproved</span>
                                @else
                                    <span class="badge bg-success">Approved</span>
                                @endif
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($comment->created_at)->format('d M Y, h:i A') }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editStatusModal{{ $comment->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </td>
                        </tr>

                        {{-- Edit Status Modal --}}
                        <div class="modal fade" id="editStatusModal{{ $comment->id }}" tabindex="-1" aria-labelledby="editStatusLabel{{ $comment->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <form action="{{ route('comment.update', Crypt::encryptString($comment->id)) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editStatusLabel{{ $comment->id }}">Update Comment Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select class="form-select" name="status" required>
                                                    <option value="1" {{ $comment->status == 1 ? 'selected' : '' }}>Unapproved</option>
                                                    <option value="0" {{ $comment->status == 0 ? 'selected' : '' }}>Approved</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No comments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($comments->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $comments->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</div>
@endsection
