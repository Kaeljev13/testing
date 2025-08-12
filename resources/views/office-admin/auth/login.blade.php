@extends('layouts.auth')

@section('title', 'Office Admin Login - MCC News Aggregator')

@section('content')
<div class="auth-container">
    <div class="auth-header">
        <h1>Office Admin Login</h1>
        <p>News Aggregator with Chatbot</p>
    </div>

    <form method="POST" action="{{ route('office-admin.login') }}" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text"
                   id="username"
                   name="username"
                   class="form-control @error('username') error @enderror"
                   value="{{ old('username') }}"
                   required
                   autofocus>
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
                       required>
                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                    <i class="fas fa-eye" id="password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Login as Office Admin</button>
    </form>

    <div class="auth-links">
        <a href="{{ route('superadmin.login') }}">Super Admin Login</a>
        <a href="{{ route('department-admin.login') }}">Department Admin Login</a>
        <a href="{{ route('user.login') }}">User Login</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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
            title: 'Welcome Back!',
            text: 'Login successful! Redirecting to office admin dashboard...',
            icon: 'success',
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            background: '#fff',
            color: '#333',
            iconColor: '#10b981',
            customClass: {
                popup: 'animated fadeInDown'
            }
        }).then(() => {
            window.location.href = "{{ route('office-admin.dashboard') }}";
        });
    @endif

    // Show error message with SweetAlert
    @if($errors->any())
        Swal.fire({
            title: 'Login Failed',
            text: '{{ $errors->first() }}',
            icon: 'error',
            confirmButtonText: 'Try Again',
            confirmButtonColor: '#ef4444',
            background: '#fff',
            color: '#333'
        });
    @endif

    // Show success message for logout
    @if(session('success'))
        Swal.fire({
            title: 'Logged Out',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#10b981',
            background: '#fff',
            color: '#333'
        });
    @endif
</script>
@endsection
