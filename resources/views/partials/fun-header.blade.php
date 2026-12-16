{{--
  Header halaman bergaya "papan gantung" (senada dengan bagian Jam Operasional di beranda).
  Parameter: $title, $subtitle (opsional), $icon (Bootstrap Icon), $anim (snip | magic | flip), $floats (array ikon dekorasi), $static (bool)
--}}
@php
  $static = $static ?? false;
  $floats = $floats ?? ['bi-scissors', 'bi-stars', 'bi-heart', 'bi-brush'];
@endphp
<div class="rs-fun-header {{ $static ? 'rs-fun-static' : 'rs-fun-' . $anim }}">
  <span class="rs-open-blob rs-open-blob-1" aria-hidden="true"></span>
  <span class="rs-open-blob rs-open-blob-2" aria-hidden="true"></span>
  @unless($static)
    @foreach($floats as $i => $f)
      <i class="bi {{ $f }} rs-open-float rs-open-float-{{ $i + 1 }}" aria-hidden="true"></i>
    @endforeach
  @endunless

  <div class="rs-fun-inner">
    @if($static)
      <h1 class="rs-fun-title-static">{{ $title }}</h1>
    @else
      <div class="rs-open-sign-wrap">
        <span class="rs-open-hook" aria-hidden="true"></span>
        <h1 class="rs-fun-title rs-open-anim" tabindex="0">
          <i class="bi {{ $icon }} rs-fun-icon" aria-hidden="true"></i>
          <span>{{ $title }}</span>
        </h1>
      </div>
    @endif
    @if(!empty($subtitle))
      <p class="rs-fun-subtitle">{{ $subtitle }}</p>
    @endif
  </div>
</div>
