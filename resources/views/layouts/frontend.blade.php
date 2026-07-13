<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@hasSection('title'){{ trim($__env->yieldContent('title')) }} | @endif{{ $siteName }}</title>
<meta name="description" content="{{ $page->meta_description ?? $tagline }}">
@if(!empty($settings['favicon_path'] ?? null))
<link rel="icon" href="{{ asset($settings['favicon_path']) }}">
@endif
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a href="{{ route('home') }}" class="brand">
      @if(!empty($settings['logo_path'] ?? null))
        @php
          
          $logoRelative = ltrim(str_replace('storage/', '', $settings['logo_path']), '/');
          $logoUrl = asset('storage/'.$logoRelative);
        @endphp
        <span class="brand-logo-wrap">
          <img
            src="{{ $logoUrl }}"
            alt="{{ $siteName }}"
            class="brand-logo"
            onerror="this.closest('.brand-logo-wrap').classList.add('brand-logo-broken'); this.remove();"
          >
         
        </span>
     
      @endif
      
    </a>

    <nav class="main-nav" id="mainNav">
      <ul>
        @foreach($menuPages as $mp)
          <li>
            <a href="{{ $mp->slug === 'home' ? route('home') : route('page.show', $mp->slug) }}"
               class="{{ (isset($page) && $page->slug === $mp->slug) ? 'active' : '' }}">
              {{ $mp->title }}
            </a>
          </li>
        @endforeach
      
        <li><a href="{{ route('portal.register.choose') }}">Sign Up</a></li>
        <li><a href="{{ route('portal.login') }}">Partner Login</a></li>
      </ul>
    </nav>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

@yield('content')

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col footer-brand">
      <span class="brand-name light">{{ $siteName }}</span>
      <p class="footer-tagline">{{ $tagline }}</p>
      @php $socials = array_filter([
          'facebook' => $settings['facebook_url'] ?? '', 'twitter' => $settings['twitter_url'] ?? '',
          'linkedin' => $settings['linkedin_url'] ?? '', 'instagram' => $settings['instagram_url'] ?? '',
      ]); @endphp
      @if($socials)
      <div class="social-links">
        @foreach($socials as $key => $url)
          <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $key }}">{{ strtoupper($key[0]) }}</a>
        @endforeach
      </div>
      @endif
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        @foreach($menuPages as $mp)
          <li><a href="{{ $mp->slug === 'home' ? route('home') : route('page.show', $mp->slug) }}">{{ $mp->title }}</a></li>
        @endforeach
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact</h4>
      <ul class="contact-list">
        @if($settings['address'] ?? false)<li>{!! \App\Support\IconLibrary::svg('pin', 16) !!} {{ $settings['address'] }}</li>@endif
        @if($settings['email'] ?? false)<li>{!! \App\Support\IconLibrary::svg('mail', 16) !!} <a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></li>@endif
        @if($settings['phone'] ?? false)<li>{!! \App\Support\IconLibrary::svg('phone', 16) !!} {{ $settings['phone'] }}</li>@endif
        @if($settings['website'] ?? false)<li>{!! \App\Support\IconLibrary::svg('globe', 16) !!} {{ $settings['website'] }}</li>@endif
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container">
      <p>{{ $settings['footer_text'] ?? ('© '.date('Y').' '.$siteName.'. All rights reserved.') }}</p>
    </div>
  </div>
</footer>

<script src="{{ asset('js/site.js') }}"></script>
</body>
</html>