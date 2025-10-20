@extends('admin.dashboard')
@section('header', 'Edit Package: '.$package->name)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Edit Package</h4>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <form action="{{ route('admin.packages.update', $package->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Package Name</label>
                        <input type="text" name="name" value="{{ old('name', $package->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="connections" class="form-label">Connections</label>
                        <input type="number" name="connections" value="{{ old('connections', $package->connections) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" name="price" value="{{ old('price', $package->price) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="approved_price" class="form-label">Approved Price</label>
                        <input type="number" name="approved_price" value="{{ old('approved_price', $package->approved_price) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="is_active" class="form-label">Active</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active', $package->is_active) ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !old('is_active', $package->is_active) ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Package</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
