@extends('layouts.app')
@section('title', 'Detail Layanan - Ratu Salon and Beauty')

@section('content')

<div class="rs-page-header">
  <h1>Potong Rambut</h1>
  <p>Detail layanan</p>
</div>

<section class="rs-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <div class="rs-detail-box mb-4">
          <div class="rs-detail-row">
            <span class="rs-detail-label">Durasi</span>
            <span class="rs-detail-value">30 menit</span>
          </div>
          <div class="rs-detail-row">
            <span class="rs-detail-label">Harga</span>
            <span class="rs-detail-value" style="color:var(--rs-primary);">Rp 50.000</span>
          </div>
        </div>

        <h5 class="fw-bold mb-3">Deskripsi</h5>
        <p class="text-muted">Layanan potong rambut profesional oleh stylist berpengalaman. Dapatkan model rambut terkini sesuai bentuk wajah dan gaya Anda. Termasuk konsultasi gratis sebelum pemotongan.</p>

        <div class="d-flex gap-2 mt-4">
          <a href="{{ route('login') }}" class="btn rs-btn-primary flex-fill">
            <i class="bi bi-calendar-plus me-1"></i> Buat Reservasi
          </a>
          <a href="{{ route('services') }}" class="btn rs-btn-outline">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
