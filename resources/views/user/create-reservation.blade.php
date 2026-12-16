@extends('layouts.user')
@section('title', 'Buat Reservasi - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Buat Reservasi',
  'subtitle' => 'Pilih layanan, tanggal, dan waktu',
  'icon' => 'bi-calendar-heart',
  'anim' => 'flip',
  'floats' => ['bi-clock', 'bi-stars', 'bi-heart', 'bi-scissors'],
])

<section class="rs-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">

        @if($errors->any())
        <div class="alert alert-danger small py-2">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
        @endif

        <form action="{{ route('reservation.store') }}" method="POST">
          @csrf

          @php
            // Jika datang dari kategori tertentu (mis. "Hair Cut"), tampilkan hanya layanan kategori itu
            $filterSub = ($selectedSub && $grouped->has($selectedSub)) ? $selectedSub : null;
            $shownGroups = $filterSub ? $grouped->filter(fn ($items, $sub) => $sub === $filterSub) : $grouped;
            $chosen = old('service_name', $selectedName);
          @endphp
          <div class="mb-3">
            <label class="form-label">Layanan{{ $filterSub ? ' ' . $filterSub : '' }} *</label>
            <select name="service_name" id="serviceSelect" class="form-select {{ $chosen ? '' : 'is-invalid' }}" required>
              <option value="" disabled {{ !$chosen ? 'selected' : '' }}>-- Pilih layanan{{ $filterSub ? ' ' . $filterSub : '' }} --</option>
              @foreach($shownGroups as $subcategory => $items)
              <optgroup label="{{ $subcategory }}">
                @foreach($items as $svc)
                  <option value="{{ $svc->name }}" {{ $chosen === $svc->name ? 'selected' : '' }}>
                    {{ $svc->name }} &middot; {{ $svc->price }} &middot; {{ \App\Services\SlotPlanner::durationLabel($svc->duration_minutes ?? 30) }}
                  </option>
                @endforeach
              </optgroup>
              @endforeach
            </select>
            <div class="invalid-feedback">
              <i class="bi bi-exclamation-circle me-1"></i>Layanan{{ $filterSub ? ' ' . $filterSub : '' }} harus dipilih.
            </div>
            @if($filterSub)
            <div class="form-text small">
              Menampilkan layanan kategori <strong>{{ $filterSub }}</strong>.
              <a href="{{ route('reservation.create', request()->except('sub')) }}">Lihat semua layanan</a>
            </div>
            @endif
          </div>

          @if($modelRambut)
          <div class="mb-3" id="hairstyleBox">
            <label class="form-label">Model rambut (dari Virtual Try-On)</label>
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:var(--rs-cream);border:1px solid var(--rs-border);">
              <img src="{{ asset($modelRambut->thumbnail) }}" alt="{{ $modelRambut->nama_model }}" class="rounded" style="width:48px;height:48px;object-fit:cover;">
              <div class="flex-fill"><strong class="small">{{ $modelRambut->nama_model }}</strong></div>
              <button type="button" class="btn btn-link btn-sm text-muted p-0" onclick="document.getElementById('hairstyleBox').remove()">Hapus</button>
            </div>
            <input type="hidden" name="hairstyle_id" value="{{ $modelRambut->id }}">

            @if($tryonToken)
            <input type="hidden" name="tryon_token" value="{{ $tryonToken }}">
            <div class="mt-3" style="max-width:320px;">
              <div class="fw-semibold small mb-2"><i class="bi bi-scissors me-1"></i>Gambaran hasil haircut untuk stylist</div>
              <div class="rs-compare-card">
                <img src="{{ route('tryon.gambar', [$tryonToken, 'hasil']) }}" alt="Gambaran hasil haircut {{ $modelRambut->nama_model }}">
              </div>
            </div>
            @endif
          </div>
          @endif

          <div class="mb-3">
            <label class="form-label">Tanggal *</label>
            <input type="date" name="date" id="dateInput" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('date') }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Slot waktu tersedia *</label>
            <div id="durasiInfo" class="form-text small mb-2" style="display:none;">
              <i class="bi bi-hourglass-split me-1"></i>Estimasi durasi layanan: <strong><span id="durasiText"></span></strong>.
              Jam setelah jam mulai akan otomatis dipakai layanan ini.
            </div>
            <input type="hidden" name="time" id="timeInput" value="{{ old('time') }}" required>
            <div class="rs-slot-grid">
              @foreach($slots as $slot)
              <button type="button" class="rs-slot-btn" data-time="{{ $slot }}" onclick="selectSlot(this)">{{ $slot }}</button>
              @endforeach
            </div>
            <div class="rs-slot-legend">
              <span><span class="rs-dot rs-dot-available"></span> Tersedia</span>
              <span><span class="rs-dot rs-dot-selected"></span> Mulai</span>
              <span><span class="rs-dot rs-dot-span"></span> Dipakai layanan</span>
              <span><span class="rs-dot rs-dot-full"></span> Penuh</span>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label">Catatan (opsional)</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Tulis catatan untuk salon (opsional)">{{ old('notes') }}</textarea>
          </div>

          <button type="submit" class="btn rs-btn-primary w-100">Buat Reservasi</button>
        </form>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
var RS_SLOTS_URL = "{{ route('reservation.slots') }}";
var RS_DUR = @json($durasiMap);            // nama layanan => durasi (menit)

function rsDurasiLabel(m) {
  m = Math.max(30, m || 30);
  var h = Math.floor(m / 60), mn = m % 60, out = [];
  if (h) out.push(h + ' jam');
  if (mn) out.push(mn + ' menit');
  return out.join(' ');
}

document.addEventListener('DOMContentLoaded', function() {
  var dateInput    = document.getElementById('dateInput');
  var serviceSelect = document.getElementById('serviceSelect');
  var durasiInfo   = document.getElementById('durasiInfo');
  var durasiText   = document.getElementById('durasiText');

  function currentDuration() {
    return (serviceSelect && RS_DUR[serviceSelect.value]) ? RS_DUR[serviceSelect.value] : 30;
  }

  // Sorot slot yang akan dipakai layanan sesuai durasi
  window.rsUpdateSlotSpan = function () { rsHighlightSpan(currentDuration()); };

  function refresh() {
    var d = currentDuration();
    if (durasiInfo) {
      if (serviceSelect && serviceSelect.value) {
        durasiText.textContent = rsDurasiLabel(d);
        durasiInfo.style.display = '';
      } else {
        durasiInfo.style.display = 'none';
      }
    }
    if (dateInput.value) loadAvailability(RS_SLOTS_URL, dateInput.value, d);
  }

  var preset = document.getElementById('timeInput').value;
  if (preset) {
    var b = document.querySelector('.rs-slot-btn[data-time="' + preset + '"]');
    if (b) b.classList.add('selected');
  }

  dateInput.addEventListener('change', refresh);
  serviceSelect.addEventListener('change', function() {
    serviceSelect.classList.toggle('is-invalid', !serviceSelect.value);
    refresh();
  });

  refresh();
});
</script>
@endpush
