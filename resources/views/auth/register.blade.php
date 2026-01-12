@extends('layouts.auth')

@section('title', 'Register - Sleepy Panda')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/image.png') }}" alt="Logo" class="logo-img" style="width: 80px; height: 80px;">
            <h1>Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Create your admin account to access the Sleepy Panda dashboard.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" id="registerForm">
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
                <div class="invalid-feedback" id="emailError" style="display: none; color: #ff6b6b; font-size: 12px; margin-top: 5px;">
                    username/password incorrect
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Enter your password (min 8 characters)"
                           required
                           minlength="8">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="bi bi-eye" id="password-icon"></i>
                    </button>
                </div>
                <div class="invalid-feedback" id="passwordError" style="display: none; color: #ff6b6b; font-size: 12px; margin-top: 5px;">
                    username/password incorrect
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Confirm your password"
                           required
                           minlength="8">
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                        <i class="bi bi-eye" id="password_confirmation-icon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#" style="color: var(--accent-teal);">Terms & Conditions</a>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="registerBtn" disabled>
                <i class="bi bi-person-plus me-2"></i>Register
            </button>
        </form>

        <div class="divider">
            <span>or</span>
        </div>

        <div class="auth-link">
            <span style="color: var(--text-secondary);">Already have an account?</span>
            <a href="{{ route('login') }}">Login here</a>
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

    function validateForm() {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        const terms = document.getElementById('terms').checked;
        const btn = document.getElementById('registerBtn');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        
        let isValid = true;
        
        // Check if email is valid and not @ganteng.com domain
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValidEmail = emailRegex.test(email);
        const isGantengDomain = email.toLowerCase().includes('@ganteng.com');
        
        if (email && (!isValidEmail || isGantengDomain)) {
            emailError.style.display = 'block';
            isValid = false;
        } else {
            emailError.style.display = 'none';
        }
        
        // Check password length
        if (password && password.length < 8) {
            passwordError.style.display = 'block';
            isValid = false;
        } else {
            passwordError.style.display = 'none';
        }
        
        // Check password match
        const passwordsMatch = password === passwordConfirm && passwordConfirm.length >= 8;
        
        // Enable/disable button
        if (isValid && isValidEmail && !isGantengDomain && password.length >= 8 && passwordsMatch && terms) {
            btn.disabled = false;
        } else {
            btn.disabled = true;
        }
    }

    // Real-time validation
    document.getElementById('registerForm').addEventListener('input', validateForm);
    document.getElementById('terms').addEventListener('change', validateForm);
</script>
@endpush
