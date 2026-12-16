@extends('layouts.admin')
@section('title', 'Detail Reservasi Admin - Ratu Salon and Beauty')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
  <a href="{{ route('admin.dashboard') }}" class="text-muted"><i class="bi bi-arrow-left"></i></a>
  <h4 class="mb-0" style="font-family:var(--font-heading);">Detail Reservasi</h4>
</div>

<div class="row justify-content-center">
  <div class="col-lg-10 col-xl-8">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="mb-0">{{ $reservation->service_name }}</h5>
      <span class="rs-badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
    </div>

    <div class="rs-detail-box mb-4">
      <h6 class="fw-bold mb-3">Informasi Reservasi</h6>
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
        <span class="rs-detail-label">Durasi Layanan</span>
        <span class="rs-detail-value">{{ $reservation->durationLabel() }}</span>
      </div>
      @if($reservation->actual_end_time)
      <div class="rs-detail-row">
        <span class="rs-detail-label">Selesai Lebih Awal</span>
        <span class="rs-detail-value" style="color:var(--rs-gold);">Pukul {{ $reservation->actual_end_time }} (slot sesudahnya dibuka kembali)</span>
      </div>
      @endif
      @if($reservation->hairstyle)
      <div class="rs-detail-row">
        <span class="rs-detail-label">Model Rambut</span>
        <span class="rs-detail-value">{{ $reservation->hairstyle }}</span>
      </div>
      @endif
      @if($reservation->tryonImagePath())
      <div class="py-3">
        <div class="fw-semibold small mb-2"><i class="bi bi-scissors me-1"></i>Gambaran hasil haircut untuk stylist</div>
        <a href="{{ route('reservation.tryon-image', $reservation) }}" target="_blank">
          <img src="{{ route('reservation.tryon-image', $reservation) }}" alt="Gambaran hasil haircut {{ $reservation->hairstyle }}"
               class="rounded-3 border" style="max-width:280px;width:100%;">
        </a>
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

    <div class="rs-detail-box mb-4">
      <h6 class="fw-bold mb-3">Informasi Pelanggan</h6>
      <div class="rs-detail-row">
        <span class="rs-detail-label">Nama</span>
        <span class="rs-detail-value">{{ $reservation->user->name }}</span>
      </div>
      <div class="rs-detail-row">
        <span class="rs-detail-label">Email</span>
        <span class="rs-detail-value">{{ $reservation->user->email }}</span>
      </div>
      <div class="rs-detail-row">
        <span class="rs-detail-label">Telepon</span>
        <span class="rs-detail-value">{{ $reservation->user->phone ?? '-' }}</span>
      </div>
    </div>

    @if($reservation->status === 'pending')
    <div class="d-flex gap-2">
      <form method="POST" action="{{ route('admin.reservation.status', $reservation) }}" class="flex-fill">
        @csrf @method('PUT')
        <input type="hidden" name="status" value="confirmed">
        <button type="submit" class="btn rs-btn-primary w-100">
          <i class="bi bi-check-circle me-1"></i> Konfirmasi
        </button>
      </form>
      <button class="btn flex-fill" style="border:1.5px solid var(--rs-danger);color:var(--rs-danger);border-radius:8px;" onclick="showModal('rejectModal')">
        <i class="bi bi-x-circle me-1"></i> Tolak
      </button>
    </div>
    @endif

    @if($reservation->status === 'confirmed')
    @php $opsiSelesai = array_slice(\App\Services\SlotPlanner::occupiedSlots($reservation->time, (int) $reservation->duration_minutes), 1); @endphp
    <form method="POST" action="{{ route('admin.reservation.status', $reservation) }}">
      @csrf @method('PUT')
      <input type="hidden" name="status" value="done">
      <button type="submit" class="btn w-100" style="background:var(--rs-gold);color:white;border-radius:8px;">
        <i class="bi bi-check2-all me-1"></i> Tandai Selesai (sesuai estimasi)
      </button>
    </form>

    @if(count($opsiSelesai) > 0)
    <div class="rs-detail-box mt-3">
      <h6 class="fw-bold mb-1"><i class="bi bi-clock-history me-1"></i> Selesai lebih awal</h6>
      <p class="small text-muted mb-3">Jika layanan selesai sebelum estimasi ({{ $reservation->estimatedEndTime() }}), pilih jam selesai sebenarnya. Slot mulai jam itu akan dibuka kembali untuk reservasi lain.</p>
      <form method="POST" action="{{ route('admin.reservation.finish-early', $reservation) }}" class="d-flex gap-2 flex-wrap align-items-end">
        @csrf @method('PUT')
        <div class="flex-fill" style="min-width:160px;">
          <label class="form-label small mb-1">Layanan selesai pukul</label>
          <select name="actual_end_time" class="form-select" required>
            @foreach($opsiSelesai as $jam)
            <option value="{{ $jam }}">{{ $jam }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn rs-btn-outline">Selesai &amp; buka slot</button>
      </form>
    </div>
    @endif
    @endif

    @if(in_array($reservation->status, ['done', 'cancelled']))
    <div class="rs-info-note">
      <i class="bi bi-info-circle me-2"></i>
      <span>Reservasi ini sudah {{ strtolower($reservation->statusLabel()) }}. Tidak ada tindakan lanjutan.</span>
    </div>
    @endif
  </div>
</div>

{{-- Reject Modal --}}
<div class="rs-modal" id="rejectModal">
  <div class="rs-modal-content">
    <div class="text-center mb-3">
      <i class="bi bi-x-circle" style="font-size:2.5rem;color:var(--rs-danger);"></i>
    </div>
    <h5 class="text-center fw-bold">Tolak Reservasi?</h5>
    <form method="POST" action="{{ route('admin.reservation.status', $reservation) }}">
      @csrf @method('PUT')
      <input type="hidden" name="status" value="cancelled">
      <div class="mb-3">
        <label class="form-label small fw-bold">Alasan penolakan</label>
        <textarea name="cancel_reason" class="form-control" rows="3" placeholder="Tuliskan alasan penolakan..."></textarea>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn rs-btn-outline flex-fill" onclick="hideModal('rejectModal')">Batal</button>
        <button type="submit" class="btn flex-fill" style="background:var(--rs-danger);color:white;border-radius:8px;">Ya, Tolak</button>
      </div>
    </form>
  </div>
</div>

@endsection
