<section class="section alt">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">{{ $section->title }}</h2>
      @if($section->subtitle)<p class="section-sub">{{ $section->subtitle }}</p>@endif
    </div>
    <div class="card-grid">
      @foreach($section->activeItems as $item)
        <div class="card">
          <div class="card-icon" style="{{ $item->color ? 'background:'.$item->color.';' : '' }}">
            {!! \App\Support\IconLibrary::svg($item->icon ?: 'check', 26) !!}
          </div>
          @if($item->subtitle)<span class="card-badge">VERTICAL {{ $item->subtitle }}</span>@endif
          <h3>{{ $item->title }}</h3>
          <p>{{ $item->description }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
