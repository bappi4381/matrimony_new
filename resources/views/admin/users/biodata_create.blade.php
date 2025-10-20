@extends('admin.dashboard')
@section('header', 'Add Biodata for User: '.$user->name)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Add Biodata</h4>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Back</a>
                </div>

                <form action="{{ route('admin.users.biodata', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea name="bio" id="bio" class="form-control">{{ old('bio') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-control" required>
                            <option value="">--Select--</option>
                            <option value="Male" {{ old('gender')=='Male'?'selected':'' }}>Male</option>
                            <option value="Female" {{ old('gender')=='Female'?'selected':'' }}>Female</option>
                            <option value="Other" {{ old('gender')=='Other'?'selected':'' }}>Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="height" class="form-label">Height (cm)</label>
                        <input type="number" name="height" value="{{ old('height') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="weight" class="form-label">Weight (kg)</label>
                        <input type="number" name="weight" value="{{ old('weight') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="complexion" class="form-label">Complexion</label>
                        <input type="text" name="complexion" value="{{ old('complexion') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="marital_status" class="form-label">Marital Status</label>
                        <input type="text" name="marital_status" value="{{ old('marital_status') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="religion" class="form-label">Religion</label>
                        <input type="text" name="religion" value="{{ old('religion') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="father_name" class="form-label">Father's Name</label>
                        <input type="text" name="father_name" value="{{ old('father_name') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="mother_name" class="form-label">Mother's Name</label>
                        <input type="text" name="mother_name" value="{{ old('mother_name') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="emergency_contact_number" class="form-label">Emergency Contact</label>
                        <input type="text" name="emergency_contact_number" value="{{ old('emergency_contact_number') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="birthdate" class="form-label">Birthdate</label>
                        <input type="date" name="birthdate" value="{{ old('birthdate') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="profile_picture" class="form-label">Profile Picture</label>
                        <input type="file" name="profile_picture" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="education" class="form-label">Education</label>
                        <input type="text" name="education" value="{{ old('education') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="occupation" class="form-label">Occupation</label>
                        <input type="text" name="occupation" value="{{ old('occupation') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="interests" class="form-label">Interests</label>
                        <textarea name="interests" class="form-control">{{ old('interests') }}</textarea>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>

                    <button type="submit" class="btn btn-success">Save Biodata</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
