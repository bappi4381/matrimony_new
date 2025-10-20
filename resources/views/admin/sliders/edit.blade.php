@extends('admin.dashboard')

@section('header', 'Edit Slider')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Edit Slider</h4>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">Back to Sliders</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Current Slider Image</label><br>  
                    <img src="{{ asset('storage/' . $slider->slider_img) }}" width="200" class="rounded mb-3">
                    <input type="file" name="slider_img" class="form-control">
                    <small class="text-muted">Leave blank if you don't want to update the image.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slider Content</label>
                    <textarea name="slider_content" class="form-control" rows="4" placeholder="Enter slider content...">{{ old('slider_content', $slider->slider_content) }}</textarea>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ $slider->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
                <button type="submit" class="btn btn-primary">Update Slider</button>
            </form>
        </div>
    </div>
</div>
@endsection
