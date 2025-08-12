@extends('layouts.auth')

@section('title', 'User Registration - MCC News Aggregator')

@section('content')
<div class="auth-container">
    <div class="auth-header">
        <h1>Registration Form</h1>
        <p>News Aggregator with Chatbot</p>
    </div>

    <form method="POST" action="{{ route('user.register') }}">
        @csrf
        
        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" 
                   id="first_name" 
                   name="first_name" 
                   class="form-control @error('first_name') error @enderror" 
                   value="{{ old('first_name') }}" 
                   placeholder="Enter first name"
                   pattern="[A-Za-z' ]+" 
                   title="Only letters and single quotation marks are allowed"
                   required>
            @error('first_name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="middle_name">Middle Name</label>
            <input type="text" 
                   id="middle_name" 
                   name="middle_name" 
                   class="form-control @error('middle_name') error @enderror" 
                   value="{{ old('middle_name') }}" 
                   placeholder="Enter middle name (optional)"
                   pattern="[A-Za-z' ]+" 
                   title="Only letters and single quotation marks are allowed">
            @error('middle_name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="surname">Surname</label>
            <input type="text" 
                   id="surname" 
                   name="surname" 
                   class="form-control @error('surname') error @enderror" 
                   value="{{ old('surname') }}" 
                   placeholder="Enter surname"
                   pattern="[A-Za-z' ]+" 
                   title="Only letters and single quotation marks are allowed"
                   required>
            @error('surname')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ms365_account">MS365 Account</label>
            <input type="email" 
                   id="ms365_account" 
                   name="ms365_account" 
                   class="form-control @error('ms365_account') error @enderror" 
                   value="{{ old('ms365_account') }}" 
                   placeholder="name.surname@mcclawis.edu.ph"
                   required>
            @error('ms365_account')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" 
                    name="role" 
                    class="form-control @error('role') error @enderror" 
                    required>
                <option value="">Select Role</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                <option value="faculty" {{ old('role') == 'faculty' ? 'selected' : '' }}>Faculty</option>
            </select>
            @error('role')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group department-field" id="department-field">
            <label for="department">Department</label>
            <select id="department"
                    name="department"
                    class="form-control @error('department') error @enderror">
                <option value="">Select Department</option>
                <option value="BSIT" {{ old('department') == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                <option value="BSBA" {{ old('department') == 'BSBA' ? 'selected' : '' }}>BSBA</option>
                <option value="BEED" {{ old('department') == 'BEED' ? 'selected' : '' }}>BEED</option>
                <option value="BSHM" {{ old('department') == 'BSHM' ? 'selected' : '' }}>BSHM</option>
                <option value="BSED" {{ old('department') == 'BSED' ? 'selected' : '' }}>BSED</option>
            </select>
            @error('department')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group year-level-field" id="year-level-field">
            <label for="year_level">Year Level</label>
            <select id="year_level"
                    name="year_level"
                    class="form-control @error('year_level') error @enderror">
                <option value="">Select Year Level</option>
                <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
            </select>
            @error('year_level')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group password-field">
            <label for="password">Password</label>
            <div class="password-input-container">
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control @error('password') error @enderror" 
                       placeholder="Enter password"
                       required>
                <span class="toggle-password" onclick="togglePassword('password')">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group password-field">
            <label for="password_confirmation">Confirm Password</label>
            <div class="password-input-container">
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       class="form-control @error('password_confirmation') error @enderror" 
                       placeholder="Confirm password"
                       required>
                <span class="toggle-password" onclick="togglePassword('password_confirmation')">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            @error('password_confirmation')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Register</button>
    </form>

    <div class="auth-links">
        <a href="{{ route('unified.login') }}">Already have an account? Login</a>
    </div>
</div>

<script>
    function togglePassword(fieldId) {
        const passwordField = document.getElementById(fieldId);
        const icon = document.querySelector(`#${fieldId} + .toggle-password i`);
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function validateNameInput(event) {
        const allowedChars = /[A-Za-z' ]/;
        if (!allowedChars.test(event.key)) {
            event.preventDefault();
        }
    }

    document.getElementById('first_name').addEventListener('keypress', validateNameInput);
    document.getElementById('middle_name').addEventListener('keypress', validateNameInput);
    document.getElementById('surname').addEventListener('keypress', validateNameInput);
</script>

<style>
    .password-field {
        position: relative;
    }
    
    .password-input-container {
        position: relative;
    }
    
    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
    }
    
    .toggle-password:hover {
        color: #333;
    }
    
    .form-control {
        padding-right: 35px; /* Make space for the eye icon */
    }
</style>
@endsection