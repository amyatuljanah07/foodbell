<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Canteen extends Model
{
    protected $fillable = [
        'nama_kantin',
        'lokasi',
        'status',
    ];

    public function admins(): HasMany
    {
        return $this->hasMany(User::class, 'canteen_id')->where('role', 'admin');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    // Total pendapatan kantin ini
    public function totalPendapatan(?string $tanggal = null, ?string $bulan = null): float
    {
        $query = $this->orders()->where('status', 'Selesai');

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        } elseif ($bulan) {
            $query->whereYear('tanggal', substr($bulan, 0, 4))
                  ->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        return (float) $query->sum('total_harga');
    }

    // Total pesanan kantin ini
    public function totalPesanan(?string $tanggal = null): int
    {
        $query = $this->orders();
        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }
        return $query->count();
    }
}
