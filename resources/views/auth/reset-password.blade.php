@extends('layouts.auth')

@section('title', 'Reset Password - Sleepy Panda')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/image.png') }}" alt="Logo" class="logo-img" style="width: 80px; height: 80px;">
            <h1>Sleepy Panda</h1>
        </div>
        
        <p class="auth-subtitle">
            Enter your new password below.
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

        <form method="POST" action="{{ route('reset.password.submit') }}" id="resetForm">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Enter new password (min 8 characters)"
                           required
                           minlength="8">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="bi bi-eye" id="password-icon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Confirm new password"
                           required
                           minlength="8">
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                        <i class="bi bi-eye" id="password_confirmation-icon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" id="resetBtn" disabled>
                <i class="bi bi-key me-2"></i>Reset Password
            </button>
        </form>

        <div class="divider">
            <span>or</span>
        </div>

        <div class="auth-link">
            <a href="{{ route('login') }}">Back to Login</a>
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
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        const btn = document.getElementById('resetBtn');
        
        if (password.length >= 8 && password === passwordConfirm) {
            btn.disabled = false;
        } else {
            btn.disabled = true;
        }
    }

    document.getElementById('resetForm').addEventListener('input', validateForm);
</script>
@endpush
