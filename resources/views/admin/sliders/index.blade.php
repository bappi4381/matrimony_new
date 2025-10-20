@extends('admin.dashboard')

@section('header', 'Manage Sliders')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Sliders</h4>
                <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">Add New Slider</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Content</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sliders as $slider)
                        <tr>
                            <td>{{ $slider->id }}</td>
                            <td><img src="{{ asset('storage/' . $slider->slider_img) }}" width="100" class="rounded"></td>
                            <td>{{ $slider->slider_content }}</td>
                            <td>
                                @if($slider->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this slider?');">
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
                    @if($sliders->total() > 0)
                        Showing <span class="fw-semibold">{{ $sliders->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $sliders->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $sliders->total() }}</span> 
                        {{ $sliders->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <!-- Right: Pagination links -->
                <div>
                    @if($sliders->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous Page Link --}}
                                @if($sliders->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="bi bi-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sliders->previousPageUrl() }}" rel="prev">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif

                                {{-- Pagination Numbers --}}
                                @for($page = 1; $page <= $sliders->lastPage(); $page++)
                                    @if($page == $sliders->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $sliders->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endfor

                                {{-- Next Page Link --}}
                                @if($sliders->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $sliders->nextPageUrl() }}" rel="next">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="bi bi-chevron-right"></i>
                                        </span>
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
