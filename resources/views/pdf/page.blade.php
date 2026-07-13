<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
@include('pdf._styles')
</head>
<body>
  <h1 class="page-title">{{ $page->title }} — Descodes Uganda Holdings</h1>

  @foreach($sections as $section)
    @include('pdf._section', ['section' => $section])
  @endforeach

  <p class="footer-note">Descodes Uganda Holdings &middot; Kampala, Uganda &middot; www.descodesuganda.org &middot; Generated {{ now()->format('F j, Y') }}</p>
</body>
</html>
