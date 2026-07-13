<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Descodes Uganda CMS</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-body">
  <div class="login-card">
    <div class="login-brand">
      <span class="brand-mark">D</span>
      <h1>Descodes Uganda</h1>
      <p>CMS Admin Dashboard</p>
    </div>
    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif
    <form method="post" action="{{ route('admin.login.attempt') }}">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <div class="checkbox-row" style="margin-bottom:16px;">
        <input type="checkbox" name="remember" id="remember">
        <label for="remember" style="margin:0;">Remember me</label>
      </div>
      <button type="submit" class="btn-primary" style="width:100%;">Log In</button>
    </form>
    <p class="login-hint">Default: <b>admin@descodesuganda.org</b> / <b>Descodes@2025</b> — change after first login.</p>
    <a href="{{ route('home') }}" class="back-link">&larr; Back to website</a>
  </div>
</body>
</html>
