<?php

namespace App\Models;

use App\Services\SlotPlanner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'service_name',
        'category',
        'price',
        'date',
        'time',
        'duration_minutes',
        'actual_end_time',
        'hairstyle',
        'hairstyle_id',
        'tryon_image',
        'notes',
        'status',
        'cancel_reason',
        'reschedule_count',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function modelRambut(): BelongsTo
    {
        return $this->belongsTo(ModelRambut::class, 'hairstyle_id');
    }

    /** Path file foto hasil try-on (sesudah) yang disimpan bersama reservasi, atau null. */
    public function tryonImagePath(): ?string
    {
        if (! $this->tryon_image || ! preg_match('/^[A-Za-z0-9-]+\.png$/', $this->tryon_image)) {
            return null;
        }
        $path = storage_path('app/private/reservasi-tryon/'.$this->tryon_image);

        return is_file($path) ? $path : null;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'   => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'done'      => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending'   => 'rs-badge-waiting',
            'confirmed' => 'rs-badge-confirmed',
            'done'      => 'rs-badge-done',
            'cancelled' => 'rs-badge-cancelled',
            default     => 'rs-badge-waiting',
        };
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    /** Durasi efektif dalam menit (menit sampai actual_end_time bila diisi admin). */
    public function effectiveDurationMinutes(): int
    {
        if ($this->actual_end_time) {
            return max(
                SlotPlanner::SLOT_LENGTH,
                SlotPlanner::toMinutes($this->actual_end_time) - SlotPlanner::toMinutes($this->time)
            );
        }

        return (int) ($this->duration_minutes ?: SlotPlanner::SLOT_LENGTH);
    }

    /** Jam estimasi selesai (sesuai durasi layanan). */
    public function estimatedEndTime(): string
    {
        return SlotPlanner::endTime($this->time, (int) ($this->duration_minutes ?: SlotPlanner::SLOT_LENGTH));
    }

    /** Jam selesai sesungguhnya yang dipakai untuk menghitung slot (actual bila ada). */
    public function effectiveEndTime(): string
    {
        return $this->actual_end_time ?: $this->estimatedEndTime();
    }

    /** Label durasi, mis. "1 jam 30 menit". */
    public function durationLabel(): string
    {
        return SlotPlanner::durationLabel((int) ($this->duration_minutes ?: SlotPlanner::SLOT_LENGTH));
    }

    /** Rentang jam layanan, mis. "13:00 – 16:00". */
    public function timeRange(): string
    {
        return $this->time.' – '.$this->estimatedEndTime();
    }
}
