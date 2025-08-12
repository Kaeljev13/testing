@extends('layouts.auth')

@section('title', 'User Login - MCC News Aggregator')

@section('content')
<div class="auth-container">
    <div class="auth-header">
       
        <h1>MCC-NAC</h1>
        <h2>Login Form</h2>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('user.login') }}" id="userLoginForm">
        @csrf
        
        <div class="form-group">
            <label for="ms365_account">MS365 Account</label>
            <input type="email" 
                   id="ms365_account" 
                   name="ms365_account" 
                   class="form-control @error('ms365_account') error @enderror" 
                   value="{{ old('ms365_account') }}" 
                   placeholder="Enter your MS365 email"
                   required>
            @error('ms365_account')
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
                       placeholder="Enter your password"
                       required>
                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                    <i class="fas fa-eye" id="password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="divider"></div>

        <button type="submit" class="btn">Login</button>
    </form>

    <div class="auth-links">
        <a href="{{ route('user.register') }}">Don't have an account? Signup</a>
        
       
    </div>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        color: #667eea;
    }

    .password-toggle:focus {
        outline: none;
        color: #667eea;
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

    // Check if login was successful
    @if(session('login_success'))
        Swal.fire({
            title: 'Welcome to MCC Portal!',
            text: 'Login successful! Redirecting to your dashboard...',
            icon: 'success',
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            background: '#fff',
            color: '#333',
            iconColor: '#667eea',
            customClass: {
                popup: 'animated fadeInDown'
            }
        }).then(() => {
            window.location.href = "{{ route('user.dashboard') }}";
        });
    @endif

    // Handle form submission with loading state
    document.getElementById('userLoginForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
        submitBtn.disabled = true;
        
        // Show loading alert
        Swal.fire({
            title: 'Logging in...',
            text: 'Please wait while we verify your credentials',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });

    // Handle login errors
    @if($errors->any())
        Swal.fire({
            title: 'Login Failed',
            text: 'Invalid credentials. Please check your email and password.',
            icon: 'error',
            confirmButtonText: 'Try Again',
            confirmButtonColor: '#ef4444',
            background: '#fff',
            color: '#333'
        });
    @endif
</script>
@endsection