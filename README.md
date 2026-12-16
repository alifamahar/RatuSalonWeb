# Ratu Salon and Beauty — Reservasi Online & Virtual Try-On (Laravel + OpenAI)

Aplikasi skripsi "Rancang Bangun Aplikasi Reservasi Online Layanan Salon dan Virtual Try-On Model Rambut Berbasis Web".
Dibangun dengan **Laravel + Bootstrap 5**. Virtual try-on memakai **OpenAI Images API** (`POST /v1/images/edits`)
yang dipanggil langsung dari Laravel — tanpa n8n, tanpa Google Colab.

Tampilan dan fitur sama dengan `ratu-salon-laravel-v2`; logika AI mengikuti versi `RATU_SALON_GPT_DIRECT_STANDALONE`
(prompt, model, kualitas, satu permintaan per klik, pesan error yang ramah).

## Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@ratusalon.com | admin123 |
| Pelanggan | user@ratusalon.com | user123 |

## Menjalankan aplikasi (Windows)

Butuh PHP 8.3+ dengan ekstensi `curl`, `gd`, `mbstring`, `pdo_sqlite`, `fileinfo`, `openssl`.
Folder `vendor` sudah disertakan; bila belum ada jalankan `composer install`.

1. Klik dua kali **`START_RATU_SALON.bat`**. Situs terbuka di http://127.0.0.1:8000.
2. Klik dua kali **`ATUR_API_AI.bat`**, pilih nomor 1, lalu tempel **OpenAI API key**.
3. Masuk sebagai pelanggan → **Virtual Try-On** → pilih model rambut, ambil/unggah foto, centang persetujuan, proses.
4. Selesai: klik dua kali **`STOP_RATU_SALON.bat`**.

`START_RATU_SALON.bat` menjalankan server PHP (dengan batas unggah 6 MB dan waktu eksekusi 5 menit) dan
`php artisan schedule:work` untuk pembersihan foto otomatis.

Alternatif manual (dua terminal):

```powershell
php -d upload_max_filesize=6M -d post_max_size=8M -d max_execution_time=300 -S 127.0.0.1:8000 -t public vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

```powershell
php artisan schedule:work
```

> `php artisan serve` juga bisa dipakai, tetapi memakai batas unggah bawaan PHP (biasanya 2 MB).

## Konfigurasi OpenAI

API key bisa diisi dengan salah satu cara (yang disimpan lewat .bat lebih diutamakan):

- File **`ATUR_API_AI.bat`** → disimpan privat di `storage/app/private/openai/` (tidak bisa diakses dari web).
- File `.env`:

```dotenv
OPENAI_API_KEY=
OPENAI_IMAGE_MODEL=gpt-image-2.6-flare   # gpt-image-2.6-sunburst | gpt-image-2.5-flare | gpt-image-2.5-sunburst | gpt-image-2
OPENAI_IMAGE_QUALITY=medium              # medium | high
TRYON_TIMEOUT=240                        # detik menunggu OpenAI
TRYON_SESSION_LIMIT=5                    # percobaan maksimal per sesi login (0 = tanpa batas)
```

Setelah mengubah `.env`, jalankan `php artisan config:clear`. Jangan tempelkan API key ke chat atau berkas publik.

### Alur Virtual Try-On

1. Foto pelanggan divalidasi (JPG/PNG, maks 5 MB, 512–4096 px), rotasi diperbaiki, diperkecil ke 1024 px, disimpan sebagai PNG.
2. Laravel mengirim **satu** permintaan `POST /v1/images/edits` berisi foto pelanggan + gambar referensi model rambut
   (+ referensi warna bila ada), prompt tetap dari `resources/prompts/hairstyle-tryon.txt`, `n=1`, `output_format=png`.
3. Hasil PNG ditampilkan berdampingan (sebelum/sesudah), bisa diunduh, dihapus, atau langsung dipakai untuk reservasi.

Kode utama: `app/Services/OpenAiTryOn.php` dan `app/Http/Controllers/VirtualTryOnController.php`.

### Jika try-on gagal

| Pesan | Yang perlu dicek |
|---|---|
| Layanan AI belum dikonfigurasi | API key belum diisi lewat `ATUR_API_AI.bat` / `.env` |
| API key OpenAI tidak valid | Kunci salah, dicabut, atau akun belum punya akses |
| Saldo API OpenAI tidak mencukupi | Isi saldo/billing akun OpenAI |
| Model gambar belum tersedia | Ganti model lewat `ATUR_API_AI.bat` |
| Akun OpenAI memerlukan verifikasi organisasi | Selesaikan verifikasi di dashboard OpenAI |
| Waktu koneksi habis / cURL 6, 7, 28 | Koneksi internet, DNS, firewall, atau proxy |
| Sertifikat/TLS gagal (cURL 35/60) | Sertifikat Windows; aplikasi sudah memakai CA bawaan Windows |
| Batas percobaan tercapai | 5 kali per menit, dan `TRYON_SESSION_LIMIT` per sesi login |

Tidak ada pengulangan otomatis permintaan berbayar; setiap klik menghasilkan maksimal satu panggilan API.

## Privasi foto

- Foto dikirim ke OpenAI hanya setelah pelanggan mencentang persetujuan.
- Foto dan hasil disimpan sementara di `storage/app/tmp/tryon/` dan **tidak** disimpan di database.
- Pelanggan bisa menghapusnya lewat tombol "Hapus foto saya sekarang" di halaman hasil.
- `php artisan tryon:bersihkan` (otomatis tiap 5 menit lewat `schedule:work`) menghapus file berumur lebih dari 30 menit.
- Penghapusan lokal tidak menghapus data yang mungkin disimpan OpenAI sesuai kebijakannya.

## Pengukuran waktu proses (BAB 4)

Setiap percobaan dicatat di `storage/logs/tryon.log` (waktu mulai/selesai, durasi ms, model rambut, model AI, status,
dan data `usage` dari OpenAI), tanpa foto dan tanpa data pribadi. Rekap:

```powershell
php artisan tryon:rekap
```

## Pengujian

```powershell
php artisan test
```

Tes `tests/Feature/VirtualTryOnOpenAiTest.php` memakai respons OpenAI tiruan (`Http::fake`), jadi tidak memakai saldo API.
