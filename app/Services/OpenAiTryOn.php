<?php

namespace App\Services;

use App\Models\ModelRambut;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Virtual try-on lewat OpenAI Images API (POST /v1/images/edits).
 * Sama seperti versi standalone: satu permintaan berisi foto pelanggan + gambar referensi
 * model rambut (+ referensi warna bila ada), prompt tetap, n=1, hasil PNG.
 */
class OpenAiTryOn
{
    public const MODELS = [
        'gpt-image-2.6-flare',
        'gpt-image-2.6-sunburst',
        'gpt-image-2.5-flare',
        'gpt-image-2.5-sunburst',
        'gpt-image-2',
    ];

    public const QUALITIES = ['medium', 'high'];

    /* ------------------------------------------------------------------
     | Pengaturan (API key, model, kualitas)
     | Disimpan privat di storage/app/private/openai, tidak pernah dikirim ke browser.
     * ------------------------------------------------------------------ */

    public function apiKey(): string
    {
        $path = $this->settingsPath('openai.key');
        $saved = File::exists($path) ? trim(File::get($path)) : '';

        return $saved !== '' ? $saved : trim((string) config('services.openai.api_key'));
    }

    public function hasApiKey(): bool
    {
        return $this->apiKey() !== '';
    }

    /** Sumber API key yang aktif: 'pengaturan', 'env', atau null. */
    public function apiKeySource(): ?string
    {
        $path = $this->settingsPath('openai.key');
        if (File::exists($path) && trim(File::get($path)) !== '') {
            return 'pengaturan';
        }

        return trim((string) config('services.openai.api_key')) !== '' ? 'env' : null;
    }

    public function saveApiKey(string $key): void
    {
        if (strlen($key) < 20 || strlen($key) > 300 || preg_match('/\s/', $key)) {
            throw new RuntimeException('Format API key tidak valid. Periksa kembali kunci dari akun OpenAI.');
        }
        $this->writePrivate('openai.key', $key);
    }

    public function forgetApiKey(): void
    {
        File::delete($this->settingsPath('openai.key'));
    }

    /** @return array{model: string, quality: string} */
    public function settings(): array
    {
        $path = $this->settingsPath('settings.json');
        $saved = File::exists($path) ? json_decode(File::get($path), true) : null;

        $model = is_array($saved) && in_array($saved['model'] ?? null, self::MODELS, true)
            ? $saved['model'] : (string) config('services.openai.model');
        $quality = is_array($saved) && in_array($saved['quality'] ?? null, self::QUALITIES, true)
            ? $saved['quality'] : (string) config('services.openai.quality');

        return ['model' => $model, 'quality' => $quality];
    }

    public function saveSettings(string $model, string $quality): void
    {
        if (! in_array($model, self::MODELS, true) || ! in_array($quality, self::QUALITIES, true)) {
            throw new RuntimeException('Pilihan model atau kualitas tidak valid.');
        }
        $this->writePrivate('settings.json', json_encode(['model' => $model, 'quality' => $quality], JSON_THROW_ON_ERROR));
    }

    /* ------------------------------------------------------------------
     | Proses try-on
     * ------------------------------------------------------------------ */

    /**
     * Kirim foto (PNG) + referensi ke OpenAI. Mengembalikan isi PNG hasil dan data usage.
     *
     * @return array{image: string, usage: ?array}
     */
    public function edit(string $portraitPng, ModelRambut $model, string $requestId): array
    {
        $key = $this->apiKey();
        if ($key === '') {
            throw new RuntimeException('API key OpenAI belum diisi. Jalankan ATUR_API_AI.bat.');
        }

        $images = [
            ['image_url' => $this->dataUrl($portraitPng)],
            ['image_url' => $this->dataUrl($this->referencePath($model->gambar_referensi))],
        ];
        if (! empty($model->gambar_warna)) {
            $images[] = ['image_url' => $this->dataUrl($this->referencePath($model->gambar_warna))];
        }

        $settings = $this->settings();
        $payload = [
            'images'        => $images,
            'prompt'        => $this->masterPrompt($model),
            'model'         => $settings['model'],
            'quality'       => $settings['quality'],
            'size'          => 'auto',
            'output_format' => 'png',
            'n'             => 1,
        ];

        ['status' => $status, 'body' => $body] = $this->send(json_encode($payload, JSON_THROW_ON_ERROR), $key, $requestId);

        $json = json_decode($body, true);
        if (! is_array($json)) {
            throw new RuntimeException('Respons OpenAI tidak valid. Silakan coba lagi.');
        }

        if ($status < 200 || $status >= 300) {
            $code = $json['error']['code'] ?? $json['error']['type'] ?? '';
            $detail = mb_substr((string) ($json['error']['message'] ?? ''), 0, 300);
            \Illuminate\Support\Facades\Log::warning('OpenAI try-on ditolak', [
                'status' => $status, 'code' => $code, 'message' => $detail, 'request_id' => $requestId,
            ]);
            throw new RuntimeException((match (true) {
                $status === 401 || $status === 403                       => 'API key OpenAI tidak valid atau akun belum memiliki akses.',
                $code === 'insufficient_quota' || $status === 402        => 'Saldo API OpenAI tidak mencukupi.',
                $code === 'model_not_found' || $code === 'invalid_model' => 'Model gambar belum tersedia untuk akun ini. Ganti model lewat ATUR_API_AI.bat.',
                $code === 'organization_verification_required'          => 'Akun OpenAI memerlukan verifikasi organisasi.',
                $code === 'moderation_blocked'                           => 'Foto ditolak oleh filter keamanan OpenAI. Gunakan foto lain.',
                $status === 429                                          => 'Batas permintaan OpenAI tercapai. Coba lagi nanti.',
                $status >= 500                                           => 'Layanan OpenAI sedang bermasalah. Coba lagi nanti.',
                default                                                  => 'Permintaan gambar ditolak OpenAI. Periksa foto dan konfigurasi API.',
            }).($detail !== '' ? " (OpenAI {$status}: {$detail})" : " (OpenAI {$status})"));
        }

        $encoded = $json['data'][0]['b64_json'] ?? null;
        if (! is_string($encoded) || strlen($encoded) > 28_000_000) {
            throw new RuntimeException('Respons gambar OpenAI tidak valid.');
        }
        $image = base64_decode($encoded, true);
        $info = $image === false ? false : @getimagesizefromstring($image);
        if ($image === false || strlen($image) > 20_000_000 || $info === false || $info[2] !== IMAGETYPE_PNG) {
            throw new RuntimeException('Gambar hasil AI tidak valid.');
        }

        return ['image' => $image, 'usage' => is_array($json['usage'] ?? null) ? $json['usage'] : null];
    }

    /**
     * Kirim JSON ke OpenAI memakai cURL langsung (seperti versi standalone).
     * Guzzle tidak mengizinkan CURLOPT_SSL_OPTIONS, padahal di Windows PHP butuh
     * CURLSSLOPT_NATIVE_CA (sertifikat Windows) agar TLS ke api.openai.com tidak gagal (cURL 60).
     *
     * @return array{status: int, body: string}
     */
    protected function send(string $json, string $key, string $requestId, ?string $endpoint = null): array
    {
        $handle = curl_init($endpoint ?? (string) config('services.openai.endpoint'));
        curl_setopt_array($handle, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $json,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer '.$key,
                'Content-Type: application/json',
                'Accept: application/json',
                'X-Client-Request-Id: '.$requestId,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => (int) config('services.openai.timeout', 240),
            CURLOPT_FOLLOWLOCATION => false,
        ]);
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            curl_setopt($handle, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $code = curl_errno($handle);
        unset($handle);

        if ($body === false) {
            throw new RuntimeException(match ($code) {
                6       => 'Nama server OpenAI tidak ditemukan (DNS). Periksa koneksi internet, DNS, atau proxy. (cURL 6)',
                7       => 'Koneksi ke OpenAI ditolak atau diblokir. Periksa firewall dan proxy. (cURL 7)',
                28      => 'Waktu koneksi ke OpenAI habis. Periksa koneksi lalu coba lagi. (cURL 28)',
                35, 60  => 'Sertifikat/TLS OpenAI gagal diverifikasi oleh PHP. (cURL '.$code.')',
                default => 'Gagal terhubung ke OpenAI (cURL '.$code.'). Periksa koneksi internet.',
            });
        }

        return ['status' => $status, 'body' => (string) $body];
    }

    /**
     * Cek apakah foto menampilkan wajah MANUSIA (bukan hewan/kartun/objek).
     * Pakai model vision yang murah, dipanggil sebelum proses edit yang mahal.
     *
     * Fail-open: kalau pengecekan error (model tidak tersedia, koneksi gagal, dll),
     * kembalikan true agar try-on tetap bisa jalan — fitur ini tidak boleh memblokir
     * seluruh layanan hanya karena validasi gagal.
     */
    public function isHumanFace(string $portraitPath): bool
    {
        $key = $this->apiKey();
        if ($key === '') {
            return true;
        }

        $payload = [
            'model'    => (string) config('services.openai.vision_model', 'gpt-4o-mini'),
            'messages' => [[
                'role'    => 'user',
                'content' => [
                    ['type' => 'text', 'text' => 'Look at the image and classify it. Reply with exactly one word: "HUMAN" if it shows a real human person/face, or "OTHER" if it shows an animal, pet, cartoon, drawing, statue, mask, or object. One word only.'],
                    ['type' => 'image_url', 'image_url' => ['url' => $this->dataUrl($portraitPath), 'detail' => 'low']],
                ],
            ]],
            'max_tokens'  => 5,
            'temperature' => 0,
        ];

        try {
            ['status' => $status, 'body' => $body] = $this->send(
                json_encode($payload, JSON_THROW_ON_ERROR),
                $key,
                'facecheck-'.bin2hex(random_bytes(6)),
                (string) config('services.openai.vision_endpoint', 'https://api.openai.com/v1/chat/completions')
            );

            if ($status < 200 || $status >= 300) {
                \Illuminate\Support\Facades\Log::warning('Deteksi wajah dilewati (status non-2xx)', [
                    'status' => $status, 'body' => mb_substr((string) $body, 0, 300),
                ]);

                return true; // fail-open: anggap manusia, tetap generate
            }

            $json = json_decode($body, true);
            $answer = strtoupper(trim((string) ($json['choices'][0]['message']['content'] ?? '')));

            // DIAGNOSTIK SEMENTARA: catat jawaban mentah vision API.
            \Illuminate\Support\Facades\Log::info('Deteksi wajah (raw)', [
                'status' => $status,
                'answer' => mb_substr($answer, 0, 100),
            ]);

            // Hanya anggap non-manusia kalau jawaban JELAS "OTHER" dan bukan "HUMAN".
            // Selain itu (termasuk jawaban ragu/aneh/kosong) → anggap manusia, tetap generate.
            if (str_contains($answer, 'OTHER') && ! str_contains($answer, 'HUMAN')) {
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Deteksi wajah dilewati (error)', ['error' => $e->getMessage()]);

            return true; // fail-open: anggap manusia, tetap generate
        }
    }

    public function masterPrompt(ModelRambut $model): string
    {
        $name = trim((string) preg_replace('/[^\pL\pN \-]/u', '', mb_substr((string) $model->nama_model, 0, 100)));
        if ($name === '') {
            throw new RuntimeException('Nama model rambut tidak valid.');
        }

        return str_replace(
            ['{{hairstyle_name}}', '{{hair_color}}'],
            [$name, ! empty($model->gambar_warna) ? 'warna sesuai referensi ketiga' : 'pertahankan warna asli'],
            File::get(resource_path('prompts/hairstyle-tryon.txt'))
        );
    }

    /** Hanya izinkan file di public/images/hairstyles (JPG/PNG). */
    private function referencePath(?string $relative): string
    {
        if ($relative === null || ! preg_match('~^images/hairstyles/[A-Za-z0-9._-]+$~', $relative)) {
            throw new RuntimeException('Gambar referensi model rambut tidak tersedia.');
        }
        $base = realpath(public_path('images/hairstyles'));
        $path = realpath(public_path($relative));
        if ($base === false || $path === false || ! str_starts_with($path, $base.DIRECTORY_SEPARATOR) || ! is_file($path)) {
            throw new RuntimeException('Gambar referensi model rambut tidak tersedia.');
        }
        $info = @getimagesize($path);
        if ($info === false || ! in_array($info[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG], true)) {
            throw new RuntimeException('Gambar referensi model rambut tidak valid.');
        }

        return $path;
    }

    private function dataUrl(string $path): string
    {
        $mime = @getimagesize($path)['mime'] ?? 'image/png';

        return 'data:'.$mime.';base64,'.base64_encode(File::get($path));
    }

    private function settingsPath(string $name): string
    {
        return storage_path('app/private/openai/'.$name);
    }

    private function writePrivate(string $name, string $content): void
    {
        $dir = storage_path('app/private/openai');
        File::ensureDirectoryExists($dir, 0700);
        $temporary = $dir.'/'.$name.'.'.bin2hex(random_bytes(8));
        if (File::put($temporary, $content, true) === false || ! @rename($temporary, $dir.'/'.$name)) {
            File::delete($temporary);
            throw new RuntimeException('Pengaturan AI gagal disimpan.');
        }
    }
}
