<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
@include('pdf._styles')
</head>
<body>
  <div class="cover">
    <span class="eyebrow">Tech Incubation &amp; Acceleration Hub</span>
    <h1>Descodes Uganda Holdings</h1>
    <p class="sub">Decoding Ideas. Empowering Growth.<br>Company Profile &middot; Kampala, Uganda &middot; East Africa</p>
  </div>
  <p style="page-break-after: always;"></p>

  @foreach($pages as $page)
    <h1 class="page-title">{{ $page->title }}</h1>
    @foreach($page->activeSections as $section)
      @include('pdf._section', ['section' => $section])
    @endforeach
    @if(!$loop->last)<p style="page-break-after: always;"></p>@endif
  @endforeach

  <p class="footer-note">Descodes Uganda Holdings &middot; Kampala, Uganda &middot; www.descodesuganda.org &middot; info@descodesuganda.org &middot; Generated {{ now()->format('F j, Y') }}</p>
</body>
</html>
