<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin - Ratu Salon and Beauty')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Manrope:wght@200..800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

{{-- Mobile Header --}}
<div class="rs-admin-mobile-header d-lg-none">
  <button class="btn p-0" onclick="toggleAdminSidebar()">
    <i class="bi bi-list" style="font-size:1.5rem;color:var(--rs-dark);"></i>
  </button>
  <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
    <span style="font-family:var(--font-heading);font-weight:700;color:var(--rs-primary);font-size:1.1rem;">Ratu Salon</span>
    <span class="text-muted small ms-1">Admin</span>
  </a>
  <div class="rs-avatar-sm" style="width:32px;height:32px;font-size:0.75rem;">{{ strtoupper(Str::substr(auth()->user()->name, 0, 2)) }}</div>
</div>

{{-- Sidebar Overlay --}}
<div class="rs-admin-overlay d-lg-none" id="adminOverlay" onclick="toggleAdminSidebar()"></div>

{{-- Sidebar --}}
<aside class="rs-admin-sidebar" id="adminSidebar">
  <div class="p-4 border-bottom" style="border-color:var(--rs-border) !important;">
    <div class="d-flex align-items-center gap-3">
      <div class="rs-avatar-sm" style="width:40px;height:40px;">{{ strtoupper(Str::substr(auth()->user()->name, 0, 2)) }}</div>
      <div>
        <div class="fw-bold small">{{ auth()->user()->name }}</div>
        <div class="text-muted" style="font-size:0.75rem;">{{ auth()->user()->email }}</div>
      </div>
    </div>
  </div>

  <nav class="p-3">
    <a href="{{ route('admin.dashboard') }}" class="rs-sidebar-link @if(request()->routeIs('admin.dashboard')) active @endif">
      <i class="bi bi-grid-1x2"></i> Dashboard
    </a>
    <a href="{{ route('admin.account') }}" class="rs-sidebar-link @if(request()->routeIs('admin.account')) active @endif">
      <i class="bi bi-person-gear"></i> Kelola Akun
    </a>
  </nav>

  <div class="mt-auto p-3 border-top" style="border-color:var(--rs-border) !important;">
    <a href="#" class="rs-sidebar-link" onclick="event.preventDefault(); showModal('logoutModal')">
      <i class="bi bi-box-arrow-right"></i> Keluar
    </a>
    <form method="POST" action="{{ route('logout') }}" id="adminLogoutForm" class="d-none">@csrf</form>
  </div>
</aside>

{{-- Main Content --}}
<main class="rs-admin-main">
  @yield('content')
</main>

{{-- Logout Modal --}}
<div class="rs-modal" id="logoutModal">
  <div class="rs-modal-content">
    <div class="text-center mb-3">
      <i class="bi bi-box-arrow-right" style="font-size:2.5rem;color:var(--rs-primary);"></i>
    </div>
    <h5 class="text-center fw-bold">Keluar dari akun?</h5>
    <p class="text-center text-muted small">Anda akan keluar dari akun saat ini.</p>
    <div class="d-flex gap-2">
      <button class="btn rs-btn-outline flex-fill" onclick="hideModal('logoutModal')">Batal</button>
      <button class="btn rs-btn-primary flex-fill" onclick="document.getElementById('adminLogoutForm').submit()">Ya, Keluar</button>
    </div>
  </div>
</div>

{{-- Toast --}}
<div class="rs-toast" id="toast"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@if(session('toast'))
<script>document.addEventListener('DOMContentLoaded', function(){ showToast(@json(session('toast'))); });</script>
@endif
@stack('scripts')
</body>
</html>




