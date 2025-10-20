@extends('admin.dashboard')
@section('header', 'Edit Success Story')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Success Story</h4>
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

                <form action="{{ route('admin.success-stories.update', $successStory->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $successStory->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="author_name" class="form-label">Author Name</label>
                        <input type="text" name="author_name" id="author_name" class="form-control" value="{{ old('author_name', $successStory->author_name) }}">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5">{{ old('description', $successStory->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        @if ($successStory->image)
                            <img src="{{ asset('storage/' . $successStory->image) }}" width="100" class="mt-2">
                        @endif
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_published" id="is_published" class="form-check-input" value="1" 
                        {{ old('is_published', $successStory->is_published) ? 'checked' : '' }}>
                        <label for="is_published" class="form-check-label">Published</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Story</button>
                    <a href="{{ route('admin.success-stories.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
