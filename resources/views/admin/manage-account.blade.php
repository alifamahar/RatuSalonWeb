@extends('layouts.admin')
@section('title', 'Kelola Akun Admin - Ratu Salon and Beauty')

@section('content')

<h4 class="mb-1" style="font-family:var(--font-heading);">Kelola Akun</h4>
<p class="text-muted small mb-4">Perbarui informasi dan password admin</p>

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
      <h6 class="fw-bold mb-3">Informasi Admin</h6>
      <form method="POST" action="{{ route('admin.account.profile') }}">
        @csrf @method('PUT')
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" value="{{ $user->email }}" disabled>
          <div class="form-text small">Email admin tidak dapat diubah</div>
        </div>
        <button type="submit" class="btn rs-btn-primary">Simpan Perubahan</button>
      </form>
    </div>

    <div class="rs-detail-box">
      <h6 class="fw-bold mb-3">Ubah Password</h6>
      <form method="POST" action="{{ route('admin.account.password') }}">
        @csrf @method('PUT')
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

@endsection
