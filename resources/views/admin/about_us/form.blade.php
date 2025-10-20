@extends('admin.dashboard')
@section('header', $about ? 'Edit About Us' : 'Add About Us')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('admin.about-us.save') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $about->title ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="5">{{ old('description', $about->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="mission" class="form-label">Mission</label>
                        <input type="text" name="mission" id="mission" class="form-control" value="{{ old('mission', $about->mission ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="vision" class="form-label">Vision</label>
                        <input type="text" name="vision" id="vision" class="form-control" value="{{ old('vision', $about->vision ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        @if(isset($about) && $about->image)
                            <img src="{{ asset('storage/' . $about->image) }}" width="100" class="mt-2">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $about ? 'Update About Us' : 'Save About Us' }}</button>
                    <a href="{{ route('admin.about-us.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
