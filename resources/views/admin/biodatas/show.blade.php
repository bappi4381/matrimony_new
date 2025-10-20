@extends('admin.dashboard')
@section('header', 'Biodata Details')
@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Biodata Details</h4>
        <a href="{{ route('admin.biodatas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Back to List
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-person-circle me-2"></i> {{ $biodata->full_name }}
                <small class="text-light fst-italic">({{ $biodata->biodata_number }})</small>
            </h5>
            <div>
                <a href="{{ route('admin.biodatas.edit', $biodata) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form action="{{ route('admin.biodatas.destroy', $biodata) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Are you sure you want to delete this biodata?')" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body">

            {{-- Photo --}}
            @if($biodata->photo)
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/'.$biodata->photo) }}" alt="Photo" 
                         class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
            @endif

            {{-- Basic Information --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">Basic Information</h5>
            <div class="row mb-2">
                <div class="col-md-4"><strong>Gender:</strong> {{ $biodata->gender ?? 'N/A' }}</div>
                <div class="col-md-4"><strong>Date of Birth:</strong> {{ $biodata->date_of_birth ? $biodata->date_of_birth->format('d M Y') : 'N/A' }}</div>
                <div class="col-md-4"><strong>Complexion:</strong> {{ $biodata->complexion ?? 'N/A' }}</div>
            </div>

            <div class="row mb-2">
                <div class="col-md-4"><strong>Religion:</strong> {{ $biodata->religion ?? 'N/A' }}</div>
                <div class="col-md-4"><strong>Community:</strong> {{ $biodata->community ?? 'N/A' }}</div>
                <div class="col-md-4"><strong>Marital Status:</strong> {{ $biodata->marital_status ?? 'N/A' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6"><strong>Height:</strong> {{ $biodata->height ?? 'N/A' }}</div>
                <div class="col-md-6"><strong>Weight:</strong> {{ $biodata->weight ?? 'N/A' }}</div>
            </div>

            {{-- Parents & Family --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">Family Information</h5>
            <div class="row mb-2">
                <div class="col-md-6"><strong>Father's Name:</strong> {{ $biodata->father_name ?? 'N/A' }}</div>
                <div class="col-md-6"><strong>Mother's Name:</strong> {{ $biodata->mother_name ?? 'N/A' }}</div>
            </div>
            <div class="mb-3"><strong>Family Status:</strong> {{ $biodata->family_status ?? 'N/A' }}</div>

            {{-- Education --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">Education</h5>
            <div class="mb-3">
                @if(!empty($biodata->education))
                    <ul class="list-group list-group-flush">
                        @foreach($biodata->education as $edu)
                            <li class="list-group-item"><i class="bi bi-mortarboard-fill text-primary me-2"></i>{{ $edu }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No education information available.</p>
                @endif
            </div>

            {{-- Occupation --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">Occupation</h5>
            <div class="mb-3">
                @if(!empty($biodata->occupation))
                    <ul class="list-group list-group-flush">
                        @foreach($biodata->occupation as $occ)
                            <li class="list-group-item"><i class="bi bi-briefcase-fill text-primary me-2"></i>{{ $occ }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No occupation information available.</p>
                @endif
            </div>

            {{-- Address --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">Address</h5>
            <div class="mb-3">
                <strong>Present Address:</strong> {{ $biodata->address['present'] ?? 'N/A' }} <br>
                <strong>Permanent Address:</strong> {{ $biodata->address['permanent'] ?? 'N/A' }}
            </div>

            {{-- Contact --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">Contact Information</h5>
            <div class="row mb-3">
                <div class="col-md-6"><strong>Phone:</strong> {{ $biodata->phone ?? 'N/A' }}</div>
                <div class="col-md-6"><strong>Email:</strong> {{ $biodata->email ?? 'N/A' }}</div>
            </div>

            {{-- About --}}
            <h5 class="border-bottom pb-2 mb-3 text-primary">About</h5>
            <p class="text-muted">{{ $biodata->about ?? 'No details available.' }}</p>

            {{-- Active Status --}}
            <div class="mt-4">
                <strong>Status:</strong>
                @if($biodata->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </div>

        </div>
    </div>
</div>

@endsection
