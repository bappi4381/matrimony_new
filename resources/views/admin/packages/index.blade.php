@extends('admin.dashboard')
@section('header','Package Management')
@section('content')

<div class="row">
    <div class="col-md-12">
       <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title">Packages</h4>
                <a href="{{ route('admin.packages.create') }}" class="btn btn-success mb-3">
                    <i class="bi bi-plus-circle"></i> Add Package
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Connections</th>
                        <th>Price</th>
                        <th>Approved Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($packages as $package)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $package->name }}</td>
                        <td>{{ $package->connections }}</td>
                        <td>{{ $package->price }} ৳</td>
                        <td>{{ $package->approved_price }} ৳</td>
                        <td>
                            @if($package->is_active)
                                ✅ Active
                            @else
                                ❌ Inactive
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this package?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
       </div>
    </div>
</div>


@endsection
