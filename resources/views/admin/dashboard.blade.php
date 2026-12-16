@extends('layouts.admin')
@section('title', 'Dashboard Admin - Ratu Salon and Beauty')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="mb-1" style="font-family:var(--font-heading);">Dashboard</h4>
    <p class="text-muted small mb-0">Kelola reservasi pelanggan</p>
  </div>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="p-3 rounded-3" style="background:var(--rs-cream);border:1px solid var(--rs-border);">
      <div class="text-muted small mb-1">Reservasi Hari Ini</div>
      <div class="fw-bold" style="font-size:1.5rem;color:var(--rs-primary);">{{ $stats['today'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="p-3 rounded-3" style="background:var(--rs-cream);border:1px solid var(--rs-border);">
      <div class="text-muted small mb-1">Menunggu</div>
      <div class="fw-bold" style="font-size:1.5rem;color:#E6A817;">{{ $stats['pending'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="p-3 rounded-3" style="background:var(--rs-cream);border:1px solid var(--rs-border);">
      <div class="text-muted small mb-1">Dikonfirmasi</div>
      <div class="fw-bold" style="font-size:1.5rem;color:#2E7D32;">{{ $stats['confirmed'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="p-3 rounded-3" style="background:var(--rs-cream);border:1px solid var(--rs-border);">
      <div class="text-muted small mb-1">Selesai</div>
      <div class="fw-bold" style="font-size:1.5rem;color:var(--rs-text-light);">{{ $stats['done'] }}</div>
    </div>
  </div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex gap-2 mb-3 flex-wrap">
  <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
    <option value="all" {{ $filterStatus === 'all' || !$filterStatus ? 'selected' : '' }}>Semua Status</option>
    <option value="pending" {{ $filterStatus === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
    <option value="confirmed" {{ $filterStatus === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
    <option value="done" {{ $filterStatus === 'done' ? 'selected' : '' }}>Selesai</option>
    <option value="cancelled" {{ $filterStatus === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
  </select>
  <input type="date" name="date" value="{{ $filterDate }}" class="form-control form-control-sm" style="width:auto;" onchange="this.form.submit()">
  @if($filterStatus || $filterDate)
  <a href="{{ route('admin.dashboard') }}" class="btn btn-sm rs-btn-outline">Reset</a>
  @endif
</form>

{{-- Desktop Table --}}
<div class="rs-admin-table d-none d-lg-block">
  <h6 class="fw-bold mb-3">Daftar Reservasi</h6>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Tanggal</th>
          <th>Waktu</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($reservations as $r)
        <tr>
          <td class="small">{{ $r->code }}</td>
          <td>{{ $r->user->name }}</td>
          <td>{{ $r->service_name }}</td>
          <td>{{ $r->date->translatedFormat('d M Y') }}</td>
          <td>{{ $r->timeRange() }} <span class="text-muted small">({{ $r->durationLabel() }})</span></td>
          <td><span class="rs-badge {{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span></td>
          <td><a href="{{ route('admin.reservation.detail', $r) }}" class="btn btn-sm rs-btn-outline py-1 px-2">Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Mobile Cards --}}
<div class="d-lg-none">
  <h6 class="fw-bold mb-3">Daftar Reservasi</h6>
  @forelse($reservations as $r)
  <div class="rs-admin-mobile-card">
    <div class="d-flex justify-content-between align-items-start mb-2">
      <div>
        <div class="fw-bold">{{ $r->user->name }}</div>
        <div class="text-muted small">{{ $r->code }}</div>
      </div>
      <span class="rs-badge {{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span>
    </div>
    <div class="text-muted small mb-2">{{ $r->service_name }} &middot; {{ $r->date->translatedFormat('d M Y') }} &middot; {{ $r->timeRange() }} ({{ $r->durationLabel() }})</div>
    <a href="{{ route('admin.reservation.detail', $r) }}" class="small" style="color:var(--rs-primary);font-weight:600;">Lihat detail <i class="bi bi-arrow-right"></i></a>
  </div>
  @empty
  <div class="text-center text-muted py-4">Belum ada reservasi.</div>
  @endforelse
</div>

@endsection
