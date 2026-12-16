@extends('layouts.app')
@section('title', 'Ratu Salon and Beauty')

@section('content')

{{-- Hero with Slideshow --}}
<section class="rs-hero">
  <div class="rs-hero-slideshow">
    <div class="rs-hero-slide active" style="background-image:url('{{ asset('images/home1.jpeg') }}')"></div>
    <div class="rs-hero-slide" style="background-image:url('{{ asset('images/home2.jpeg') }}')"></div>
    <div class="rs-hero-slide" style="background-image:url('{{ asset('images/home3.jpeg') }}')"></div>
    <div class="rs-hero-slide" style="background-image:url('{{ asset('images/home4.jpeg') }}')"></div>
    <div class="rs-hero-slide" style="background-image:url('{{ asset('images/home5.jpeg') }}')"></div>
    <div class="rs-hero-slide" style="background-image:url('{{ asset('images/home6.jpeg') }}')"></div>
  </div>
  <div class="rs-hero-overlay"></div>
  <div class="rs-hero-content">
    <h1>Ratu Salon<br>& Beauty</h1>
    <div class="rs-hero-buttons">
      <a href="{{ route('virtual-tryon') }}" class="rs-hero-btn">Virtual Try-On <span class="rs-hero-btn-arrow"><i class="bi bi-arrow-right"></i></span></a>
      <a href="{{ route('reservation.create') }}" class="rs-hero-btn">Reservasi Sekarang <span class="rs-hero-btn-arrow"><i class="bi bi-arrow-right"></i></span></a>
    </div>
    <p class="rs-hero-desc">Nikmati pengalaman salon terbaik di Ratu Salon & Beauty. Coba model rambut secara virtual dengan teknologi AI, lalu reservasi jadwal layanan tanpa perlu chat.</p>
  </div>
</section>

{{-- Layanan --}}
<section class="rs-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="rs-section-title">Layanan Kami</h2>
      <p class="rs-section-subtitle">Nikmati berbagai layanan perawatan rambut, kuku, wajah, dan tubuh</p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4 rs-animate">
        <div class="rs-service-card">
          <div class="rs-service-img"><img src="{{ asset('images/hair.jpg') }}" alt="Hair"></div>
          <h5>Hair</h5>
          <div class="rs-service-meta">Cut, Coloring, Treatment, Extension</div>
          <a href="{{ route('services') }}#hair" class="rs-service-link">Lihat Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 rs-animate">
        <div class="rs-service-card">
          <div class="rs-service-img"><img src="{{ asset('images/nail.jpg') }}" alt="Nail"></div>
          <h5>Nail</h5>
          <div class="rs-service-meta">Nail Art & Nail Care</div>
          <a href="{{ route('services') }}#nail" class="rs-service-link">Lihat Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 rs-animate">
        <div class="rs-service-card">
          <div class="rs-service-img"><img src="{{ asset('images/eyelash.jpg') }}" alt="Eyelash"></div>
          <h5>Eyelash</h5>
          <div class="rs-service-meta">Natural, Classic, 3D, 5D, 7D</div>
          <a href="{{ route('services') }}#eyelash" class="rs-service-link">Lihat Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 rs-animate">
        <div class="rs-service-card">
          <div class="rs-service-img"><img src="{{ asset('images/spa.jpg') }}" alt="Spa"></div>
          <h5>Spa & Massage</h5>
          <div class="rs-service-meta">Lulur, Massage, Waxing</div>
          <a href="{{ route('services') }}#spa" class="rs-service-link">Lihat Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 rs-animate">
        <div class="rs-service-card">
          <div class="rs-service-img"><img src="{{ asset('images/facial.jpg') }}" alt="Facial"></div>
          <h5>Facial</h5>
          <div class="rs-service-meta">Komedo, Whitening, Anti Aging</div>
          <a href="{{ route('services') }}#facial" class="rs-service-link">Lihat Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 rs-animate">
        <div class="rs-service-card">
          <div class="rs-service-img"><img src="{{ asset('images/eyebrow.jpg') }}" alt="Eyebrow"></div>
          <h5>Eyebrow</h5>
          <div class="rs-service-meta">Henna Alis & Sulam Alis</div>
          <a href="{{ route('services') }}#eyebrow" class="rs-service-link">Lihat Selengkapnya <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('services') }}" class="btn rs-btn-outline">Lihat Semua Layanan <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

{{-- Jam Operasional --}}
<section class="rs-open-section">
  {{-- Dekorasi latar --}}
  <span class="rs-open-blob rs-open-blob-1" aria-hidden="true"></span>
  <span class="rs-open-blob rs-open-blob-2" aria-hidden="true"></span>
  <i class="bi bi-scissors rs-open-float rs-open-float-1" aria-hidden="true"></i>
  <i class="bi bi-stars rs-open-float rs-open-float-2" aria-hidden="true"></i>
  <i class="bi bi-heart rs-open-float rs-open-float-3" aria-hidden="true"></i>
  <i class="bi bi-brush rs-open-float rs-open-float-4" aria-hidden="true"></i>

  <div class="container text-center position-relative">
    {{-- Papan "OPEN" gantung: berayun saat hover/klik --}}
    <div class="rs-open-sign-wrap">
      <span class="rs-open-hook" aria-hidden="true"></span>
      <p class="rs-open-label rs-open-anim" tabindex="0">
        <span class="rs-open-dot" aria-hidden="true"></span> We Are Open Everyday
      </p>
    </div>

    {{-- "at": memantul --}}
    <p class="rs-open-at rs-open-anim" tabindex="0">at</p>

    {{-- Jam: ikon jam berputar, angka berdetak --}}
    <h2 class="rs-open-hours rs-open-anim" tabindex="0">
      <i class="bi bi-clock rs-open-clock" aria-hidden="true"></i>
      <span class="rs-open-time">09.00 – 21.00</span> <span class="rs-open-wib">WIB</span>
    </h2>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
      <a href="{{ route('reservation.create') }}" class="rs-open-btn">
        Reservasi Sekarang <span class="rs-open-btn-arrow"><i class="bi bi-arrow-right"></i></span>
      </a>
      <a href="https://wa.me/6285881856554" target="_blank" class="rs-open-btn rs-open-btn-outline">
        <i class="bi bi-whatsapp me-1"></i> Butuh Bantuan? Hubungi Kami <span class="rs-open-btn-arrow"><i class="bi bi-arrow-right"></i></span>
      </a>
    </div>
  </div>
</section>

@endsection
