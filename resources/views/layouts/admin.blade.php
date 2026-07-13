<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard') | Descodes Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <div class="admin-brand">
      <span class="brand-mark">D</span>
      <div>
        <strong>Descodes</strong>
        <small>Admin Dashboard</small>
      </div>
    </div>
    <nav class="admin-nav">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-gauge-high"></i></span> Dashboard</a>
      <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-file-lines"></i></span> Pages</a>
      <a href="{{ route('admin.ventures.index') }}" class="{{ request()->routeIs('admin.ventures.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-briefcase"></i></span> Ventures</a>
      <a href="{{ route('admin.cohorts.index') }}" class="{{ request()->routeIs('admin.cohorts.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-graduation-cap"></i></span> Cohorts</a>
      <a href="{{ route('admin.investors.index') }}" class="{{ request()->routeIs('admin.investors.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-sack-dollar"></i></span> Donors / Investors</a>
      <a href="{{ route('admin.mentors.index') }}" class="{{ request()->routeIs('admin.mentors.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-chalkboard-user"></i></span> Mentors</a>
      <a href="{{ route('admin.media.index') }}" class="{{ request()->routeIs('admin.media.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-images"></i></span> Media Library</a>
      <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-envelope"></i></span> Messages</a>
      <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-users"></i></span> Users</a>
      <a href="{{ route('admin.email-settings.edit') }}" class="{{ request()->routeIs('admin.email-settings.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-server"></i></span> Email Settings</a>
      <a href="{{ route('admin.ai.index') }}" class="{{ request()->routeIs('admin.ai.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-robot"></i></span> AI Integrations</a>
      <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><span class="nav-icon"><i class="fas fa-gear"></i></span> Site Settings</a>
    </nav>
    <div class="admin-sidebar-footer">
      <a href="{{ route('home') }}" target="_blank"><i class="fas fa-arrow-up-right-from-square" style="margin-right:6px;"></i> View Website</a>
      <form method="post" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="logout-link" style="background:none;border:none;padding:0;cursor:pointer;font-size:13.5px;">
          <i class="fas fa-right-from-bracket" style="margin-right:6px;"></i>Log Out
        </button>
      </form>
    </div>
  </aside>

  <main class="admin-main">
    <header class="admin-topbar">
      <h1>@yield('title', 'Dashboard')</h1>
      <div class="admin-user">Signed in as <strong>{{ auth()->user()->name }}</strong></div>
    </header>
    <div class="admin-content">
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
  </main>
</div>
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>