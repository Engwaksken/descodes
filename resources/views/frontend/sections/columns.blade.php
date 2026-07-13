<section class="section dark">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">{{ $section->title }}</h2>
      @if($section->subtitle)<p class="section-sub">{{ $section->subtitle }}</p>@endif
    </div>
    <div class="columns-grid">
      @foreach($section->activeItems as $item)
        <div class="pillar">
          <div class="card-icon">{!! \App\Support\IconLibrary::svg($item->icon ?: 'check', 22) !!}</div>
          <h4>{{ $item->title }}</h4>
          <p>{{ $item->description }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
