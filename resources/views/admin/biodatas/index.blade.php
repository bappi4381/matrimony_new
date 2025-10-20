@extends('admin.dashboard')
@section('header', 'Biodatas Management')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            
            {{-- Header --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Biodatas</h4>
                <a href="{{ route('admin.biodatas.create') }}" class="btn btn-primary float-end">Add New Biodata</a>
            </div>

            {{-- Body --}}
            <div class="card-body">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Biodata Number</th>
                            <th scope="col">Full Name</th>
                            <th scope="col">Gender</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Email</th>
                            <th scope="col">Photo</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($biodatas as $biodata)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td><span class="badge bg-info text-dark">{{ $biodata->biodata_number }}</span></td>
                            <td>{{ $biodata->full_name }}</td>
                            <td>{{ ucfirst($biodata->gender) }}</td>
                            <td>{{ $biodata->phone }}</td>
                            <td>{{ $biodata->email ?? 'N/A' }}</td>
                            <td>
                                @if($biodata->photo)
                                    <img src="{{ asset('storage/' . $biodata->photo) }}" alt="Photo" width="80" class="rounded">
                                @else
                                    <span class="text-muted">No Photo</span>
                                @endif
                            </td>
                            <td>
                                @if($biodata->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.biodatas.show', $biodata->id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('admin.biodatas.edit', $biodata->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.biodatas.destroy', $biodata->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this biodata?');">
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

            {{-- Footer with pagination --}}
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap py-3 border-top">
                <div class="mb-2 mb-md-0 text-muted">
                    @if($biodatas->total() > 0)
                        Showing <span class="fw-semibold">{{ $biodatas->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $biodatas->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $biodatas->total() }}</span> 
                        {{ $biodatas->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <div>
                    @if($biodatas->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous --}}
                                @if($biodatas->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link">‹</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $biodatas->previousPageUrl() }}" rel="prev">‹</a></li>
                                @endif

                                {{-- Pages --}}
                                @foreach($biodatas->getUrlRange(1, $biodatas->lastPage()) as $page => $url)
                                    @if($page == $biodatas->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next --}}
                                @if($biodatas->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $biodatas->nextPageUrl() }}" rel="next">›</a></li>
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
