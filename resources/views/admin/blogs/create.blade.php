@extends('admin.dashboard')
@section('header', 'Blogs Management')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Add New Blog</h4>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Back to Blogs</a>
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

                <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Published Date</label>
                        <input type="date" name="published_at" class="form-control" value="{{ old('published_at') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="6" placeholder="Enter blog content...">{{ old('content') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control">   
                        <small class="text-muted">Optional. Upload a relevant image for the blog.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_published" class="form-select">
                            <option value="0" {{ old('is_published') == '0' ? 'selected' : '' }}>Draft</option>
                            <option value="1" {{ old('is_published') == '1' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
               
                    <button type="submit" class="btn btn-primary">Create Blog</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection