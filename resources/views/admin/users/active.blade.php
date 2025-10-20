@extends('admin.dashboard')
@section('header', 'Active Users')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Active Users</h4>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back to All Users</a>
                </div>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Profile Status</th>
                            <th>Purchased Packages</th>
                            <th>Remaining Connections</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeUsers as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>✅ Completed</td>
                            <td>
                                @foreach($user->purchases as $purchase)
                                    {{ $purchase->package->name }}<br>
                                @endforeach
                            </td>
                            <td>
                                @foreach($user->purchases as $purchase)
                                    {{ $purchase->remaining_connections }}<br>
                                @endforeach
                            </td>
                            <td>
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap py-3 border-top">
                <!-- Left: Showing X to Y of Z results -->
                <div class="mb-2 mb-md-0 text-muted">
                    @if($activeUsers->total() > 0)
                        Showing <span class="fw-semibold">{{ $activeUsers->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $activeUsers->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $activeUsers->total() }}</span> 
                        {{ $activeUsers->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <!-- Right: Pagination links -->
                <div>
                    @if($activeUsers->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous Page Link --}}
                                @if($activeUsers->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">‹</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $activeUsers->previousPageUrl() }}" rel="prev">‹</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach($activeUsers->getUrlRange(1, $activeUsers->lastPage()) as $page => $url)
                                    @if($page == $activeUsers->currentPage())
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
                                @if($activeUsers->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $activeUsers->nextPageUrl() }}" rel="next">›</a>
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
