<section class="section alt" id="about">
  <div class="container">
    <div class="section-header">
      <span class="section-label">{{ $section->subtitle }}</span>
      <h2 class="section-title">{{ $section->title }}</h2>
    </div>
    <div class="about-grid">
      <div class="about-text">
        <p>{!! nl2br(e($section->content)) !!}</p>
      </div>
      <div class="stat-cards">
        @foreach($section->activeItems as $item)
          <div class="stat-card">
            <span class="stat-number">{{ $item->title }}</span>
            <div>
              <h4>{{ $item->subtitle }}</h4>
              <p>{{ $item->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
