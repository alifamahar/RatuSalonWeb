@extends('layouts.user')
@section('title', 'Ubah Jadwal - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Ubah Jadwal',
  'subtitle' => $reservation->code . ' · ' . $reservation->service_name,
  'icon' => 'bi-calendar2-event',
  'anim' => 'flip',
  'static' => true,
])

<section class="rs-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">

        @if($errors->any())
        <div class="alert alert-danger small py-2">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
        @endif

        <div class="rs-info-note mb-4">
          <i class="bi bi-info-circle me-2"></i>
          <span>Jadwal baru akan menunggu konfirmasi ulang dari salon.</span>
        </div>

        <div class="rs-detail-box mb-4">
          <h6 class="fw-bold mb-3">Jadwal Saat Ini</h6>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Tanggal</span>
            <span class="rs-detail-value">{{ $reservation->date->translatedFormat('l, d F Y') }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Waktu</span>
            <span class="rs-detail-value">{{ $reservation->time }}</span>
          </div>
        </div>

        <form method="POST" action="{{ route('reservation.reschedule.update', $reservation) }}">
          @csrf
          @method('PUT')
          <h6 class="fw-bold mb-3">Jadwal Baru</h6>

          <div class="mb-3">
            <label class="form-label">Tanggal *</label>
            <input type="date" name="date" id="dateInput" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('date', $reservation->date->format('Y-m-d')) }}" required>
          </div>

          <div class="mb-4">
            <label class="form-label">Slot waktu tersedia *</label>
            <input type="hidden" name="time" id="timeInput" value="{{ old('time', $reservation->time) }}" required>
            <div class="rs-slot-grid">
              @foreach($slots as $slot)
              <button type="button" class="rs-slot-btn" data-time="{{ $slot }}" onclick="selectSlot(this)">{{ $slot }}</button>
              @endforeach
            </div>
            <div class="rs-slot-legend">
              <span><span class="rs-dot rs-dot-available"></span> Tersedia</span>
              <span><span class="rs-dot rs-dot-selected"></span> Dipilih</span>
              <span><span class="rs-dot rs-dot-full"></span> Penuh</span>
            </div>
          </div>

          <div class="d-flex gap-2">
            <a href="{{ route('reservation.detail', $reservation) }}" class="btn rs-btn-outline flex-fill">Batal</a>
            <button type="submit" class="btn rs-btn-primary flex-fill">Simpan Jadwal Baru</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
var RS_SLOTS_URL = "{{ route('reservation.slots') }}";
var RS_EXCEPT = {{ $reservation->id }};
var RS_DURASI = {{ $durasi }};
document.addEventListener('DOMContentLoaded', function() {
  window.rsUpdateSlotSpan = function () { rsHighlightSpan(RS_DURASI); };

  var preset = document.getElementById('timeInput').value;
  if (preset) {
    var b = document.querySelector('.rs-slot-btn[data-time="' + preset + '"]');
    if (b) b.classList.add('selected');
  }
  var dateInput = document.getElementById('dateInput');
  dateInput.addEventListener('change', function() {
    loadAvailability(RS_SLOTS_URL, this.value, RS_DURASI, RS_EXCEPT);
  });
  if (dateInput.value) loadAvailability(RS_SLOTS_URL, dateInput.value, RS_DURASI, RS_EXCEPT);
});
</script>
@endpush
