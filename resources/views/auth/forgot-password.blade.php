
@extends('layouts.app')

@section('title', 'Forgot Password')

@section('page-heading', 'Forgot Password')

@section('content')

<div class="auth-wrapper">

    <div class="auth-card">

        <div class="text-center mb-4">

            <div class="auth-logo">
                <i class="bi bi-key-fill"></i>
            </div>

            <h3 class="fw-bold mt-3">Forgot Password?</h3>

            <p class="text-muted">
                Enter your registered email to receive a password reset link.
            </p>

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Enter your registered email"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-envelope me-2"></i>
                Send Reset Link
            </button>

        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="auth-link">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Login
            </a>
        </div>

    </div>

</div>

@endsection
