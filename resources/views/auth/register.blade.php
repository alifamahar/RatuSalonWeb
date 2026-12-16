@extends('layouts.app')
@section('title', 'Daftar - Ratu Salon and Beauty')

@section('content')

<section class="rs-section" style="min-height:70vh;display:flex;align-items:center;">
  <div class="container">
    <div class="rs-form-wrapper">
      <div class="text-center mb-4">
        <div class="rs-avatar-sm d-inline-flex mb-3" style="width:72px;height:72px;font-size:2rem;">
          <i class="bi bi-person-plus"></i>
        </div>
        <h2 style="font-size:1.5rem;">Buat Akun</h2>
      </div>

      @if($errors->any())
      <div class="alert alert-danger small py-2">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
      </div>
      @endif

      <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Masukkan email Anda" required>
        </div>
        <div class="mb-3">
          <label class="form-label">No. Telepon</label>
          <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx">
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="rs-password-toggle">
            <input type="password" name="password" class="form-control" placeholder="Buat password (min. 6 karakter)" required>
            <button type="button" class="toggle-eye" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Konfirmasi Password</label>
          <div class="rs-password-toggle">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            <button type="button" class="toggle-eye" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="btn rs-btn-primary w-100 mt-2">Daftar</button>
      </form>

      <div class="text-center mt-4">
        <p class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--rs-primary);font-weight:600;">Masuk</a></p>
      </div>
    </div>
  </div>
</section>

@endsection
