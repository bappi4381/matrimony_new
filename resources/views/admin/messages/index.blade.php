@extends('admin.dashboard')
@section('header', 'Messages')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Subject</th>
                            <th scope="col">Date</th>
                            <th scope="col">Actions</th>
                        </tr>   
                    </thead>
                    <tbody>
                       @foreach($messages as $message)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->subject }}</td>
                                <td>{{ $message->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.messages.show', $message->id) }}" class="btn btn-info btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>                    
                </table>
            </div>
           <div class="card-footer d-flex justify-content-between align-items-center flex-wrap py-3 border-top">
                <!-- Left: Showing X to Y of Z results -->
                <div class="mb-2 mb-md-0 text-muted">
                    @if($messages->total() > 0)
                        Showing <span class="fw-semibold">{{ $messages->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $messages->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $messages->total() }}</span> 
                        {{ $messages->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <!-- Right: Pagination links -->
                <div>
                    @if($messages->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous Page Link --}}
                                @if($messages->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">‹</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $messages->previousPageUrl() }}" rel="prev">‹</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach($messages->getUrlRange(1, $messages->lastPage()) as $page => $url)
                                    @if($page == $messages->currentPage())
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
                                @if($messages->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $messages->nextPageUrl() }}" rel="next">›</a>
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




