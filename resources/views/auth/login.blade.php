@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6">
                <div class="card border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <!-- Header with gradient -->
                    <div class="p-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center;">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <h2 class="fw-bold mb-2">Welcome Back!</h2>
                        <p class="mb-0 opacity-75">Login to your account</p>
                    </div>

                    <div class="card-body p-5">
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle me-3 fs-5"></i>
                                    <div>
                                        <strong>Please fix the following errors:</strong>
                                        <ul class="mb-0 mt-2 ms-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form method="POST" action="/login">
                            @csrf

                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light rounded-start">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" class="form-control form-control-lg border-0 bg-light rounded-end @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                                </div>
                                @error('email')
                                    <small class="text-danger mt-2 d-block"><i class="fas fa-info-circle"></i> {{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light rounded-start">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" class="form-control form-control-lg border-0 bg-light rounded-end @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Enter your password" required>
                                </div>
                                @error('password')
                                    <small class="text-danger mt-2 d-block"><i class="fas fa-info-circle"></i> {{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-lg w-100 fw-bold rounded-3 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; padding: 0.75rem;">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button>
                        </form>

                        <div class="position-relative mb-4">
                            <hr>
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 text-muted small">or</span>
                        </div>

                        <p class="text-center text-muted mb-0">
                            Don't have an account? 
                            <a href="/register" class="fw-bold text-decoration-none" style="color: #667eea;">Create one now</a>
                        </p>
                    </div>
                </div>

                <!-- Footer text -->
                <p class="text-center text-muted small mt-4">
                    <i class="fas fa-shield-alt me-1"></i> Your data is secure and encrypted
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
