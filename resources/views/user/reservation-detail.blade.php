@extends('layouts.user')
@section('title', 'Detail Reservasi - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Detail Reservasi',
  'subtitle' => $reservation->code,
  'icon' => 'bi-receipt',
  'anim' => 'flip',
  'static' => true,
])

<section class="rs-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-10 col-xl-8 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="mb-0">{{ $reservation->service_name }}</h4>
          <span class="rs-badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
        </div>

        <div class="rs-detail-box mb-4">
          <div class="rs-detail-row">
            <span class="rs-detail-label">Kode Reservasi</span>
            <span class="rs-detail-value">{{ $reservation->code }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Layanan</span>
            <span class="rs-detail-value">{{ $reservation->service_name }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Tanggal</span>
            <span class="rs-detail-value">{{ $reservation->date->translatedFormat('l, d F Y') }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Waktu</span>
            <span class="rs-detail-value">{{ $reservation->timeRange() }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Durasi</span>
            <span class="rs-detail-value">{{ $reservation->durationLabel() }}</span>
          </div>
          @if($reservation->hairstyle)
          <div class="rs-detail-row">
            <span class="rs-detail-label">Model Rambut</span>
            <span class="rs-detail-value">{{ $reservation->hairstyle }}</span>
          </div>
          @endif
          @if($reservation->tryonImagePath())
          <div class="py-3">
            <div class="fw-semibold small mb-2"><i class="bi bi-scissors me-1"></i>Gambaran hasil haircut untuk stylist</div>
            <img src="{{ route('reservation.tryon-image', $reservation) }}" alt="Gambaran hasil haircut {{ $reservation->hairstyle }}"
                 class="rounded-3 border" style="max-width:280px;width:100%;">
          </div>
          @endif
          <div class="rs-detail-row">
            <span class="rs-detail-label">Harga</span>
            <span class="rs-detail-value" style="color:var(--rs-primary);">{{ $reservation->price ?? '-' }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Catatan</span>
            <span class="rs-detail-value">{{ $reservation->notes ?? '-' }}</span>
          </div>
          @if($reservation->status === 'cancelled' && $reservation->cancel_reason)
          <div class="rs-detail-row">
            <span class="rs-detail-label">Alasan Batal</span>
            <span class="rs-detail-value">{{ $reservation->cancel_reason }}</span>
          </div>
          @endif
        </div>

        @if($reservation->isActive())
        <div class="d-flex gap-2">
          <a href="{{ route('reservation.reschedule', $reservation) }}" class="btn rs-btn-outline flex-fill">
            <i class="bi bi-calendar2-event me-1"></i> Ubah Jadwal
          </a>
          <button class="btn flex-fill" style="border:1.5px solid var(--rs-danger);color:var(--rs-danger);border-radius:8px;" onclick="confirmCancel()">
            <i class="bi bi-x-circle me-1"></i> Batalkan
          </button>
        </div>
        @endif

        <a href="{{ route('reservations') }}" class="btn btn-link mt-3 p-0" style="color:var(--rs-text-light);">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar reservasi
        </a>
      </div>
    </div>
  </div>
</section>

{{-- Cancel Modal --}}
<div class="rs-modal" id="cancelModal">
  <div class="rs-modal-content">
    <div class="text-center mb-3">
      <i class="bi bi-x-circle" style="font-size:2.5rem;color:var(--rs-danger);"></i>
    </div>
    <h5 class="text-center fw-bold">Batalkan Reservasi?</h5>
    <form method="POST" action="{{ route('reservation.cancel', $reservation) }}">
      @csrf
      @method('DELETE')
      <div class="mb-3">
        <label class="form-label small fw-bold">Alasan pembatalan (opsional)</label>
        <textarea name="cancel_reason" class="form-control" rows="3" placeholder="Tuliskan alasan pembatalan..."></textarea>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn rs-btn-outline flex-fill" onclick="hideModal('cancelModal')">Kembali</button>
        <button type="submit" class="btn flex-fill" style="background:var(--rs-danger);color:white;border-radius:8px;">Ya, Batalkan</button>
      </div>
    </form>
  </div>
</div>

@endsection
