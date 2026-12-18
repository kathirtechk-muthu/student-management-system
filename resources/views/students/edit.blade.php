
@extends('layouts.app')

@section('title', 'Edit Student')

@section('page-heading', 'Edit Student')

@section('content')

<div class="content-card">

    <div class="edit-header mb-4">

        <div>
            <h5 class="fw-bold mb-1">Update Student Information</h5>

            <p class="text-secondary small mb-0">
                Edit the details of {{ $student->name }}
            </p>
        </div>

        <span class="badge bg-primary-subtle text-primary">
            Student ID: {{ $student->id }}
        </span>

    </div>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Student Name *</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $student->name) }}"
                       required>

                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Email Address *</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $student->email) }}"
                       required>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Phone Number</label>

                <input type="text"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone', $student->phone) }}">

                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Course *</label>

                <select name="course" class="form-select" required>
                    <option value="">Select Course</option>

                    @foreach([
                        'PHP Development',
                        'Laravel Development',
                        'Web Development',
                        'Full Stack Development'
                    ] as $course)

                        <option value="{{ $course }}"
                            {{ old('course', $student->course) == $course ? 'selected' : '' }}>
                            {{ $course }}
                        </option>

                    @endforeach

                </select>

                @error('course')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Gender</label>

                <select name="gender" class="form-select">
                    <option value="">Select Gender</option>

                    @foreach(['Male', 'Female', 'Other'] as $gender)

                        <option value="{{ $gender }}"
                            {{ old('gender', $student->gender) == $gender ? 'selected' : '' }}>
                            {{ $gender }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Date of Birth</label>

                <input type="date"
                       name="date_of_birth"
                       class="form-control"
                       value="{{ old('date_of_birth', $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Student Status *</label>

                <select name="status" class="form-select" required>

                    <option value="Active"
                        {{ old('status', $student->status) == 'Active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="Inactive"
                        {{ old('status', $student->status) == 'Inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control"
                          rows="4"
                          placeholder="Enter student address">{{ old('address', $student->address) }}</textarea>

                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <hr class="my-4">

        <div class="form-actions">

            <a href="{{ route('students.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>
                Update Student
            </button>

        </div>

    </form>

</div>

@endsection
