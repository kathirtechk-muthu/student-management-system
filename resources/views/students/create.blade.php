
@extends('layouts.app')

@section('title', 'Add Student')

@section('page-heading', 'Add New Student')

@section('content')

<div class="content-card">

    <div class="mb-4">
        <h5 class="fw-bold">Student Information</h5>
        <p class="text-secondary small">Enter the student details below.</p>
    </div>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Student Name *</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Enter student name"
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
                       value="{{ old('email') }}"
                       placeholder="Enter email address"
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
                       value="{{ old('phone') }}"
                       placeholder="Enter phone number">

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
                            {{ old('course') == $course ? 'selected' : '' }}>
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
                            {{ old('gender') == $gender ? 'selected' : '' }}>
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
                       value="{{ old('date_of_birth') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Status *</label>

                <select name="status" class="form-select" required>

                    <option value="Active"
                        {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="Inactive"
                        {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control"
                          rows="3"
                          placeholder="Enter student address">{{ old('address') }}</textarea>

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
                <i class="bi bi-check-lg me-2"></i>
                Save Student
            </button>

        </div>

    </form>

</div>

@endsection
