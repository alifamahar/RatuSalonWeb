@extends('layouts.app')
@section('title', 'Virtual Try-On - Ratu Salon and Beauty')

@section('content')

@include('partials.fun-header', [
  'title' => 'Virtual Try-On',
  'subtitle' => 'Coba model rambut baru secara virtual sebelum datang ke salon',
  'icon' => 'bi-magic',
  'anim' => 'magic',
  'floats' => ['bi-camera', 'bi-stars', 'bi-heart', 'bi-scissors'],
])

<section class="rs-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">

        @unless($apiSiap)
        <div class="alert alert-warning d-flex align-items-start gap-2">
          <i class="bi bi-key mt-1"></i>
          <div>
            Layanan AI belum siap.
            @if(auth()->user()->role === 'admin')
              Jalankan <code>ATUR_API_AI.bat</code> di komputer server.
            @else
              Silakan hubungi pihak salon.
            @endif
          </div>
        </div>
        @endunless

        @if(session('tryon_error'))
        <div class="alert alert-danger d-flex align-items-start gap-2">
          <i class="bi bi-exclamation-triangle-fill mt-1"></i>
          <div>
            <strong>Proses try-on gagal.</strong> {{ session('tryon_error') }}
            <div class="small mt-1">Kamu tetap bisa <a href="{{ route('reservation.create') }}">membuat reservasi</a> tanpa try-on.</div>
          </div>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger small py-2">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
        @endif

        <form id="tryonForm" action="{{ route('tryon.proses') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <h5 class="rs-tryon-step"><span>1</span> Pilih model rambut</h5>
          <div class="rs-hair-wrap mb-5">
          <div class="row g-3 rs-hair-scroll">
            @foreach($models as $model)
            <div class="rs-hair-col">
              <label class="rs-hair-option">
                <input type="radio" name="hairstyle_id" value="{{ $model->id }}" {{ (string) old('hairstyle_id') === (string) $model->id ? 'checked' : '' }} required>
                <img src="{{ asset($model->thumbnail) }}" alt="{{ $model->nama_model }}">
                <span class="rs-hair-name">{{ $model->nama_model }}</span>
              </label>
            </div>
            @endforeach
          </div>
          <button type="button" class="rs-hair-next rs-hair-prev is-hidden" aria-label="Geser ke kiri"><i class="bi bi-chevron-left"></i></button>
          <button type="button" class="rs-hair-next" aria-label="Geser ke kanan"><i class="bi bi-chevron-right"></i></button>
          </div>
          <script>
          (function () {
            var s = document.querySelector('.rs-hair-scroll'), k = document.querySelector('.rs-hair-prev'), b = document.querySelector('.rs-hair-next:not(.rs-hair-prev)');
            function cek() { k.classList.toggle('is-hidden', s.scrollLeft <= 8); b.classList.toggle('is-hidden', s.scrollLeft + s.clientWidth >= s.scrollWidth - 8); }
            b.addEventListener('click', function () { s.scrollBy({ left: s.clientWidth, behavior: 'smooth' }); });
            k.addEventListener('click', function () { s.scrollBy({ left: -s.clientWidth, behavior: 'smooth' }); });
            s.addEventListener('scroll', cek, { passive: true });
            window.addEventListener('resize', cek);
            cek();
          })();
          </script>


          <h5 class="rs-tryon-step"><span>2</span> Upload foto wajah</h5>

          <div class="row g-4 mb-4">
            <div class="col-md-6">
              <div class="rs-upload-box" onclick="document.getElementById('faceUpload').click()">
                <div id="uploadPlaceholder">
                  <i class="bi bi-image" style="font-size:2.5rem;color:var(--rs-primary);"></i>
                  <h6 class="mt-3 mb-1">Klik untuk memilih foto</h6>
                  <span class="text-muted" style="font-size:0.8rem;">JPG / PNG &middot; maks 5 MB &middot; min 512 &times; 512 px</span>
                </div>
                <img id="facePreview" alt="Pratinjau foto wajah" style="display:none;">
              </div>
            </div>
            <div class="col-md-6">
              <div class="rs-tryon-tips">
                <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-1" style="color:var(--rs-gold);"></i> Agar hasilnya maksimal</h6>
                <ul>
                  <li><i class="bi bi-person"></i> <span>Hanya <strong>satu wajah</strong> di dalam foto</span></li>
                  <li><i class="bi bi-arrow-up-circle"></i> <span>Wajah <strong>menghadap depan</strong>, tidak miring</span></li>
                  <li><i class="bi bi-slash-circle"></i> <span><strong>Tanpa penutup kepala</strong> (topi, hijab, bando)</span></li>
                  <li><i class="bi bi-brightness-high"></i> <span>Pencahayaan cukup <strong>terang</strong> dan merata</span></li>
                </ul>
              </div>
            </div>
          </div>

          <input type="file" name="foto" id="faceUpload" accept="image/jpeg,image/png" style="display:none" onchange="handleFileUpload(this, 'facePreview')">

          <div class="form-check rs-consent mb-4">
            <input class="form-check-input" type="checkbox" name="persetujuan" value="1" id="persetujuan" {{ old('persetujuan') ? 'checked' : '' }} required>
            <label class="form-check-label small" for="persetujuan">
              Saya setuju foto saya digunakan <strong>hanya untuk simulasi model rambut</strong> dan diproses oleh layanan AI.
              Jika saya melanjutkan ke reservasi, foto hasil simulasi akan disimpan bersama reservasi sebagai gambaran untuk stylist.
            </label>
          </div>

          <button type="submit" id="tryonSubmit" class="btn rs-btn-primary w-100">
            <i class="bi bi-magic me-2"></i> Proses Virtual Try-On
          </button>
        </form>

      </div>
    </div>
  </div>
</section>

<div class="rs-tryon-loading" id="tryonLoading">
  <div class="text-center">
    <div class="spinner-border mb-3" role="status"></div>
    <h5 class="mb-1" style="color:#fff !important;">AI sedang memproses foto kamu…</h5>
  </div>
</div>

@endsection

@push('styles')
<style>
.rs-photo-tabs {
  gap: .5rem;
}
.rs-photo-tabs .nav-link {
  border-radius: .5rem;
  padding: .45rem 1.1rem;
  font-size: .9rem;
  color: var(--rs-text, #333);
  background: #f0f0f0;
  border: 1px solid transparent;
  transition: all .2s;
}
.rs-photo-tabs .nav-link.active {
  background: var(--rs-primary, #b5838d);
  color: #fff;
  border-color: var(--rs-primary, #b5838d);
}

</style>
@endpush

@push('scripts')
<script>
(function() {
  var faceUpload = document.getElementById('faceUpload');

  // Handle file upload preview
  window.handleFileUpload = function(input, previewId) {
    var preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        document.getElementById('uploadPlaceholder').style.display = 'none';
      };
      reader.readAsDataURL(input.files[0]);
    }
  };

  // Form submit: use fetch with FormData so DataTransfer files survive
  document.getElementById('tryonForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;

    if (!faceUpload.files || !faceUpload.files.length) {
      alert('Silakan upload foto wajah terlebih dahulu.');
      return;
    }

    document.getElementById('tryonSubmit').disabled = true;
    document.getElementById('tryonLoading').classList.add('show');

    var formData = new FormData(form);
    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      redirect: 'follow'
    }).then(function(resp) {
      if (resp.redirected) {
        window.location.href = resp.url;
      } else {
        return resp.text().then(function(html) {
          document.open();
          document.write(html);
          document.close();
        });
      }
    }).catch(function() {
      document.getElementById('tryonSubmit').disabled = false;
      document.getElementById('tryonLoading').classList.remove('show');
      alert('Gagal mengirim foto. Periksa koneksi internet dan coba lagi.');
    });
  });

  window.addEventListener('pageshow', function() {
    document.getElementById('tryonSubmit').disabled = false;
    document.getElementById('tryonLoading').classList.remove('show');
  });
})();
</script>
@endpush
