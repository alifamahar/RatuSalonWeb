@extends('layouts.user')
@section('title', 'Reservasi Saya - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Reservasi Saya',
  'subtitle' => 'Kelola jadwal reservasi Anda',
  'icon' => 'bi-calendar-heart',
  'anim' => 'flip',
  'floats' => ['bi-clock', 'bi-stars', 'bi-heart', 'bi-scissors'],
])

<div class="rs-tabs">
  <button class="rs-tab active" onclick="switchTab('activeTab')">Aktif</button>
  <button class="rs-tab" onclick="switchTab('historyTab')">Riwayat</button>
</div>

<section class="rs-section" style="padding-top:24px;">
  <div class="container">

    <div id="activeTab">
      <div class="row">
        <div class="col-lg-8">
          <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('reservation.create') }}" class="btn rs-btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Buat Reservasi Baru</a>
          </div>
          @forelse($active as $r)
          <div class="rs-reservation-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="mb-0" style="font-size:1.05rem;">{{ $r->service_name }}</h5>
              <span class="rs-badge {{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span>
            </div>
            <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> {{ $r->date->translatedFormat('l, d F Y') }} &middot; {{ $r->timeRange() }}</div>
            <div class="text-muted small mb-2"><i class="bi bi-clock me-1"></i> Durasi: {{ $r->durationLabel() }}</div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="text-muted small">{{ $r->code }}</span>
              <a href="{{ route('reservation.detail', $r) }}" style="color:var(--rs-primary);font-weight:600;font-size:0.85rem;">Lihat detail <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
          @empty
          <div class="rs-reservation-card text-center text-muted py-5">
            <i class="bi bi-calendar-x" style="font-size:2rem;"></i>
            <p class="mb-2 mt-2">Belum ada reservasi aktif.</p>
            <a href="{{ route('reservation.create') }}" class="btn rs-btn-primary btn-sm">Buat Reservasi</a>
          </div>
          @endforelse
        </div>
      </div>
    </div>

    <div id="historyTab" style="display:none;">
      <div class="row">
        <div class="col-lg-8">
          @forelse($history as $r)
          <div class="rs-reservation-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="mb-0" style="font-size:1.05rem;">{{ $r->service_name }}</h5>
              <span class="rs-badge {{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span>
            </div>
            <div class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> {{ $r->date->translatedFormat('l, d F Y') }} &middot; {{ $r->timeRange() }}</div>
            <div class="text-muted small mb-2"><i class="bi bi-clock me-1"></i> Durasi: {{ $r->durationLabel() }}</div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="text-muted small">{{ $r->code }}</span>
              <a href="{{ route('reservation.detail', $r) }}" style="color:var(--rs-primary);font-weight:600;font-size:0.85rem;">Lihat detail <i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
          @empty
          <div class="rs-reservation-card text-center text-muted py-5">
            <i class="bi bi-clock-history" style="font-size:2rem;"></i>
            <p class="mb-0 mt-2">Belum ada riwayat reservasi.</p>
          </div>
          @endforelse
        </div>
      </div>
    </div>

  </div>
</section>

@endsection
