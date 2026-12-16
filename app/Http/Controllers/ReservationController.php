<?php

namespace App\Http\Controllers;

use App\Models\ModelRambut;
use App\Models\Reservation;
use App\Models\Service;
use App\Services\SlotPlanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    /** Slot waktu operasional salon */
    private array $slots = SlotPlanner::SLOTS;

    public function index()
    {
        $reservations = Reservation::where('user_id', auth()->id())
            ->orderByDesc('date')
            ->get();

        $active  = $reservations->filter(fn ($r) => $r->isActive());
        $history = $reservations->filter(fn ($r) => ! $r->isActive());

        return view('user.reservations', compact('active', 'history'));
    }

    public function create(Request $request)
    {
        // Layanan dikelompokkan per subkategori untuk dropdown
        $grouped = Service::orderBy('id')->get()->groupBy('subcategory');

        // Hasil virtual try-on milik sesi ini (jika datang dari halaman hasil dan foto belum terhapus)
        $tryonToken = (string) old('tryon_token', $request->query('tryon', ''));
        if (! Str::isUuid($tryonToken)
            || ! $request->session()->has("tryon.$tryonToken")
            || ! is_file(storage_path("app/tmp/tryon/$tryonToken/hasil.png"))) {
            $tryonToken = null;
        }

        return view('user.create-reservation', [
            'tryonToken'   => $tryonToken,
            'grouped'      => $grouped,
            'slots'        => $this->slots,
            'durasiMap'    => Service::pluck('duration_minutes', 'name'),
            'selectedSub'  => $request->query('sub'),
            'selectedName' => $request->query('service'),
            'modelRambut'  => ModelRambut::find(old('hairstyle_id', $request->query('hairstyle_id'))),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_name' => ['required', 'string'],
            'date'         => ['required', 'date', 'after_or_equal:today'],
            'time'         => ['required', 'string'],
            'hairstyle_id' => ['nullable', 'exists:hairstyles,id'],
            'tryon_token'  => ['nullable', 'uuid'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ], [], [
            'service_name' => 'layanan',
            'date'         => 'tanggal',
            'time'         => 'waktu',
        ]);

        $service = Service::where('name', $data['service_name'])->first();
        $durasi  = (int) ($service?->duration_minutes ?: SlotPlanner::SLOT_LENGTH);

        if (! SlotPlanner::isBookable($data['date'], $data['time'], $durasi)) {
            throw ValidationException::withMessages([
                'time' => 'Maaf, slot ' . $data['time'] . ' tidak cukup untuk layanan ini (durasi ' . SlotPlanner::durationLabel($durasi) . '). Silakan pilih waktu lain.',
            ]);
        }

        $modelRambut = ModelRambut::find($data['hairstyle_id'] ?? null);

        // Simpan foto "sesudah" try-on milik sesi ini bersama reservasi, agar bisa dilihat stylist.
        $tryonImage = null;
        $token = $data['tryon_token'] ?? null;
        $hasil = $token ? storage_path("app/tmp/tryon/$token/hasil.png") : null;
        if ($token && $modelRambut && $request->session()->has("tryon.$token") && is_file($hasil)) {
            $dir = storage_path('app/private/reservasi-tryon');
            File::ensureDirectoryExists($dir);
            $tryonImage = Str::uuid().'.png';
            File::copy($hasil, "$dir/$tryonImage");
        }

        Reservation::create([
            'tryon_image'      => $tryonImage,
            'user_id'          => auth()->id(),
            'code'             => $this->generateCode(),
            'service_name'     => $data['service_name'],
            'category'         => $service?->category,
            'price'            => $service?->price,
            'date'             => $data['date'],
            'time'             => $data['time'],
            'duration_minutes' => $durasi,
            'hairstyle'        => $modelRambut?->nama_model,
            'hairstyle_id' => $modelRambut?->id,
            'notes'        => $data['notes'] ?? null,
            'status'       => 'pending',
        ]);

        return redirect()->route('reservations')
            ->with('toast', 'Reservasi berhasil dibuat!');
    }

    /** Foto hasil try-on reservasi: hanya pemilik reservasi atau admin/stylist. */
    public function tryonImage(Reservation $reservation)
    {
        abort_unless(auth()->id() === $reservation->user_id || auth()->user()->isAdmin(), 403);
        $path = $reservation->tryonImagePath();
        abort_unless($path, 404);

        return response()->file($path, ['Content-Type' => 'image/png', 'Cache-Control' => 'private, max-age=3600']);
    }

    public function show(Reservation $reservation)
    {
        $this->authorizeOwner($reservation);
        return view('user.reservation-detail', compact('reservation'));
    }

    public function editSchedule(Reservation $reservation)
    {
        $this->authorizeOwner($reservation);

        if (! $reservation->isActive()) {
            return redirect()->route('reservation.detail', $reservation)
                ->with('toast', 'Reservasi ini tidak bisa diubah.');
        }

        return view('user.change-schedule', [
            'reservation' => $reservation,
            'slots'       => $this->slots,
            'durasi'      => (int) ($reservation->duration_minutes ?: SlotPlanner::SLOT_LENGTH),
        ]);
    }

    public function updateSchedule(Request $request, Reservation $reservation)
    {
        $this->authorizeOwner($reservation);

        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'string'],
        ], [], [
            'date' => 'tanggal',
            'time' => 'waktu',
        ]);

        $durasi = (int) ($reservation->duration_minutes ?: SlotPlanner::SLOT_LENGTH);

        if (! SlotPlanner::isBookable($data['date'], $data['time'], $durasi, $reservation->id)) {
            throw ValidationException::withMessages([
                'time' => 'Maaf, slot ' . $data['time'] . ' tidak cukup untuk layanan ini (durasi ' . SlotPlanner::durationLabel($durasi) . '). Silakan pilih waktu lain.',
            ]);
        }

        $reservation->update([
            'date'             => $data['date'],
            'time'             => $data['time'],
            'actual_end_time'  => null,
            'status'           => 'pending',
            'reschedule_count' => $reservation->reschedule_count + 1,
        ]);

        return redirect()->route('reservation.detail', $reservation)
            ->with('toast', 'Jadwal berhasil diubah!');
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        $this->authorizeOwner($reservation);

        $data = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $reservation->update([
            'status'        => 'cancelled',
            'cancel_reason' => $data['cancel_reason'] ?? null,
        ]);

        return redirect()->route('reservations')
            ->with('toast', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Dipanggil via AJAX: untuk tanggal + durasi layanan tertentu, kembalikan jam mulai
     * mana yang masih bisa dipilih (available) dan mana yang tidak (full — penuh atau
     * tidak cukup slot berurutan untuk menampung durasi layanan).
     */
    public function availableSlots(Request $request)
    {
        $date     = $request->query('date');
        $except    = $request->query('except');
        $duration = (int) $request->query('duration', SlotPlanner::SLOT_LENGTH);

        if (! $date) {
            return response()->json(['available' => [], 'full' => []]);
        }

        $avail = SlotPlanner::startAvailability($date, $duration, $except ? (int) $except : null);

        // "taken" dipertahankan untuk kompatibilitas: sama dengan daftar slot penuh.
        return response()->json($avail + ['taken' => $avail['full']]);
    }

    private function authorizeOwner(Reservation $reservation): void
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
    }

    private function generateCode(): string
    {
        do {
            $code = 'RSB-' . date('Y') . '-' . strtoupper(Str::random(5));
        } while (Reservation::where('code', $code)->exists());

        return $code;
    }
}
