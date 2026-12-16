<?php

use App\Services\OpenAiTryOn;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tryon:rekap', function () {
    $path = storage_path('logs/tryon.log');
    $rows = collect(File::exists($path) ? file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [])
        ->map(fn ($line) => json_decode($line, true))
        ->filter();

    if ($rows->isEmpty()) {
        $this->warn('Belum ada percobaan virtual try-on yang tercatat.');
        return;
    }

    $berhasil = $rows->where('status', 'berhasil');
    $this->info('Rekap waktu proses virtual try-on (sumber: storage/logs/tryon.log)');
    $this->table(['Jumlah percobaan', 'Berhasil', 'Gagal'], [[
        $rows->count(), $berhasil->count(), $rows->count() - $berhasil->count(),
    ]]);

    if ($berhasil->isEmpty()) {
        $this->warn('Belum ada percobaan yang berhasil, statistik durasi tidak dihitung.');
        return;
    }

    $stat = fn ($items) => [
        $items->count(),
        number_format($items->min('durasi_ms')) . ' ms',
        number_format($items->max('durasi_ms')) . ' ms',
        number_format($items->avg('durasi_ms'), 0) . ' ms',
    ];

    $this->line('Durasi percobaan yang berhasil:');
    $this->table(['Model rambut', 'n', 'Min', 'Maks', 'Rata-rata'], [
        ...$berhasil->groupBy('model_rambut')->map(fn ($items, $model) => [$model, ...$stat($items)])->values(),
        ['SEMUA', ...$stat($berhasil)],
    ]);
})->purpose('Rekap jumlah dan durasi proses virtual try-on');

// Dipakai oleh ATUR_API_AI.bat. API key dibaca dari variabel lingkungan RATU_API_KEY.
Artisan::command('ai:atur {--status} {--key} {--hapus} {--model=} {--quality=}', function (OpenAiTryOn $openai) {
    try {
        if ($this->option('key')) {
            $openai->saveApiKey((string) preg_replace('/[\x00-\x1F\x7F]/', '', trim((string) getenv('RATU_API_KEY'))));
            $this->info('API key tersimpan.');
        }
        if ($this->option('hapus')) {
            $openai->forgetApiKey();
            $this->info('API key yang tersimpan sudah dihapus.');
        }
        if ($this->option('model') || $this->option('quality')) {
            $kini = $openai->settings();
            $openai->saveSettings($this->option('model') ?: $kini['model'], $this->option('quality') ?: $kini['quality']);
            $this->info('Model dan kualitas tersimpan.');
        }
    } catch (RuntimeException $e) {
        $this->error($e->getMessage());

        return 1;
    }

    $kini = $openai->settings();
    $this->line('API key  : '.match ($openai->apiKeySource()) {
        'pengaturan' => 'sudah diisi',
        'env' => 'sudah diisi (file .env)',
        default => 'BELUM DIISI',
    });
    $this->line('Model    : '.$kini['model']);
    $this->line('Kualitas : '.$kini['quality']);
    $this->line('Pilihan model: '.implode(', ', OpenAiTryOn::MODELS));

    return 0;
})->purpose('Atur API key, model, dan kualitas AI');

Artisan::command('tryon:bersihkan', function () {
    $root = storage_path('app/tmp/tryon');
    $batas = now()->subMinutes(30)->getTimestamp();
    $dihapus = 0;

    foreach (File::isDirectory($root) ? File::directories($root) : [] as $dir) {
        if (File::lastModified($dir) < $batas) {
            File::deleteDirectory($dir);
            $dihapus++;
        }
    }

    $this->info("Folder try-on lebih dari 30 menit yang dihapus: {$dihapus}");
})->purpose('Hapus foto & hasil try-on sementara yang berumur lebih dari 30 menit');

Schedule::command('tryon:bersihkan')->everyFiveMinutes();
