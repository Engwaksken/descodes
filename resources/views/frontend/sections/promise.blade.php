<section class="section dark">
  <div class="container">
    <div class="section-header" style="margin:0 auto 40px;text-align:center;max-width:600px;">
      <h2 class="section-title">{{ $section->title }}</h2>
    </div>
    <div class="promise-grid">
      @foreach($section->activeItems as $item)
        <div class="promise-item">
          <h4>{{ $item->title }}</h4>
          <p>{{ $item->description }}</p>
        </div>
      @endforeach
    </div>
    <p class="promise-lead">{{ $section->content }}</p>
  </div>
</section>
