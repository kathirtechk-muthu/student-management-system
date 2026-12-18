
@extends('layouts.app')

@section('title', 'Admin Login')

@section('page-heading', 'Admin Login')

@section('content')

<div class="auth-wrapper">

    <div class="auth-card">

        <div class="text-center mb-4">

            <div class="auth-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h3 class="fw-bold mt-3">
                STUDENT<span class="text-primary">HUB.</span>
            </h3>

            <p class="text-muted">Login to your administrator account</p>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Enter your email"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required>
            </div>

            <div class="text-end mb-4">
                <a href="{{ route('password.request') }}"
                   class="auth-link">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Login
            </button>

        </form>

    </div>

</div>

@endsection
