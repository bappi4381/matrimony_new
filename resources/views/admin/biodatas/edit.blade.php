@extends('admin.dashboard')
@section('header', 'Edit Biodata')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.biodatas.update', $biodata->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Biodata Number --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Biodata Number</label>
                        <input type="text" value="{{ $biodata->biodata_number }}" class="form-control" readonly>
                    </div>

                    {{-- Full Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name', $biodata->full_name) }}" class="form-control" required>
                    </div>

                    {{-- Gender --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender', $biodata->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $biodata->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    {{-- Date of Birth --}}
                    <div class="mb-3">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" class="form-control"
                            value="{{ old('date_of_birth', optional($biodata->date_of_birth)->format('Y-m-d')) }}">
                    </div>

                    {{-- Religion / Community / Marital Status --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Religion</label>
                            <input type="text" name="religion" value="{{ old('religion', $biodata->religion) }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Community</label>
                            <input type="text" name="community" value="{{ old('community', $biodata->community) }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Marital Status</label>
                            <input type="text" name="marital_status" value="{{ old('marital_status', $biodata->marital_status) }}" class="form-control">
                        </div>
                    </div>

                    {{-- Height / Weight / Complexion --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Height</label>
                            <input type="text" name="height" value="{{ old('height', $biodata->height) }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Weight</label>
                            <input type="text" name="weight" value="{{ old('weight', $biodata->weight) }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Complexion</label>
                            <input type="text" name="complexion" value="{{ old('complexion', $biodata->complexion) }}" class="form-control">
                        </div>
                    </div>

                    {{-- Parents Info --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Father's Name</label>
                            <input type="text" name="father_name" value="{{ old('father_name', $biodata->father_name) }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mother's Name</label>
                            <input type="text" name="mother_name" value="{{ old('mother_name', $biodata->mother_name) }}" class="form-control">
                        </div>
                    </div>

                    {{-- Family Status --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Family Status</label>
                        <input type="text" name="family_status" value="{{ old('family_status', $biodata->family_status) }}" class="form-control">
                    </div>

                    {{-- About --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">About</label>
                        <textarea name="about" class="form-control" rows="3">{{ old('about', $biodata->about) }}</textarea>
                    </div>

                    {{-- Education --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Education</label>
                        <div id="education-fields">
                            @foreach(old('education', $biodata->education ?? ['']) as $edu)
                                <div class="input-group mb-2">
                                    <input type="text" name="education[]" value="{{ $edu }}" class="form-control" placeholder="Enter Education">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeField(this)">Remove</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addEducation()">+ Add Education</button>
                    </div>

                    {{-- Occupation --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Occupation</label>
                        <div id="occupation-fields">
                            @foreach(old('occupation', $biodata->occupation ?? ['']) as $occ)
                                <div class="input-group mb-2">
                                    <input type="text" name="occupation[]" value="{{ $occ }}" class="form-control" placeholder="Enter Occupation">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeField(this)">Remove</button>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addOccupation()">+ Add Occupation</button>
                    </div>

                    {{-- Address --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Present Address</label>
                            <input type="text" name="address[present]" value="{{ old('address.present', $biodata->address['present'] ?? '') }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Permanent Address</label>
                            <input type="text" name="address[permanent]" value="{{ old('address.permanent', $biodata->address['permanent'] ?? '') }}" class="form-control">
                        </div>
                    </div>

                    {{-- Contact Info --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $biodata->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email', $biodata->email) }}" class="form-control">
                        </div>
                    </div>

                    {{-- Photo --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Photo</label>
                        @if($biodata->photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$biodata->photo) }}" alt="Photo" width="100" class="rounded">
                            </div>
                        @endif
                        <input type="file" name="photo" class="form-control">
                    </div>

                    {{-- Active --}}
                    <div class="form-check mb-4">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active"
                            value="1" {{ old('is_active', $biodata->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>

                    {{-- Buttons --}}
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-save"></i> Update Biodata
                        </button>
                        <a href="{{ route('admin.biodatas.index') }}" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- Dynamic Field JS --}}
<script>
    function addEducation() {
        const container = document.getElementById('education-fields');
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" name="education[]" class="form-control" placeholder="Enter Education">
            <button type="button" class="btn btn-outline-danger" onclick="removeField(this)">Remove</button>
        `;
        container.appendChild(div);
    }

    function addOccupation() {
        const container = document.getElementById('occupation-fields');
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" name="occupation[]" class="form-control" placeholder="Enter Occupation">
            <button type="button" class="btn btn-outline-danger" onclick="removeField(this)">Remove</button>
        `;
        container.appendChild(div);
    }

    function removeField(button) {
        button.closest('.input-group').remove();
    }
</script>

@endsection
