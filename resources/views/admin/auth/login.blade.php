<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Utpol Sikder Portfolio</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-login">
    <div class="login-box">
        <h2>Admin Login</h2>
        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div>
                <label>Email:</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>