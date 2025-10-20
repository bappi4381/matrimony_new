@extends('admin.dashboard')
@section('header', 'Blogs Management')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Blogs</h4>
                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary float-end">Add New Blog</a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Published at</th>
                            <th scope="col">Image</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>   
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $blog->title }}</td>
                            <td>{{ Str::limit($blog->content, 50) }}</td>
                            <td>
                                {{ $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') : 'N/A' }}
                            </td>

                            <td>
                                @if($blog->image)
                                    <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog Image" width="100">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($blog->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this blog?');">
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
                <!-- Left: Showing X to Y of Z results -->
                <div class="mb-2 mb-md-0 text-muted">
                    @if($blogs->total() > 0)
                        Showing <span class="fw-semibold">{{ $blogs->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $blogs->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $blogs->total() }}</span> 
                        {{ $blogs->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <!-- Right: Pagination links -->
                <div>
                    @if($blogs->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous Page Link --}}
                                @if($blogs->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">‹</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $blogs->previousPageUrl() }}" rel="prev">‹</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                                    @if($page == $blogs->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if($blogs->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $blogs->nextPageUrl() }}" rel="next">›</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">›</span>
                                    </li>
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
    border-radius: 0.375rem; /* rounded corners */
    margin: 0 2px;
    min-width: 38px;
    text-align: center;
}

.pagination .page-item.active .page-link {
    background-color: #0d9488; /* primary-dark */
    border-color: #0d9488;
    color: white;
}
</style>
