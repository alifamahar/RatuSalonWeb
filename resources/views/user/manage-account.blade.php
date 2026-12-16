@extends('layouts.user')
@section('title', 'Kelola Akun - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Kelola Akun',
  'subtitle' => 'Perbarui informasi profil dan password Anda',
  'icon' => 'bi-person-gear',
  'anim' => 'flip',
  'static' => true,
])

<section class="rs-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">

        @if($errors->any())
        <div class="alert alert-danger small py-2">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
        @endif

        <div class="rs-detail-box mb-4">
          <h6 class="fw-bold mb-3">Informasi Profil</h6>
          <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="{{ $user->email }}" disabled>
              <div class="form-text small">Email tidak dapat diubah</div>
            </div>
            <div class="mb-3">
              <label class="form-label">No. Telepon</label>
              <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Masukkan nomor telepon">
            </div>
            <button type="submit" class="btn rs-btn-primary">Simpan Perubahan</button>
          </form>
        </div>

        <div class="rs-detail-box">
          <h6 class="fw-bold mb-3">Ubah Password</h6>
          <form method="POST" action="{{ route('account.password') }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label">Password Saat Ini</label>
              <div class="rs-password-toggle">
                <input type="password" name="current_password" class="form-control" placeholder="Masukkan password saat ini" required>
                <button type="button" class="toggle-eye" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Password Baru</label>
              <div class="rs-password-toggle">
                <input type="password" name="password" class="form-control" placeholder="Masukkan password baru (min. 6)" required>
                <button type="button" class="toggle-eye" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Konfirmasi Password Baru</label>
              <div class="rs-password-toggle">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
                <button type="button" class="toggle-eye" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
              </div>
            </div>
            <button type="submit" class="btn rs-btn-outline">Ubah Password</button>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection
