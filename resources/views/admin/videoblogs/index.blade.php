@extends('admin.dashboard')
@section('header', 'Video Blogs Management')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">All Video Blogs</h4>
                <a href="{{ route('admin.videoblogs.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Add New Video
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>YouTube Link</th>
                                <th>Status</th>
                                <th>Published Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($videoblogs as $key => $video)
                                <tr>
                                    <td>{{ $videoblogs->firstItem() + $key }}</td>
                                    <td>{{ $video->title }}</td>
                                    <td>
                                        <a href="{{ $video->youtube_link }}" target="_blank" class="text-decoration-none text-primary">
                                            View Video
                                        </a>
                                    </td>
                                    <td>
                                        @if($video->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $video->published_at ? $video->published_at->format('M d, Y') : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('admin.videoblogs.edit', $video->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.videoblogs.destroy', $video->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No video blogs found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap py-3 border-top">
                <div>
                    @if($videoblogs->total() > 0)
                        Showing {{ $videoblogs->firstItem() }}
                        @if($videoblogs->firstItem() != $videoblogs->lastItem())
                            to {{ $videoblogs->lastItem() }}
                        @endif
                        of {{ $videoblogs->total() }} results
                    @else
                        No results found
                    @endif
                </div>

                <div>
                    {{ $videoblogs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
