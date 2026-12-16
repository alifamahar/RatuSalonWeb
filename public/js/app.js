// Klik/tap memutar ulang animasi lucu (papan gantung, "at", jam, judul halaman) — untuk HP tanpa hover
document.addEventListener('click', function (e) {
  var el = e.target.closest && e.target.closest('.rs-open-anim');
  if (!el) return;
  el.classList.remove('is-playing');
  void el.offsetWidth;
  el.classList.add('is-playing');
  setTimeout(function () { el.classList.remove('is-playing'); }, 1200);
});

function toggleMobileMenu() {
  document.getElementById('mobileMenu').classList.toggle('show');
  document.getElementById('mobileOverlay').classList.toggle('show');
}

function switchTab(tabId) {
  document.querySelectorAll('[id$="Tab"]').forEach(el => el.style.display = 'none');
  document.querySelectorAll('.rs-tab').forEach(el => el.classList.remove('active'));
  document.getElementById(tabId).style.display = 'block';
  event.target.classList.add('active');
}

function selectSlot(btn) {
  if (btn.classList.contains('full') || btn.classList.contains('nofit')) return;
  document.querySelectorAll('.rs-slot-btn.selected').forEach(el => el.classList.remove('selected'));
  btn.classList.add('selected');
  var input = document.getElementById('timeInput');
  if (input && btn.dataset.time) input.value = btn.dataset.time;
  if (typeof window.rsUpdateSlotSpan === 'function') window.rsUpdateSlotSpan();
}

// Tandai jam mulai yang tidak tersedia (penuh / tidak cukup untuk durasi layanan)
// berdasarkan tanggal + durasi layanan terpilih.
function loadAvailability(url, date, duration, exceptId) {
  if (!date) return;
  var fullUrl = url + '?date=' + encodeURIComponent(date)
    + (duration ? '&duration=' + encodeURIComponent(duration) : '')
    + (exceptId ? '&except=' + encodeURIComponent(exceptId) : '');
  fetch(fullUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      var available = data.available || [];
      var occupied  = data.occupied || data.taken || [];
      document.querySelectorAll('.rs-slot-btn').forEach(function (btn) {
        var t = btn.dataset.time;
        btn.classList.remove('full', 'nofit', 'span');
        if (occupied.indexOf(t) !== -1) {
          // Benar-benar penuh (kapasitas stylist habis)
          btn.classList.add('full');
          btn.innerHTML = t + '<br><small>Penuh</small>';
          clearIfSelected(btn);
        } else if (available.indexOf(t) !== -1) {
          // Bisa dipilih sebagai jam mulai
          btn.textContent = t;
        } else {
          // Kosong tapi tidak cukup untuk jadi jam mulai layanan ini
          btn.classList.add('nofit');
          btn.textContent = t;
          clearIfSelected(btn);
        }
      });
      if (typeof window.rsUpdateSlotSpan === 'function') window.rsUpdateSlotSpan();
    })
    .catch(function () {});
}

function clearIfSelected(btn) {
  if (btn.classList.contains('selected')) {
    btn.classList.remove('selected');
    var inp = document.getElementById('timeInput');
    if (inp) inp.value = '';
  }
}

// Sorot slot-slot yang akan ditempati layanan (dari jam mulai terpilih) sesuai durasinya.
function rsHighlightSpan(durationMinutes) {
  var need = Math.max(1, Math.ceil((durationMinutes || 30) / 30));
  var btns = Array.prototype.slice.call(document.querySelectorAll('.rs-slot-btn'));
  btns.forEach(function (b) { b.classList.remove('span'); });
  var selected = document.querySelector('.rs-slot-btn.selected');
  if (!selected || need <= 1) return;
  function toMin(s) { var p = s.split(':'); return (+p[0]) * 60 + (+p[1]); }
  var i = btns.indexOf(selected);
  for (var k = 1; k < need; k++) {
    var prev = btns[i + k - 1], curr = btns[i + k];
    if (!curr || curr.classList.contains('full')) break; // kapasitas penuh → berhenti
    if (toMin(curr.dataset.time) - toMin(prev.dataset.time) !== 30) break; // beda blok
    curr.classList.add('span'); // termasuk slot "nofit" yang kosong: memang dipakai layanan ini
  }
}

function showModal(id) { document.getElementById(id).classList.add('show'); }
function hideModal(id) { document.getElementById(id).classList.remove('show'); }

function confirmLogout() { showModal('logoutModal'); }
function confirmCancel() { showModal('cancelModal'); }

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

function togglePassword(btn) {
  const input = btn.parentElement.querySelector('input');
  const icon = btn.querySelector('i');
  if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
  else { input.type = 'password'; icon.className = 'bi bi-eye'; }
}

function toggleAdminSidebar() {
  document.getElementById('adminSidebar').classList.toggle('show');
  document.getElementById('adminSidebarOverlay').classList.toggle('show');
}

function handleFileUpload(input, previewId) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      const preview = document.getElementById(previewId || 'photoPreview');
      if (preview) {
        preview.src = e.target.result;
        preview.style.display = 'block';
      }
      const placeholder = document.getElementById('uploadPlaceholder');
      if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// Hero slideshow
document.addEventListener('DOMContentLoaded', function() {
  var slides = document.querySelectorAll('.rs-hero-slide');
  if (slides.length > 1) {
    var current = 0;
    setInterval(function() {
      slides[current].classList.remove('active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('active');
    }, 5000);
  }
});

// Scroll animations
document.addEventListener('DOMContentLoaded', function() {
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('rs-visible');
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.rs-animate').forEach(function(el) {
    observer.observe(el);
  });
});
