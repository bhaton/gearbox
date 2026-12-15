<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'rentals';

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'equipment_id',
        'rental_date',
        'due_date',
        'return_date',
        'status',
    ];

    /**
     * Tipe casting atribut.
     */
    protected function casts(): array
    {
        return [
            'rental_date' => 'date',
            'due_date' => 'date',
            'return_date' => 'date',
        ];
    }

    /**
     * Relasi ke penyewa (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke unit peralatan yang disewa (Equipment).
     */
    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class, 'equipment_id');
    }

    /**
     * Durasi sewa dalam hari (minimal 1 hari).
     */
    public function getDurationDaysAttribute(): int
    {
        if (!$this->rental_date || !$this->due_date) {
            return 1;
        }
        return max(1, (int) $this->rental_date->diffInDays($this->due_date) + 1);
    }

    /**
     * Kode booking resmi GEARBOX (GB-0001).
     */
    public function getBookingCodeAttribute(): string
    {
        return 'GB-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Estimasi total biaya sewa.
     */
    public function getTotalCostAttribute(): int
    {
        return $this->duration_days * ($this->equipment?->daily_rate ?? 0);
    }
}
