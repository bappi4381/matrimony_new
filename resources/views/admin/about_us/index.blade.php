@extends('admin.dashboard')
@section('header', 'About Us')
@section('content')
<div class="row">
    <div class="col-md-12">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @php
            $about = \App\Models\AboutUs::first();
        @endphp

        @if($about)
            <div class="card text-center">
                @if($about->image)
                    <img src="{{ asset('storage/' . $about->image) }}" class="card-img-top" alt="About Image" style="max-height: 300px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h3 class="card-title">{{ $about->title }}</h3>
                    <p>{{ $about->description }}</p>
                    @if($about->mission)
                        <p><strong>Mission:</strong> {{ $about->mission }}</p>
                    @endif
                    @if($about->vision)
                        <p><strong>Vision:</strong> {{ $about->vision }}</p>
                    @endif
                    <a href="{{ route('admin.about-us.form') }}" class="btn btn-warning">Edit About Us</a>
                </div>
            </div>
        @else
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted">No About Us information found.</p>
                    <a href="{{ route('admin.about-us.form') }}" class="btn btn-primary">Add About Us</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
