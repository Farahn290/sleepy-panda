@extends('layouts.auth')

@section('title', 'Forgot Password - Sleepy Panda')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/image.png') }}" alt="Logo" class="logo-img" style="width: 80px; height: 80px;">
            <h1>Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Enter your email address and we'll send you an OTP to reset your password.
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

        <form method="POST" action="{{ route('forgot.password.submit') }}" id="forgotForm">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" 
                       class="form-control" 
                       id="email" 
                       name="email" 
                       placeholder="Enter your registered email"
                       value="{{ old('email') }}"
                       required>
                <div class="invalid-feedback" id="emailError" style="display: none; color: #ff6b6b; font-size: 12px; margin-top: 5px;">
                    email tidak boleh kosong
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="submitBtn">
                <i class="bi bi-envelope me-2"></i>Send OTP
            </button>
        </form>

        <div class="divider">
            <span>or</span>
        </div>

        <div class="auth-link">
            <span style="color: var(--text-secondary);">Remember your password?</span>
            <a href="{{ route('login') }}">Back to Login</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('forgotForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value;
        const emailError = document.getElementById('emailError');
        
        if (!email.trim()) {
            e.preventDefault();
            emailError.textContent = 'email tidak boleh kosong';
            emailError.style.display = 'block';
            return false;
        }
        
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            emailError.textContent = 'Email Anda Salah';
            emailError.style.display = 'block';
            return false;
        }
        
        emailError.style.display = 'none';
    });

    document.getElementById('email').addEventListener('input', function() {
        document.getElementById('emailError').style.display = 'none';
    });
</script>
@endpush
