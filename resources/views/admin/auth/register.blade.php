@extends('layouts.auth')

@section('title', 'Admin Registration - MCC News Aggregator')

@section('content')
<div class="auth-container">
    <div class="auth-header">
    
        <h1>Admin Registration</h1>
        <p>News Aggregator with Chatbot</p>
    </div>

    <form method="POST" action="{{ route('admin.register') }}">
        @csrf
        
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" 
                   id="username" 
                   name="username" 
                   class="form-control @error('username') error @enderror" 
                   value="{{ old('username') }}" 
                   placeholder="Enter username"
                   required>
            @error('username')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-input-container">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') error @enderror"
                       placeholder="Enter password"
                       required>
                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                    <i class="fas fa-eye" id="password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <div class="password-input-container">
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control @error('password_confirmation') error @enderror"
                       placeholder="Confirm password"
                       required>
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                    <i class="fas fa-eye" id="password_confirmation-eye"></i>
                </button>
            </div>
            @error('password_confirmation')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Register</button>
    </form>

    <div class="auth-links">
        <a href="{{ route('admin.login') }}">Already have an account? Login</a>
        <a href="{{ route('user.login') }}">User Login</a>
    </div>
</div>

<style>
    .password-input-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-input-container input {
        padding-right: 45px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        cursor: pointer;
        color: #6b7280;
        font-size: 16px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        transition: color 0.2s ease;
    }

    .password-toggle:hover {
        color: #4f46e5;
    }

    .password-toggle:focus {
        outline: none;
        color: #4f46e5;
    }
</style>

<script>
    // Password toggle functionality
    function togglePassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(inputId + '-eye');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
@endsection
