@extends('admin.dashboard')
@section('header', 'Video Blogs Management')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Edit Video Blog</h4>
                <a href="{{ route('admin.videoblogs.index') }}" class="btn btn-secondary">Back to List</a>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.videoblogs.update', $videoblog->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $videoblog->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="5">{{ old('description', $videoblog->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">YouTube Link</label>
                        <input type="url" name="youtube_link" class="form-control" value="{{ old('youtube_link', $videoblog->youtube_link) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Published Date</label>
                        <input type="date" name="published_at" class="form-control" 
                            value="{{ old('published_at', $videoblog->published_at ? $videoblog->published_at->format('Y-m-d') : '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $videoblog->is_active ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$videoblog->is_active ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Update Video Blog</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
