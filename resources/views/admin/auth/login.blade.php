<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | {{ setting('site_name', 'Faith & Fun Global Foundation') }}</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-brand">
            <img src="/images/logo.png" alt="Faith & Fun Global Foundation">
            <h1>Admin Dashboard</h1>
            <p>Sign in to manage the website</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="form-grid">
            @csrf
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-control" placeholder="admin@faithandfunglobalfoundation.org">
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control" placeholder="Enter your password">
            </div>
            <label class="form-check">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me on this device
            </label>
            <button type="submit" class="btn btn-primary btn-block" style="padding:11px 16px;">Sign In</button>
        </form>

        <div class="auth-footer">
            <a href="/">&larr; Back to website</a>
        </div>
    </div>
</body>
</html>
