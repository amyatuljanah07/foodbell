<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RevenueSetting extends Model
{
    protected $fillable = [
        'persentase_sekolah',
        'persentase_penjual',
    ];

    protected function casts(): array
    {
        return [
            'persentase_sekolah' => 'decimal:2',
            'persentase_penjual' => 'decimal:2',
        ];
    }

    // Ambil setting aktif (hanya ada 1 row)
    public static function getSetting(): self
    {
        return self::firstOrCreate([], [
            'persentase_sekolah' => 10.00,
            'persentase_penjual' => 90.00,
        ]);
    }
}
