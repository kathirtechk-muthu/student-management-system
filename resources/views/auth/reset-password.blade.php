
@extends('layouts.app')

@section('title', 'Reset Password')

@section('page-heading', 'Reset Password')

@section('content')

<div class="auth-wrapper">

    <div class="auth-card">

        <div class="text-center mb-4">

            <div class="auth-logo">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h3 class="fw-bold mt-3">Reset Password</h3>

            <p class="text-muted">
                Create a new password for your account.
            </p>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ $email ?? old('email') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter new password"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm New Password</label>

                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Confirm new password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-check-circle me-2"></i>
                Reset Password
            </button>

        </form>

    </div>

</div>

@endsection
