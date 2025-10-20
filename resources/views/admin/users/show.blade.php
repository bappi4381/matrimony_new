@extends('admin.dashboard')
@section('header', 'User Details: '.$user->name)

@section('content')
<div class="row">
    <div class="col-md-6">
        <h4>User Info</h4>
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Profile Status:</strong> 
            @if($user->profile) ✅ Completed @else ❌ Incomplete @endif
        </p>

        @if($user->profile)
        <h5>Biodata</h5>
        <p><strong>Bio:</strong> {{ $user->profile->bio }}</p>
        <p><strong>Gender:</strong> {{ $user->profile->gender }}</p>
        <p><strong>Phone:</strong> {{ $user->profile->phone_number }}</p>
        <p><strong>Birthdate:</strong> {{ $user->profile->birthdate }}</p>
        <p><strong>Father:</strong> {{ $user->profile->father_name }}</p>
        <p><strong>Mother:</strong> {{ $user->profile->mother_name }}</p>
        @endif
    </div>

    <div class="col-md-6">
        <h4>Packages Purchased</h4>
        @if($user->purchases->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Package Name</th>
                    <th>Total Connections</th>
                    <th>Remaining Connections</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->purchases as $purchase)
                <tr>
                    <td>{{ $purchase->package->name }}</td>
                    <td>{{ $purchase->total_connections }}</td>
                    <td>{{ $purchase->remaining_connections }}</td>
                    <td>{{ $purchase->price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p>No packages purchased yet.</p>
        @endif
    </div>
</div>
@endsection
