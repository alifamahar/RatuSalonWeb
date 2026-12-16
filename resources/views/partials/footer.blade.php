{{-- Footer bersama: dipakai di layout app (beranda, layanan, try-on) dan user (reservasi) --}}
<footer class="rs-footer">
  <div class="container-fluid px-4 px-lg-5">
    <div class="row gy-5 gx-5 align-items-start">
      <div class="col-lg-3">
        <div class="rs-footer-brand">
          <img src="{{ asset('images/logo.PNG') }}" alt="Ratu Salon" class="rs-brand-logo">
        </div>
        <a href="https://maps.app.goo.gl/isBqXTAwvJP1m39NA" target="_blank" class="rs-footer-address">
          <i class="bi bi-geo-alt me-1"></i>Dusun Wates, Jl. Raya Kosambi, Pancawati, Kec. Klari, Karawang, Jawa Barat 41371
        </a>
      </div>
      <div class="col-6 col-lg-2 ms-lg-auto">
        <h6 class="rs-footer-title">Navigasi</h6>
        <ul class="rs-footer-links">
          <li><a href="{{ route('home') }}">Beranda</a></li>
          <li><a href="{{ route('services') }}">Layanan</a></li>
          <li><a href="{{ route('virtual-tryon') }}">Virtual Try-On</a></li>
          @auth
          <li><a href="{{ route('reservations') }}">Reservasi Saya</a></li>
          @endauth
        </ul>
      </div>
      <div class="col-6 col-lg-2 ms-lg-auto">
        <h6 class="rs-footer-title">Ikuti Kami</h6>
        <div class="d-flex gap-3">
          <a href="https://www.instagram.com/ratusalon_fashion" target="_blank" class="rs-social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="https://www.tiktok.com/@ratusalon_fashion" target="_blank" class="rs-social-link" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
        </div>
      </div>
    </div>
    <hr class="rs-footer-divider">
    <p class="rs-footer-copy"><strong>{{ date('Y') }}</strong> &copy; Ratu Salon and Beauty</p>
  </div>
</footer>
