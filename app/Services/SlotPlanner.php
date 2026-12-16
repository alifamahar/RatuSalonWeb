<?php

namespace App\Services;

use App\Models\Reservation;

/**
 * Pengaturan slot jadwal salon yang sadar durasi layanan.
 *
 * Slot operasional dibagi menjadi beberapa "blok kerja" (dipisah jam istirahat):
 *   - Pagi  : 09:00 – 11:30
 *   - Siang : 13:00 – 16:30
 *   - Malam : 19:00 – 20:30
 *
 * Sebuah layanan menempati beberapa slot 30 menit berurutan sesuai durasinya,
 * dan tidak boleh melewati jam istirahat atau jam tutup. Tiap slot punya kapasitas
 * sejumlah stylist (CAPACITY); slot dianggap penuh bila kapasitasnya habis.
 */
class SlotPlanner
{
    /** Jumlah stylist / kapasitas paralel per slot. */
    public const CAPACITY = 3;

    /** Panjang satu slot dalam menit. */
    public const SLOT_LENGTH = 30;

    /** Daftar jam mulai slot operasional. */
    public const SLOTS = [
        '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
        '15:00', '15:30', '16:00', '16:30', '17:00', '17:30',
        '18:00', '18:30', '19:00', '19:30', '20:00', '20:30',
    ];

    public static function toMinutes(string $hhmm): int
    {
        [$h, $m] = array_map('intval', explode(':', $hhmm));

        return $h * 60 + $m;
    }

    /** Berapa slot 30 menit yang dibutuhkan durasi ini (minimal 1). */
    public static function slotsNeeded(int $minutes): int
    {
        return max(1, (int) ceil($minutes / self::SLOT_LENGTH));
    }

    /**
     * Jam-jam slot yang ditempati sebuah layanan yang mulai pukul $startTime
     * selama $durationMinutes. Harus berurutan dalam satu blok kerja.
     *
     * @return string[] daftar jam berurutan, atau [] bila tidak muat (lewat istirahat/tutup)
     */
    public static function occupiedSlots(string $startTime, int $durationMinutes): array
    {
        $need = self::slotsNeeded($durationMinutes);
        $i = array_search($startTime, self::SLOTS, true);
        if ($i === false) {
            return [];
        }

        $result = [self::SLOTS[$i]];
        for ($k = 1; $k < $need; $k++) {
            $prev = self::SLOTS[$i + $k - 1] ?? null;
            $curr = self::SLOTS[$i + $k] ?? null;
            // Slot berikutnya harus ada dan tepat 30 menit setelah slot sebelumnya
            // (kalau tidak, berarti melewati jam istirahat atau jam tutup).
            if ($prev === null || $curr === null
                || self::toMinutes($curr) - self::toMinutes($prev) !== self::SLOT_LENGTH) {
                return [];
            }
            $result[] = $curr;
        }

        return $result;
    }

    /** Jam estimasi selesai (jam mulai + durasi), format "HH:MM". */
    public static function endTime(string $startTime, int $durationMinutes): string
    {
        $end = self::toMinutes($startTime) + max(self::SLOT_LENGTH, $durationMinutes);

        return sprintf('%02d:%02d', intdiv($end, 60), $end % 60);
    }

    /** Slot yang benar-benar ditempati sebuah reservasi (pakai actual_end_time bila ada). */
    public static function reservationSlots(Reservation $reservation): array
    {
        if ($reservation->actual_end_time) {
            $start = self::toMinutes($reservation->time);
            $end   = self::toMinutes($reservation->actual_end_time);
            $slots = [];
            foreach (self::SLOTS as $s) {
                $mn = self::toMinutes($s);
                if ($mn >= $start && $mn < $end) {
                    $slots[] = $s;
                }
            }

            return $slots;
        }

        return self::occupiedSlots($reservation->time, (int) ($reservation->duration_minutes ?: self::SLOT_LENGTH));
    }

    /**
     * Berapa reservasi aktif yang menempati tiap slot pada satu tanggal.
     *
     * @return array<string,int> jam => jumlah reservasi
     */
    public static function occupancy(string $date, ?int $exceptId = null): array
    {
        $counts = array_fill_keys(self::SLOTS, 0);

        $reservations = Reservation::whereDate('date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'done'])
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->get(['id', 'time', 'duration_minutes', 'actual_end_time', 'status']);

        foreach ($reservations as $r) {
            foreach (self::reservationSlots($r) as $s) {
                if (isset($counts[$s])) {
                    $counts[$s]++;
                }
            }
        }

        return $counts;
    }

    /**
     * Jam mulai mana saja yang masih bisa dipilih untuk layanan berdurasi tertentu.
     * Valid bila layanan muat dalam blok kerja DAN semua slot yang ditempati
     * masih di bawah kapasitas.
     *
     * - available : jam yang bisa dipilih sebagai jam mulai
     * - full      : jam yang tidak bisa jadi jam mulai (penuh ATAU tidak cukup slot)
     * - occupied  : jam yang benar-benar penuh (kapasitas stylist habis)
     *
     * @return array{available: string[], full: string[], occupied: string[]}
     */
    public static function startAvailability(string $date, int $durationMinutes, ?int $exceptId = null): array
    {
        $occ = self::occupancy($date, $exceptId);
        $available = [];
        $full = [];
        $occupied = [];

        foreach (self::SLOTS as $start) {
            if (($occ[$start] ?? 0) >= self::CAPACITY) {
                $occupied[] = $start;
            }

            $slots = self::occupiedSlots($start, $durationMinutes);
            $muat = $slots !== [];
            $cukup = $muat;
            if ($muat) {
                foreach ($slots as $s) {
                    if (($occ[$s] ?? 0) >= self::CAPACITY) {
                        $cukup = false;
                        break;
                    }
                }
            }
            if ($cukup) {
                $available[] = $start;
            } else {
                $full[] = $start;
            }
        }

        return ['available' => $available, 'full' => $full, 'occupied' => $occupied];
    }

    public static function isBookable(string $date, string $startTime, int $durationMinutes, ?int $exceptId = null): bool
    {
        return in_array(
            $startTime,
            self::startAvailability($date, $durationMinutes, $exceptId)['available'],
            true
        );
    }

    /** Durasi dalam kata: "30 menit", "1 jam", "1 jam 30 menit". */
    public static function durationLabel(int $minutes): string
    {
        $minutes = max(self::SLOT_LENGTH, $minutes);
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        $parts = [];
        if ($h > 0) {
            $parts[] = $h.' jam';
        }
        if ($m > 0) {
            $parts[] = $m.' menit';
        }

        return implode(' ', $parts);
    }
}
