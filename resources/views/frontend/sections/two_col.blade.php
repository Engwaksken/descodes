<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">{{ $section->title }}</h2>
    </div>
    <div class="two-col-grid">
      @foreach($section->activeItems as $item)
        <div class="two-col-card">
          <div class="card-icon">{!! \App\Support\IconLibrary::svg($item->icon ?: 'check', 26) !!}</div>
          <h3>{{ $item->title }}</h3>
          <p>{{ $item->description }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
