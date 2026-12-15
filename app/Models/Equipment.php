<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Equipment extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'equipments';

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'category_id',
        'name',
        'brand',
        'daily_rate',
        'image',
        'specifications',
        'stock',
    ];

    /**
     * Tipe casting atribut.
     */
    protected function casts(): array
    {
        return [
            'daily_rate' => 'integer',
            'stock' => 'integer',
        ];
    }

    /**
     * Append accessor ke representasi array / JSON model.
     */
    protected $appends = [
        'image_url',
    ];

    /**
     * Relasi ke Kategori peralatan.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi ke transaksi penyewaan.
     */
    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'equipment_id');
    }

    /**
     * Accessor image_url dengan fallback SVG bertema kamera jika gambar kosong atau tidak ditemukan.
     */
    public function getImageUrlAttribute(): string
    {
        $image = $this->image;

        if (!empty($image)) {
            if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, 'data:')) {
                return $image;
            }

            $cleanPath = ltrim($image, '/');

            if (file_exists(public_path('images/' . $cleanPath))) {
                return '/images/' . $cleanPath;
            }

            if (Storage::disk('public')->exists($image)) {
                return '/storage/' . $cleanPath;
            }
        }

        return self::getDefaultCameraSvg();
    }

    /**
     * Fallback Placeholder SVG bertema kamera (Data URI base64) dengan palet monokrom & aksen biru #2563EB.
     */
    public static function getDefaultCameraSvg(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" width="400" height="300" fill="none">'
            . '<rect width="400" height="300" fill="#F8FAFC"/>'
            . '<rect x="80" y="70" width="240" height="160" rx="14" fill="#111827" stroke="#334155" stroke-width="2"/>'
            . '<path d="M145 70 L160 48 H240 L255 70 Z" fill="#1F2937"/>'
            . '<circle cx="200" cy="150" r="54" fill="#0B0F17" stroke="#2563EB" stroke-width="3"/>'
            . '<circle cx="200" cy="150" r="38" fill="#111827" stroke="#2563EB" stroke-width="1.5" stroke-dasharray="4 2"/>'
            . '<circle cx="200" cy="150" r="22" fill="#2563EB" fill-opacity="0.2"/>'
            . '<circle cx="280" cy="98" r="7" fill="#2563EB"/>'
            . '<rect x="105" y="90" width="30" height="6" rx="3" fill="#475569"/>'
            . '<text x="200" y="265" font-family="system-ui, -apple-system, sans-serif" font-size="12" font-weight="700" fill="#64748B" text-anchor="middle" letter-spacing="3">GEARBOX EQUIPMENT</text>'
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
