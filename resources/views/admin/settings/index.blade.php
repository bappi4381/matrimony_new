@extends('admin.dashboard')
@section('header', 'Site Settings')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Site Name</label>
                <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Site Email</label>
                <input type="email" name="site_email" class="form-control" value="{{ $settings['site_email'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Logo</label>
                <input type="file" name="logo" class="form-control">
                @if(!empty($settings['logo']))
                    <img src="{{ asset('storage/' . $settings['logo']) }}" height="50">
                @endif
            </div>

            <div class="mb-3">
                <label>Favicon</label>
                <input type="file" name="favicon" class="form-control">
                @if(!empty($settings['favicon']))
                    <img src="{{ asset('storage/' . $settings['favicon']) }}" height="30">
                @endif
            </div>

            <div class="mb-3">
                <label>Facebook URL</label>
                <input type="text" name="facebook" class="form-control" value="{{ $settings['facebook'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Twitter URL</label>
                <input type="text" name="twitter" class="form-control" value="{{ $settings['twitter'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>LinkedIn URL</label>
                <input type="text" name="linkedin" class="form-control" value="{{ $settings['linkedin'] ?? '' }}">
            </div>

            <div class="mb-3">
                <label>Footer Text</label>
                <textarea name="footer_text" class="form-control">{{ $settings['footer_text'] ?? '' }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
            </div>
        </div>
    </div>
</div>
@endsection
