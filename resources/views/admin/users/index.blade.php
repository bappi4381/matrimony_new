@extends('admin.dashboard')
@section('header', 'All Users')

@section('content')
<div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="card-title">Users</h4>
            <a href="{{ route('admin.users.active') }}" class="btn btn-success mb-3">View Active Users</a>
          </div>
          <table class="table table-bordered table-striped">
              <thead class="table-light">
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
                  @forelse($users as $user)
                  <tr>
                      <td>{{ $user->id }}</td>
                      <td>{{ $user->name }}</td>
                      <td>{{ $user->email }}</td>
                      <td>
                          @if($user->profile?->is_active)
                              <span class="badge bg-success">✅ Completed</span>
                          @else
                              <span class="badge bg-warning">❌ Incomplete</span>
                          @endif
                      </td>
                      <td>
                          @forelse($user->purchases as $purchase)
                              {{ $purchase->package?->name ?? '—' }}<br>
                          @empty
                              —
                          @endforelse
                      </td>
                      <td>
                          @forelse($user->purchases as $purchase)
                              {{ $purchase->remaining_connections ?? 0 }}<br>
                          @empty
                              0
                          @endforelse
                      </td>
                      <td>
                          <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-primary">View</a>
                          @if(!$user->profile)
                          <a href="{{ route('admin.users.biodata', $user->id) }}" class="btn btn-sm btn-success">Add Biodata</a>
                          @endif
                      </td>
                  </tr>
                  @empty
                  <tr>
                      <td colspan="7" class="text-center">No users found</td>
                  </tr>
                  @endforelse
              </tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap py-3 border-top">
                <!-- Left: Showing X to Y of Z results -->
                <div class="mb-2 mb-md-0 text-muted">
                    @if($users->total() > 0)
                        Showing <span class="fw-semibold">{{ $users->firstItem() }}</span> 
                        to <span class="fw-semibold">{{ $users->lastItem() }}</span> 
                        of <span class="fw-semibold">{{ $users->total() }}</span> 
                        {{ $users->total() == 1 ? 'result' : 'results' }}
                    @else
                        <span class="text-muted">No results found</span>
                    @endif
                </div>

                <!-- Right: Pagination links -->
                <div>
                    @if($users->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous Page Link --}}
                                @if($users->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">‹</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users->previousPageUrl() }}" rel="prev">‹</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                    @if($page == $users->currentPage())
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
                                @if($users->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $users->nextPageUrl() }}" rel="next">›</a>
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
