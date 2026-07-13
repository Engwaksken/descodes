<section class="section alt">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">{{ $section->title }}</h2>
      @if($section->subtitle)<p class="section-sub">{{ $section->subtitle }}</p>@endif
    </div>
    <div class="timeline">
      @foreach($section->activeItems as $item)
        <div class="timeline-step" style="--step-color: {{ $item->color ?: '#E7A93B' }}">
          <div class="timeline-num">{{ $item->title }}</div>
          <h4>{{ $item->subtitle }}</h4>
          <p>{{ $item->description }}</p>
        </div>
      @endforeach
    </div>
    @if($section->content)
      <p class="timeline-note">{{ $section->content }}</p>
    @endif
  </div>
</section>
