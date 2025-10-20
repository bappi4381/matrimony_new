@extends('admin.dashboard')

@section('header', 'Edit Blog')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Edit Blog</h4>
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

                <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Published Date</label>
                        <input type="date" name="published_at" class="form-control" 
                            value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d') : '') }}" 
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="6" placeholder="Enter blog content...">{{ old('content', $blog->content) }}</textarea>
                    </div>  
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" width="200" class="rounded mb-3">
                        @endif
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Leave blank if you don't want to update the image.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_published" class="form-select">
                            <option value="0" {{ old('is_published', $blog->is_published) == '0' ? 'selected' : '' }}>Draft</option>
                            <option value="1" {{ old('is_published', $blog->is_published) == '1' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Blog</button>
                </form>
            </div>  
        </div>
    </div>
</div>
@endsection