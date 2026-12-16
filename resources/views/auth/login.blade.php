@extends('layouts.app')
@section('title', 'Masuk - Ratu Salon and Beauty')

@section('content')

<section class="rs-section" style="min-height:70vh;display:flex;align-items:center;">
  <div class="container">
    <div class="rs-form-wrapper">
      <div class="text-center mb-4">
        <div class="rs-avatar-sm d-inline-flex mb-3" style="width:72px;height:72px;font-size:2rem;">
          <i class="bi bi-person"></i>
        </div>
        <h2 style="font-size:1.5rem;">Masuk</h2>
      </div>

      @if($errors->any())
      <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
      @endif

      <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Masukkan email Anda" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="rs-password-toggle">
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            <button type="button" class="toggle-eye" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <div class="mb-2">
          <label class="d-flex align-items-center gap-2 small text-muted" style="cursor:pointer;">
            <input type="checkbox" name="remember"> Ingat saya
          </label>
        </div>
        <button type="submit" class="btn rs-btn-primary w-100 mt-2">Masuk</button>
      </form>

      <div class="text-center mt-4">
        <p class="text-muted small">Belum punya akun? <a href="{{ route('register') }}" style="color:var(--rs-primary);font-weight:600;">Daftar Sekarang</a></p>
      </div>
    </div>
  </div>
</section>

@endsection
