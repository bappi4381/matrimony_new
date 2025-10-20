@extends('admin.dashboard')
@section('header', 'Success Stories Management')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Success Stories</h4>
                <a href="{{ route('admin.success-stories.create') }}" class="btn btn-primary float-end">Add New Story</a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Title</th>
                            <th scope="col">Author</th>
                            <th scope="col">Published At</th>
                            <th scope="col">Image</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>   
                    </thead>
                    <tbody>
                        @foreach($stories as $story)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $story->title }}</td>
                            <td>{{ $story->author_name ?? 'N/A' }}</td>
                            <td>
                                {{ $story->created_at ? \Carbon\Carbon::parse($story->created_at)->format('M d, Y') : 'N/A' }}
                            </td>
                            <td>
                                @if($story->image)
                                    <img src="{{ asset('storage/' . $story->image) }}" alt="Story Image" width="100">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($story->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.success-stories.edit', $story->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.success-stories.destroy', $story->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this story?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>                    
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap py-3 border-top">
                <div class="mb-2 mb-md-0 text-muted">
                    @if($stories->total() > 0)
                        Showing <span class="fw-semibold">{{ $stories->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $stories->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $stories->total() }}</span> 
                        {{ $stories->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <div>
                    @if($stories->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous Page Link --}}
                                @if($stories->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link">‹</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $stories->previousPageUrl() }}" rel="prev">‹</a></li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach($stories->getUrlRange(1, $stories->lastPage()) as $page => $url)
                                    @if($page == $stories->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if($stories->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $stories->nextPageUrl() }}" rel="next">›</a></li>
                                @else
                                    <li class="page-item disabled"><span class="page-link">›</span></li>
                                @endif
                            </ul>
                        </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.pagination .page-link {
    border-radius: 0.375rem;
    margin: 0 2px;
    min-width: 38px;
    text-align: center;
}
.pagination .page-item.active .page-link {
    background-color: #0d9488;
    border-color: #0d9488;
    color: white;
}
</style>
