<section class="hero">
  <div class="container hero-inner">
    <span class="hero-eyebrow">{{ $section->subtitle }}</span>
    <h1>{{ $section->title }}</h1>
    <p class="lead">{{ $siteName }} is a collaborative co-working and innovation ecosystem where bold ideas meet disciplined execution.</p>
    <div class="hero-meta">
      @foreach(explode('—', $section->content ?? '') as $chunk)
        <span>{{ trim($chunk) }}</span>
      @endforeach
    </div>
    <div class="hero-actions">
      <a href="{{ route('page.show', 'about') }}" class="btn">Discover Our Story</a>
      <a href="{{ route('page.show', 'contact') }}" class="btn btn-outline">Partner With Us</a>
    </div>
  </div>
</section>
