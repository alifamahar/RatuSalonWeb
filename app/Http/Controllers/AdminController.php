<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\SlotPlanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Reservation::with('user')->orderByDesc('created_at');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $reservations = $query->get();

        $stats = [
            'today'     => Reservation::whereDate('date', today())->count(),
            'pending'   => Reservation::where('status', 'pending')->count(),
            'confirmed' => Reservation::where('status', 'confirmed')->count(),
            'done'      => Reservation::where('status', 'done')->count(),
        ];

        return view('admin.dashboard', [
            'reservations' => $reservations,
            'stats'        => $stats,
            'filterStatus' => $request->status,
            'filterDate'   => $request->date,
        ]);
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('user');
        return view('admin.reservation-detail', compact('reservation'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status'        => ['required', 'in:confirmed,cancelled,done'],
            'cancel_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $reservation->update([
            'status'        => $data['status'],
            'cancel_reason' => $data['status'] === 'cancelled' ? ($data['cancel_reason'] ?? null) : $reservation->cancel_reason,
        ]);

        $msg = match ($data['status']) {
            'confirmed' => 'Reservasi dikonfirmasi!',
            'cancelled' => 'Reservasi ditolak.',
            'done'      => 'Reservasi ditandai selesai!',
        };

        return redirect()->route('admin.dashboard')->with('toast', $msg);
    }

    /**
     * Tandai layanan selesai LEBIH AWAL dari estimasi. Admin memilih jam layanan
     * benar-benar selesai; slot setelah jam itu dibuka kembali untuk reservasi lain.
     */
    public function finishEarly(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'actual_end_time' => ['required', 'string', Rule::in(SlotPlanner::SLOTS)],
        ], [], ['actual_end_time' => 'jam selesai']);

        $start  = SlotPlanner::toMinutes($reservation->time);
        $end    = SlotPlanner::toMinutes($data['actual_end_time']);
        $estEnd = SlotPlanner::toMinutes($reservation->estimatedEndTime());

        if ($end <= $start || $end >= $estEnd) {
            throw ValidationException::withMessages([
                'actual_end_time' => 'Jam selesai harus setelah jam mulai (' . $reservation->time .
                    ') dan sebelum estimasi selesai (' . $reservation->estimatedEndTime() . ').',
            ]);
        }

        $reservation->update([
            'actual_end_time' => $data['actual_end_time'],
            'status'          => 'done',
        ]);

        return redirect()->route('admin.reservation.detail', $reservation)
            ->with('toast', 'Layanan ditandai selesai lebih awal. Slot mulai ' . $data['actual_end_time'] . ' dibuka kembali.');
    }

    public function account()
    {
        return view('admin.manage-account', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update($data);

        return back()->with('toast', 'Profil admin berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password saat ini salah.',
            ]);
        }

        $user->update(['password' => $data['password']]);

        return back()->with('toast', 'Password berhasil diubah!');
    }
}
