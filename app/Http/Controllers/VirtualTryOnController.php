<?php

namespace App\Http\Controllers;

use App\Models\ModelRambut;
use App\Services\OpenAiTryOn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class VirtualTryOnController extends Controller
{
    public function __construct(private OpenAiTryOn $openai)
    {
    }

    public function index()
    {
        return view('virtual-tryon', [
            'models'  => ModelRambut::orderBy('id')->get(),
            'apiSiap' => $this->openai->hasApiKey(),
        ]);
    }

    public function proses(Request $request)
    {
        set_time_limit((int) config('services.openai.timeout', 240) + 30);
        $data = $request->validate([
            'hairstyle_id' => ['required', 'exists:hairstyles,id'],
            'foto'         => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120', 'dimensions:min_width=512,min_height=512,max_width=4096,max_height=4096'],
            'persetujuan'  => ['accepted'],
        ], [
            'hairstyle_id.required' => 'Pilih salah satu model rambut.',
            'foto.dimensions'       => 'Resolusi foto harus 512–4096 piksel per sisi.',
            'persetujuan.accepted'  => 'Centang persetujuan penggunaan foto terlebih dahulu.',
        ], [
            'foto' => 'foto wajah',
        ]);

        $model = ModelRambut::findOrFail($data['hairstyle_id']);

        if (! $this->openai->hasApiKey()) {
            return back()->withInput($request->only('hairstyle_id'))
                ->with('tryon_error', 'Layanan AI belum dikonfigurasi. Silakan hubungi pihak salon.');
        }

        // Batasi biaya: maksimal N percobaan per sesi login (sama seperti versi standalone).
        $batas = (int) config('services.openai.session_limit', 5);
        $jumlah = (int) $request->session()->get('tryon_count', 0);
        if ($batas > 0 && $jumlah >= $batas) {
            return back()->withInput($request->only('hairstyle_id'))
                ->with('tryon_error', "Batas {$batas} percobaan pada sesi ini tercapai. Keluar lalu masuk kembali untuk mencoba lagi.");
        }
        $request->session()->put('tryon_count', $jumlah + 1);

        $token = (string) Str::uuid();
        $dir   = $this->folder($token);
        File::ensureDirectoryExists($dir);

        $mulai = now();
        $start = hrtime(true);
        $bukanWajah = false;

        try {
            $this->simpanSebagaiPng($request->file('foto')->getRealPath(), "$dir/asli.png");

            if ($this->openai->isHumanFace("$dir/asli.png")) {
                // Wajah manusia: generate model rambut seperti biasa.
                $hasil = $this->openai->edit("$dir/asli.png", $model, $token);
                File::put("$dir/hasil.png", $hasil['image']);
                $durasi = $this->catatWaktu($mulai, $start, $model, 'berhasil', $token, $hasil['usage']);
            } else {
                // Bukan wajah manusia (hewan/benda/patung/dll): jangan generate,
                // keluarkan foto yang sama persis sebagai hasil.
                File::copy("$dir/asli.png", "$dir/hasil.png");
                $durasi = $this->catatWaktu($mulai, $start, $model, 'bukan-wajah', $token);
                $bukanWajah = true;
            }
        } catch (Throwable $e) {
            $this->catatWaktu($mulai, $start, $model, 'gagal', $token);
            File::deleteDirectory($dir);
            if (! $e instanceof RuntimeException) {
                report($e);
            }

            $pesan = $e instanceof RuntimeException
                ? $e->getMessage()
                : 'Proses tidak berhasil. Coba lagi atau hubungi pihak salon.';
            // Pelanggan tidak perlu tahu penyedia AI-nya; detail teknis hanya untuk admin.
            if (! $request->user()->isAdmin()) {
                $pesan = preg_match('/API key|Saldo|Model gambar|verifikasi organisasi|dikonfigurasi/i', $pesan)
                    ? 'Layanan AI sedang tidak tersedia. Silakan hubungi pihak salon.'
                    : str_replace('OpenAI', 'layanan AI', (string) preg_replace('/ \((OpenAI|cURL) [^)]*\)$/', '', $pesan));
            }

            return back()->withInput($request->only('hairstyle_id'))
                ->with('tryon_error', $pesan);
        }

        $request->session()->put("tryon.$token", [
            'hairstyle_id' => $model->id,
            'durasi_ms'    => $durasi,
            'bukan_wajah'  => $bukanWajah,
        ]);

        return redirect()->route('tryon.hasil', $token);
    }

    public function hasil(Request $request, string $token)
    {
        $info = $this->infoMilikSesi($request, $token);

        if (! File::exists($this->folder($token) . '/hasil.png')) {
            $request->session()->forget("tryon.$token");
            return redirect()->route('virtual-tryon')
                ->with('toast', 'Foto sudah dihapus otomatis. Silakan coba lagi.');
        }

        return view('virtual-tryon-hasil', [
            'token'      => $token,
            'model'      => ModelRambut::find($info['hairstyle_id']),
            'durasi'     => $info['durasi_ms'],
            'bukanWajah' => $info['bukan_wajah'] ?? false,
        ]);
    }

    public function gambar(Request $request, string $token, string $jenis)
    {
        $this->infoMilikSesi($request, $token);
        $path = $this->folder($token) . ($jenis === 'asli' ? '/asli.png' : '/hasil.png');
        abort_unless(File::exists($path), 404);

        return response()->file($path, ['Content-Type' => 'image/png', 'Cache-Control' => 'no-store, private']);
    }

    public function unduh(Request $request, string $token)
    {
        $info = $this->infoMilikSesi($request, $token);
        $path = $this->folder($token) . '/hasil.png';
        abort_unless(File::exists($path), 404);

        $nama = Str::slug(ModelRambut::find($info['hairstyle_id'])?->nama_model ?? 'hasil');

        return response()->download($path, "ratu-salon-tryon-{$nama}.png", ['Cache-Control' => 'no-store, private']);
    }

    public function hapus(Request $request, string $token)
    {
        $this->infoMilikSesi($request, $token);
        File::deleteDirectory($this->folder($token));
        $request->session()->forget("tryon.$token");

        return redirect()->route('virtual-tryon')->with('toast', 'Foto dan hasil try-on sudah dihapus dari server salon.');
    }

    /** Waktu proses untuk BAB 4, tanpa foto dan tanpa data pribadi. */
    private function catatWaktu($mulai, int $start, ModelRambut $model, string $status, string $token, ?array $usage = null): int
    {
        $durasi = (int) round((hrtime(true) - $start) / 1e6);

        File::append(storage_path('logs/tryon.log'), json_encode([
            'waktu_mulai'   => $mulai->format('Y-m-d H:i:s.v'),
            'waktu_selesai' => now()->format('Y-m-d H:i:s.v'),
            'durasi_ms'     => $durasi,
            'model_rambut'  => $model->nama_model,
            'model_ai'      => $this->openai->settings()['model'],
            'status'        => $status,
            'request_id'    => $token,
            'usage'         => $usage,
        ]) . PHP_EOL);

        return $durasi;
    }

    /** Perkecil ke sisi terpanjang 1024 px, perbaiki rotasi foto dari HP, simpan sebagai PNG. */
    private function simpanSebagaiPng(string $sumber, string $tujuan): void
    {
        $img = @imagecreatefromstring(File::get($sumber));
        if ($img === false) {
            throw new RuntimeException('Foto tidak dapat dibaca. Coba unggah file JPG atau PNG lain.');
        }

        $orientasi = function_exists('exif_read_data') ? (@exif_read_data($sumber)['Orientation'] ?? 1) : 1;
        $img = match ($orientasi) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };

        $w = imagesx($img);
        $h = imagesy($img);
        $skala = min(1, 1024 / max($w, $h));
        if ($skala < 1) {
            $img = imagescale($img, max(1, (int) round($w * $skala)), max(1, (int) round($h * $skala)), IMG_BICUBIC);
        }

        $ok = imagepng($img, $tujuan, 6);
        imagedestroy($img);
        if (! $ok) {
            throw new RuntimeException('Foto sementara gagal disimpan.');
        }
    }

    private function infoMilikSesi(Request $request, string $token): array
    {
        $info = $request->session()->get("tryon.$token");
        abort_if(! $info, 404);

        return $info;
    }

    private function folder(string $token): string
    {
        return storage_path("app/tmp/tryon/$token");
    }
}
