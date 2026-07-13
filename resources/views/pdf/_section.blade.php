@php
  /** @var \App\Models\Section $section */
@endphp
<div class="section-block">
  @if($section->subtitle && $section->section_type !== 'hero')<div class="section-label">{{ $section->subtitle }}</div>@endif
  @if($section->title)<div class="section-title">{{ $section->title }}</div>@endif
  @if($section->content)<p>{!! nl2br(e(strip_tags($section->content, '<br><b><strong><i><em>'))) !!}</p>@endif

  @if($section->activeItems->count())
    <table class="plain">
      @foreach($section->activeItems->chunk(2) as $row)
        <tr>
          @foreach($row as $item)
            <td style="width:50%;">
              <div class="item-box">
                @if($item->subtitle)<span class="badge">{{ $item->subtitle }}</span><br>@endif
                <h4>{{ $item->title }}</h4>
                <p>{{ $item->description }}</p>
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach
    </table>
  @endif
</div>
