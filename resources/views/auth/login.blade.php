<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="login-container">
    <div class="login-box">

        <h2>Restaurant Login</h2>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter Email" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="password" name="password" placeholder="Enter Password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Login</button>
        </form>

        <p style="margin-top:12px; text-align:center; font-size:14px;">
            New user? <a href="{{ route('register') }}" style="color:#2c3e50; font-weight:700; text-decoration:none;">Create account</a>
        </p>

    </div>
</div>

</body>
</html>
