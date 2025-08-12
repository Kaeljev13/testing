@extends('layouts.auth')

@section('title', 'Login - MCC News Aggregator')

@section('content')
<div class="auth-container">
    <div class="auth-header">
        <h1>MCC-NAC</h1>
        <h2>Login Form</h2>
        <p>Select your login type below</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message" style="background: #fef2f2; color: #dc2626; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.875rem; border: 1px solid #fecaca;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Login Type Selector -->
    <div class="login-type-selector">
        <div class="login-type-buttons">
            <button type="button" class="login-type-btn" data-type="user">
                Student/Faculty
            </button>
            <button type="button" class="login-type-btn" data-type="superadmin">
                Super Admin
            </button>
            <button type="button" class="login-type-btn" data-type="department-admin">
                Department Admin
            </button>
            <button type="button" class="login-type-btn" data-type="office-admin">
                Office Admin
            </button>
        </div>
    </div>

    <!-- Student/Faculty Login Form -->
    <form method="POST" action="{{ route('user.login') }}" id="user-form" class="login-form">
        @csrf
        
        <div class="form-group">
            <label for="user_ms365_account">MS365 Account</label>
            <input type="email" 
                   id="user_ms365_account" 
                   name="ms365_account" 
                   class="form-control @error('ms365_account') error @enderror" 
                   value="{{ old('ms365_account') }}" 
                   placeholder="Enter your MS365 email">
            @error('ms365_account')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="user_password">Password</label>
            <div class="password-input-container">
                <input type="password"
                       id="user_password"
                       name="password"
                       class="form-control @error('password') error @enderror">
                <button type="button" class="password-toggle" onclick="togglePassword('user_password')">
                    <i class="fas fa-eye" id="user_password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Login as Student/Faculty</button>
        
        <div class="auth-links">
            <a href="{{ route('user.register') }}">Don't have an account? Register</a>
        </div>
    </form>

    <!-- Super Admin Login Form -->
    <form method="POST" action="{{ route('superadmin.login') }}" id="superadmin-form" class="login-form">
        @csrf

        <div class="form-group">
            <label for="superadmin_username">Username</label>
            <input type="text"
                   id="superadmin_username"
                   name="username"
                   class="form-control @error('username') error @enderror"
                   value="{{ old('username') }}"
                   autofocus>
            @error('username')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="superadmin_password">Password</label>
            <div class="password-input-container">
                <input type="password"
                       id="superadmin_password"
                       name="password"
                       class="form-control @error('password') error @enderror">
                <button type="button" class="password-toggle" onclick="togglePassword('superadmin_password')">
                    <i class="fas fa-eye" id="superadmin_password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Login as Super Admin</button>
    </form>

    <!-- Department Admin Login Form -->
    <form method="POST" action="{{ url('department-admin/login') }}" id="department-admin-form" class="login-form">
        @csrf

        <div class="form-group">
            <label for="dept_admin_username">Username</label>
            <input type="text"
                   id="dept_admin_username"
                   name="username"
                   class="form-control @error('username') error @enderror"
                   value="{{ old('username') }}"
                   autofocus>
            @error('username')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="dept_admin_password">Password</label>
            <div class="password-input-container">
                <input type="password"
                       id="dept_admin_password"
                       name="password"
                       class="form-control @error('password') error @enderror">
                <button type="button" class="password-toggle" onclick="togglePassword('dept_admin_password')">
                    <i class="fas fa-eye" id="dept_admin_password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Login as Department Admin</button>
    </form>

    <!-- Office Admin Login Form -->
    <form method="POST" action="{{ route('office-admin.login') }}" id="office-admin-form" class="login-form">
        @csrf

        <div class="form-group">
            <label for="office_admin_username">Username</label>
            <input type="text"
                   id="office_admin_username"
                   name="username"
                   class="form-control @error('username') error @enderror"
                   value="{{ old('username') }}"
                   autofocus>
            @error('username')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="office_admin_password">Password</label>
            <div class="password-input-container">
                <input type="password"
                       id="office_admin_password"
                       name="password"
                       class="form-control @error('password') error @enderror">
                <button type="button" class="password-toggle" onclick="togglePassword('office_admin_password')">
                    <i class="fas fa-eye" id="office_admin_password-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Login as Office Admin</button>
    </form>
</div>
@endsection
