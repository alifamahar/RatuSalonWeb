<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Ratu Salon and Beauty')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Manrope:wght@200..800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>

  <nav class="rs-navbar">
    <div class="container-fluid px-4 px-lg-5">
      <div class="d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="rs-brand">
          <img src="{{ asset('images/logo.PNG') }}" alt="Ratu Salon" class="rs-brand-logo">
        </a>

        <div class="rs-nav-links d-none d-lg-flex">
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
          <a href="{{ route('services') }}" class="{{ request()->routeIs('services', 'service.detail') ? 'active' : '' }}">Layanan</a>
          <a href="{{ route('virtual-tryon') }}" class="{{ request()->routeIs('virtual-tryon') ? 'active' : '' }}">Virtual Try-On</a>
          <a href="{{ route('reservations') }}" class="{{ request()->routeIs('reservations', 'reservation.*') ? 'active' : '' }}">Reservasi Saya</a>
          <!-- <a href="{{ route('account') }}" class="{{ request()->routeIs('account') ? 'active' : '' }}">Akun</a> -->
        </div>

        <div class="d-flex align-items-center gap-3">
          <div class="dropdown d-none d-lg-block">
            <button class="btn rs-btn-user dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i> {{ Str::limit(auth()->user()->name, 16) }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('account') }}"><i class="bi bi-person-gear me-2"></i>Kelola Akun</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); confirmLogout()"><i class="bi bi-box-arrow-left me-2"></i>Keluar</a></li>
            </ul>
          </div>
          <button class="rs-hamburger d-lg-none" onclick="toggleMobileMenu()">
            <i class="bi bi-list"></i>
          </button>
        </div>
      </div>
    </div>
  </nav>

  <div class="rs-mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
  <div class="rs-mobile-menu" id="mobileMenu">
    <div class="rs-mobile-header">
      <span class="fw-semibold">Menu</span>
      <button class="btn p-0 border-0" onclick="toggleMobileMenu()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="rs-mobile-body">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house"></i> Beranda</a>
      <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}"><i class="bi bi-scissors"></i> Layanan</a>
      <a href="{{ route('virtual-tryon') }}" class="{{ request()->routeIs('virtual-tryon') ? 'active' : '' }}"><i class="bi bi-camera"></i> Virtual Try-On</a>
      <a href="{{ route('reservations') }}" class="{{ request()->routeIs('reservations') ? 'active' : '' }}"><i class="bi bi-calendar-check"></i> Reservasi Saya</a>
      <a href="{{ route('account') }}" class="{{ request()->routeIs('account') ? 'active' : '' }}"><i class="bi bi-person-gear"></i> Kelola Akun</a>
      <hr>
      <div class="d-flex align-items-center gap-3 px-3 mb-3">
        <div class="rs-avatar-sm"><i class="bi bi-person"></i></div>
        <div>
          <div class="fw-semibold small">{{ auth()->user()->name }}</div>
          <div class="text-muted" style="font-size:0.75rem;">{{ auth()->user()->email }}</div>
        </div>
      </div>
      <div class="px-3">
        <button class="btn rs-btn-outline w-100 btn-sm" onclick="confirmLogout()">Keluar</button>
      </div>
    </div>
  </div>

  <main>
    @yield('content')
  </main>

  @include('partials.footer')


  <div class="rs-toast" id="toast"></div>

  {{-- Logout Modal --}}
  <div class="rs-modal" id="logoutModal">
    <div class="rs-modal-content">
      <div class="text-center mb-3">
        <i class="bi bi-box-arrow-left" style="font-size:2.5rem;color:var(--rs-primary);"></i>
      </div>
      <h5 class="text-center fw-bold">Keluar dari akun?</h5>
      <p class="text-center text-muted small">Anda akan keluar dari akun saat ini.</p>
      <div class="d-flex gap-2">
        <button class="btn rs-btn-outline flex-fill" onclick="hideModal('logoutModal')">Batal</button>
        <form method="POST" action="{{ route('logout') }}" class="flex-fill">@csrf
          <button type="submit" class="btn rs-btn-primary w-100">Ya, Keluar</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/app.js') }}"></script>
  @if(session('toast'))
  <script>document.addEventListener('DOMContentLoaded', function(){ showToast(@json(session('toast'))); });</script>
  @endif
  @stack('scripts')
</body>
</html>




