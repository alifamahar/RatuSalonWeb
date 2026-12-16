@extends('layouts.app')
@section('title', 'Hasil Virtual Try-On - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Hasil Virtual Try-On',
  'subtitle' => $model?->nama_model ?? 'Model Rambut',
  'icon' => 'bi-scissors',
  'anim' => 'flip',
  'static' => true,
])

<section class="rs-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-xl-8 mx-auto">

        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="mb-0">{{ $model?->nama_model ?? 'Virtual Try-On' }}</h4>
          @if($bukanWajah)
          <span class="rs-badge rs-badge-warning">Wajah Tidak Terdeteksi</span>
          @else
          <span class="rs-badge rs-badge-success">Berhasil</span>
          @endif
        </div>

        @if($bukanWajah)
        <div class="alert alert-warning d-flex align-items-start gap-2 mb-4">
          <i class="bi bi-exclamation-triangle-fill mt-1"></i>
          <div>
            <strong>Foto tidak dikenali sebagai wajah manusia.</strong>
            Model rambut tidak diterapkan, jadi foto ditampilkan apa adanya. Silakan unggah foto wajah Anda untuk mencoba model rambut.
          </div>
        </div>
        @endif

        <div class="rs-detail-box mb-4">
          <div class="rs-detail-row">
            <span class="rs-detail-label">Model Rambut</span>
            <span class="rs-detail-value">{{ $model?->nama_model ?? '-' }}</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Waktu Proses</span>
            <span class="rs-detail-value">{{ number_format($durasi / 1000, 1) }} detik</span>
          </div>
        </div>

        <div class="row g-4 mb-4">
          <div class="col-md-6">
            <div class="rs-compare-card">
              <span class="rs-compare-label">Sebelum</span>
              <img src="{{ route('tryon.gambar', [$token, 'asli']) }}" alt="Foto asli">
            </div>
          </div>
          <div class="col-md-6">
            <div class="rs-compare-card">
              <span class="rs-compare-label rs-compare-label-after">{{ $bukanWajah ? 'Foto asli (tanpa model)' : 'Sesudah · ' . $model?->nama_model }}</span>
              <img src="{{ route('tryon.gambar', [$token, 'hasil']) }}" alt="Hasil virtual try-on">
            </div>
          </div>
        </div>

        <div class="rs-info-note mb-4">
          <i class="bi bi-info-circle me-2"></i>
          <span>Hasil ini adalah <strong>simulasi awal</strong> oleh AI dan <strong>bukan jaminan hasil akhir</strong> di salon.</span>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-3">
          <a href="{{ route('reservation.create', ['hairstyle_id' => $model?->id, 'sub' => 'Hair Cut', 'tryon' => $token]) }}" class="btn rs-btn-primary flex-fill">
            <i class="bi bi-calendar-plus me-2"></i> Reservasi dengan model ini
          </a>
          <a href="{{ route('tryon.unduh', $token) }}" class="btn rs-btn-outline flex-fill">
            <i class="bi bi-download me-2"></i> Unduh
          </a>
          <a href="{{ route('virtual-tryon') }}" class="btn rs-btn-outline flex-fill">
            <i class="bi bi-arrow-repeat me-2"></i> Coba lagi
          </a>
        </div>

        <a href="{{ route('virtual-tryon') }}" class="btn btn-link mt-3 p-0" style="color:var(--rs-text-light);">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Virtual Try-On
        </a>

      </div>
    </div>
  </div>
</section>

@endsection
