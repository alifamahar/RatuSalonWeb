<?php

namespace Tests\Feature;

use App\Models\ModelRambut;
use App\Models\User;
use Database\Seeders\ModelRambutSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VirtualTryOnOpenAiTest extends TestCase
{
    use RefreshDatabase;

    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();
        // Jangan sentuh storage asli (API key / foto) selama pengujian.
        $this->storage = sys_get_temp_dir().'/ratu-tryon-test-'.bin2hex(random_bytes(4));
        File::ensureDirectoryExists($this->storage.'/logs');
        $this->app->useStoragePath($this->storage);
        $this->seed(ModelRambutSeeder::class);
        config(['services.openai.api_key' => 'sk-test-0123456789abcdefghijklmnop']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->storage);
        parent::tearDown();
    }

    private function pngBase64(): string
    {
        $img = imagecreatetruecolor(8, 8);
        ob_start();
        imagepng($img);

        return base64_encode((string) ob_get_clean());
    }

    /** Ganti pengiriman cURL dengan respons palsu; permintaan yang dikirim dicatat di $this->sent. */
    public array $sent = [];

    private function fakeOpenAi(int $status, array $body): void
    {
        $test = $this;
        $this->app->instance(\App\Services\OpenAiTryOn::class, new class($test, $status, $body) extends \App\Services\OpenAiTryOn {
            public function __construct(private $test, private int $status, private array $body) {}

            protected function send(string $json, string $key, string $requestId): array
            {
                $this->test->sent[] = ['payload' => json_decode($json, true), 'key' => $key];

                return ['status' => $this->status, 'body' => json_encode($this->body)];
            }
        });
    }

    private function kirim(User $user)
    {
        return $this->actingAs($user)->from('/virtual-tryon')->post('/virtual-tryon', [
            'hairstyle_id' => ModelRambut::first()->id,
            'foto'         => UploadedFile::fake()->image('wajah.jpg', 640, 800),
            'persetujuan'  => '1',
        ]);
    }

    public function test_tryon_mengirim_satu_permintaan_ke_openai_dan_menampilkan_hasil(): void
    {
        $this->fakeOpenAi(200, ['data' => [['b64_json' => $this->pngBase64()]], 'usage' => ['total_tokens' => 10]]);
        $user = User::factory()->create(['role' => 'user']);
        $model = ModelRambut::first();

        $response = $this->kirim($user);

        $response->assertRedirectContains('/virtual-tryon/hasil/');
        $this->assertCount(1, $this->sent);
        $req = $this->sent[0]['payload'];
        $this->assertSame('sk-test-0123456789abcdefghijklmnop', $this->sent[0]['key']);
        $this->assertSame('gpt-image-2.6-flare', $req['model']);
        $this->assertSame('medium', $req['quality']);
        $this->assertSame(1, $req['n']);
        $this->assertCount(2, $req['images']);
        $this->assertStringStartsWith('data:image/png;base64,', $req['images'][0]['image_url']);
        $this->assertStringContainsString($model->nama_model, $req['prompt']);

        $hasilUrl = $response->headers->get('Location');
        $this->actingAs($user)->get($hasilUrl)
            ->assertOk()->assertSee('Sesudah')->assertSee($model->nama_model);

        // Lanjut ke reservasi: hasil try-on ikut ditampilkan
        $token = basename(parse_url($hasilUrl, PHP_URL_PATH));
        $this->actingAs($user)->get("/reservasi/buat?hairstyle_id={$model->id}&sub=Hair+Cut&tryon={$token}")
            ->assertOk()
            ->assertSee("/virtual-tryon/gambar/{$token}/hasil", false)
            ->assertSee('name="tryon_token"', false);

        // Buat reservasi: hanya foto "sesudah" yang disimpan, bisa dilihat pemilik & admin (stylist)
        $this->seed(\Database\Seeders\ServiceSeeder::class);
        $layanan = \App\Models\Service::first()->name;
        $this->actingAs($user)->post('/reservasi/buat', [
            'service_name' => $layanan, 'date' => now()->addDay()->toDateString(), 'time' => '10:00',
            'hairstyle_id' => $model->id, 'tryon_token' => $token,
        ])->assertRedirect('/reservasi');
        $reservasi = \App\Models\Reservation::latest('id')->first();
        $this->assertNotNull($reservasi->tryonImagePath());
        $this->assertFileEquals($this->storage."/app/tmp/tryon/$token/hasil.png", $reservasi->tryonImagePath());

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get("/admin/reservasi/{$reservasi->id}")
            ->assertOk()->assertSee('Gambaran hasil haircut untuk stylist');
        $this->actingAs($admin)->get("/reservasi/{$reservasi->id}/foto-tryon")->assertOk();
        $lain = User::factory()->create(['role' => 'user']);
        $this->actingAs($lain)->get("/reservasi/{$reservasi->id}/foto-tryon")->assertForbidden();

        // Token yang bukan milik sesi ini tidak ditampilkan
        $this->actingAs($user)->get("/reservasi/buat?hairstyle_id={$model->id}&tryon=".\Illuminate\Support\Str::uuid())
            ->assertOk()->assertDontSee('/virtual-tryon/gambar/', false);
    }

    public function test_error_openai_ditampilkan_dengan_pesan_ramah(): void
    {
        $this->fakeOpenAi(401, ['error' => ['code' => 'invalid_api_key']]);
        $user = User::factory()->create(['role' => 'user']);

        $this->kirim($user)
            ->assertRedirect('/virtual-tryon')
            ->assertSessionHas('tryon_error', 'Layanan AI sedang tidak tersedia. Silakan hubungi pihak salon.');

        // Admin tetap melihat detail teknis
        $admin = User::factory()->create(['role' => 'admin']);
        $this->kirim($admin)
            ->assertSessionHas('tryon_error', 'API key OpenAI tidak valid atau akun belum memiliki akses. (OpenAI 401)');
    }

    public function test_tanpa_api_key_tidak_memanggil_openai(): void
    {
        config(['services.openai.api_key' => '']);
        $this->fakeOpenAi(200, []);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/virtual-tryon')->assertOk()->assertSee('Layanan AI belum siap')->assertDontSee('OpenAI');
        $this->kirim($user)->assertSessionHas('tryon_error');
        $this->assertCount(0, $this->sent);
    }

    public function test_pengaturan_ai_lewat_perintah_dan_halaman_admin_dihapus(): void
    {
        config(['services.openai.api_key' => '']);
        putenv('RATU_API_KEY=sk-proj-abcdefghijklmnopqrstuvwxyz1234');
        $this->artisan('ai:atur', ['--key' => true, '--model' => 'gpt-image-2', '--quality' => 'high'])->assertExitCode(0);
        putenv('RATU_API_KEY');

        $openai = app(\App\Services\OpenAiTryOn::class);
        $this->assertSame('sk-proj-abcdefghijklmnopqrstuvwxyz1234', $openai->apiKey());
        $this->assertSame(['model' => 'gpt-image-2', 'quality' => 'high'], $openai->settings());
        $this->artisan('ai:atur', ['--model' => 'salah'])->assertExitCode(1);
        $this->artisan('ai:atur', ['--hapus' => true])->assertExitCode(0);
        $this->assertFalse($openai->hasApiKey());

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/pengaturan-ai')->assertNotFound();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertDontSee('Pengaturan AI');
    }

    public function test_login_admin_selalu_ke_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'rahasia123']);
        $this->get('/reservasi')->assertRedirect('/login');
        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia123'])->assertRedirect('/admin');
        $this->get('/login')->assertRedirect('/admin');
    }

    public function test_login_pelanggan_mengikuti_tujuan(): void
    {
        $user = User::factory()->create(['role' => 'user', 'password' => 'rahasia123']);
        $this->get('/reservasi/buat')->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])->assertRedirect('/reservasi/buat');
    }
}
