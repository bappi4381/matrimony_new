@extends('admin.dashboard')
@section('header', 'Message Details')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">Name</th>
                                <td>{{ $message->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $message->email }}</td>
                            </tr>
                            <tr>
                                <th>Subject</th>
                                <td>{{ $message->subject }}</td>
                            </tr>
                            <tr>
                                <th>Message</th>
                                <td>{{ $message->message }}</td>
                            </tr>
                            <tr>
                                <th>Received At</th>
                                <td>{{ $message->created_at->format('d M, Y h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-primary">Back to Messages</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
