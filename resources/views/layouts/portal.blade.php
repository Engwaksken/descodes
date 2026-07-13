<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Portal') | Descodes Uganda</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<style>
  .portal-topbar {
    background: var(--navy); color: #fff; padding: 18px 32px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .portal-topbar .brand-mark { width: 38px; height: 38px; font-size: 17px; }
  .portal-topbar-inner { display: flex; align-items: center; gap: 12px; }
  .portal-topbar-inner strong { font-size: 15px; }
  .portal-body { max-width: 960px; margin: 0 auto; padding: 32px 24px; }
  .portal-auth-wrap { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: linear-gradient(160deg, var(--navy), var(--navy-light)); }
  .portal-auth-card { background: #fff; border-radius: 16px; padding: 40px; width: 460px; max-width: 92vw; box-shadow: 0 30px 60px rgba(0,0,0,.3); }
  .portal-auth-card h1 { font-size: 20px; color: var(--navy); margin-bottom: 4px; text-align: center; }
  .portal-auth-card p.sub { color: var(--muted); font-size: 13px; text-align: center; margin-bottom: 24px; }
  .role-choice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .role-choice-card { border: 1.5px solid var(--border); border-radius: 12px; padding: 24px 20px; text-align: center; transition: .2s; }
  .role-choice-card:hover { border-color: var(--gold); box-shadow: var(--shadow); }
  .role-choice-card .icon { font-size: 32px; margin-bottom: 10px; }
  .role-choice-card h3 { font-size: 15px; color: var(--navy); margin-bottom: 6px; }
  .role-choice-card p { font-size: 12.5px; color: var(--muted); margin-bottom: 14px; }
</style>
</head>
<body style="background: var(--bg);">

@hasSection('auth-body')
  @yield('auth-body')
@else
  <header class="portal-topbar">
    <div class="portal-topbar-inner">
      <span class="brand-mark">D</span>
      <strong>Descodes Uganda - Partner Portal</strong>
    </div>
    <form method="post" action="{{ route('portal.logout') }}">
      @csrf
      <button type="submit" style="background:none;border:1px solid rgba(255,255,255,.3);color:#fff;padding:8px 16px;border-radius:8px;cursor:pointer;font-size:13px;">Log Out</button>
    </form>
  </header>

  <div class="portal-body">
    @if(session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-error">
        <ul style="margin-left:18px;">
          @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </div>
@endif

</body>
</html>
