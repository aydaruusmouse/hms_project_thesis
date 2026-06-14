<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Haldoor Hospital</title>
    <link rel="stylesheet" href="{{ asset('css/hms.css') }}">
</head>
<body class="auth-page">
<div class="auth-card">
    <div class="auth-header">
        <h1>Haldoor Hospital</h1>
        <p>Sign in to continue</p>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="post" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <label class="remember-row">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <div class="auth-demo">
        <p><strong>Demo accounts</strong> (password: <code>password</code>)</p>
        <ul>
            <li><strong>Admin:</strong> admin@hms.local</li>
            <li><strong>Reception:</strong> reception@hms.local</li>
            <li><strong>Laboratory:</strong> lab@hms.local</li>
            <li><strong>Doctor:</strong> doctor@hms.local</li>
        </ul>
    </div>
</div>
</body>
</html>
