@extends('layouts.auth')

@section('title', 'Login - Sleepy Panda')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/image.png') }}" alt="Logo" class="logo-img" style="width: 80px; height: 80px;">
            <h1>Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Welcome to the Admin Dashboard of Sleepy Panda! Please log in with your email and password.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" 
                       class="form-control" 
                       id="email" 
                       name="email" 
                       placeholder="Enter your email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Enter your password"
                           required
                           minlength="8">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="bi bi-eye" id="password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="{{ route('forgot.password') }}" class="text-decoration-none" style="color: var(--accent-teal); font-size: 14px;">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="btn btn-primary" id="loginBtn">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>

        <div class="divider">
            <span>or</span>
        </div>

        <div class="auth-link">
            <span style="color: var(--text-secondary);">Don't have an account?</span>
            <a href="{{ route('register') }}">Register here</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '-icon');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Real-time validation
    document.getElementById('loginForm').addEventListener('input', function() {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const btn = document.getElementById('loginBtn');
        
        // Check if email is valid and not @ganteng.com domain
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValidEmail = emailRegex.test(email);
        const isGantengDomain = email.toLowerCase().includes('@ganteng.com');
        
        // Check password length
        const isValidPassword = password.length >= 8;
        
        // Enable/disable button
        if (isValidEmail && !isGantengDomain && isValidPassword) {
            btn.disabled = false;
        } else {
            btn.disabled = true;
        }
    });

    // Initial state
    document.getElementById('loginBtn').disabled = true;
</script>
@endpush
