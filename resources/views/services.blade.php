@extends('layouts.app')
@section('title', 'Layanan - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Layanan Kami',
  'subtitle' => 'Pilih layanan perawatan yang sesuai dengan kebutuhan Anda',
  'icon' => 'bi-scissors',
  'anim' => 'snip',
  'floats' => ['bi-brush', 'bi-stars', 'bi-heart', 'bi-droplet'],
])

<section class="rs-section">
  <div class="container">

    {{-- Category Tabs --}}
    <div class="rs-category-tabs mb-4">
      <button class="rs-category-tab active" onclick="showCategory('all', this)">Semua</button>
      <button class="rs-category-tab" onclick="showCategory('hair', this)">Hair</button>
      <button class="rs-category-tab" onclick="showCategory('nail', this)">Nail</button>
      <button class="rs-category-tab" onclick="showCategory('eyelash', this)">Eyelash</button>
      <button class="rs-category-tab" onclick="showCategory('eyebrow', this)">Eyebrow</button>
      <button class="rs-category-tab" onclick="showCategory('spa', this)">Spa & Massage</button>
      <button class="rs-category-tab" onclick="showCategory('facial', this)">Facial</button>
    </div>

    @php
      // Peta subkategori -> gambar & tagline
      $meta = [
        'Hair Cut'          => ['img' => 'hair-cut.jpg',      'tagline' => 'Potong rambut profesional untuk semua gaya'],
        'Hair Coloring'     => ['img' => 'hair-coloring.jpg', 'tagline' => 'Pewarnaan rambut dengan berbagai teknik'],
        'Hair Treatment'    => ['img' => 'keratin.jpg',       'tagline' => 'Keratin, Smoothing, Creambath & Hair Mask'],
        'Hair Extension'    => ['img' => 'extension.jpg',     'tagline' => 'Rambut extension, ring & kepang'],
        'Nail Art'          => ['img' => 'nail-art.jpg',      'tagline' => 'Nail art dan kuku tambahan'],
        'Nail Care'         => ['img' => 'nail-care.jpg',     'tagline' => 'Manicure & Pedicure profesional'],
        'Eyelash'           => ['img' => 'eyelash.jpg',       'tagline' => 'Extension bulu mata profesional'],
        'Eyebrow'           => ['img' => 'eyebrow.jpg',       'tagline' => 'Perawatan dan penataan alis'],
        'Spa & Massage'     => ['img' => 'spa.jpg',           'tagline' => 'Lulur, massage, dan waxing'],
        'Facial Treatment'  => ['img' => 'facial.jpg',        'tagline' => 'Perawatan wajah profesional'],
      ];
    @endphp

    @foreach($grouped as $subcategory => $items)
      @php $cat = $items->first()->category; @endphp
      <div class="rs-service-category rs-animate" data-category="{{ $cat }}">
        <div class="rs-category-card">
          <div class="rs-category-card-img">
            <img src="{{ asset('images/' . ($meta[$subcategory]['img'] ?? 'hair-cut.jpg')) }}" alt="{{ $subcategory }}">
          </div>
          <div class="rs-category-card-body">
            <h4>{{ $subcategory }}</h4>
            <p class="text-muted small mb-3">{{ $meta[$subcategory]['tagline'] ?? '' }}</p>
            <div class="rs-price-list">
              @foreach($items as $svc)
              <div class="rs-price-item">
                <div>
                  <span class="fw-bold">{{ $svc->name }}</span>
                  @if($svc->description)<br><small class="text-muted">{{ $svc->description }}</small>@endif
                  <br><small class="text-muted"><i class="bi bi-clock me-1"></i>{{ \App\Services\SlotPlanner::durationLabel($svc->duration_minutes ?? 30) }}</small>
                </div>
                <span class="rs-price">{{ $svc->price }}</span>
              </div>
              @endforeach
            </div>
            <a href="{{ route('reservation.create', ['sub' => $subcategory]) }}" class="btn rs-btn-primary rs-reserve-btn mt-3">
              <i class="bi bi-calendar-plus me-1"></i> Reservasi Sekarang
            </a>
          </div>
        </div>
      </div>
    @endforeach

  </div>
</section>

@endsection

@push('scripts')
<script>
function showCategory(cat, btn) {
  document.querySelectorAll('.rs-category-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.rs-service-category').forEach(el => {
    if (cat === 'all') {
      el.style.display = '';
      el.classList.remove('rs-visible');
      void el.offsetWidth;
      el.classList.add('rs-visible');
    } else {
      el.style.display = el.dataset.category === cat ? '' : 'none';
      if (el.dataset.category === cat) {
        el.classList.remove('rs-visible');
        void el.offsetWidth;
        el.classList.add('rs-visible');
      }
    }
  });
  window.scrollTo({ top: document.querySelector('.rs-category-tabs').offsetTop - 80, behavior: 'smooth' });
}

document.addEventListener('DOMContentLoaded', function() {
  var hash = window.location.hash.replace('#', '');
  if (hash) {
    var tab = document.querySelector('.rs-category-tab[onclick*="' + hash + '"]');
    if (tab) {
      showCategory(hash, tab);
    }
  }
});
</script>
@endpush
