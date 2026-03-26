<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .auth-link {
            margin-top: 12px;
            text-align: center;
            font-size: 14px;
        }
        .auth-link a {
            color: #2c3e50;
            font-weight: 700;
            text-decoration: none;
        }
        .login-box select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background: #fff;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <h2>Create Account</h2>
        <p style="text-align:center; margin: 0 0 12px; color:#4b5b70; font-size:13px;">
            Admin account is created by system. Customer and employee accounts require admin approval after registration.
        </p>
        @if(!empty($selectedTable))
            <p style="text-align:center; margin: 0 0 12px; color:#2c3e50; font-size:13px; font-weight:600;">
                You selected Table {{ $selectedTable->table_number }} from Services. Choose Customer role to submit this reservation request.
            </p>
        @endif

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            @if(!empty($selectedTable))
                <input type="hidden" name="table_id" value="{{ $selectedTable->id }}">
            @endif

            <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="employee" {{ old('role') === 'employee' ? 'selected' : '' }}>Employee</option>
            </select>
            @error('role')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password" placeholder="Password (min 6 chars)" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

            <button type="submit">Sign Up</button>
        </form>

        <p class="auth-link">Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
</div>

</body>
</html>
