<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nis_nip',
        'role',
        'tipe_user',
        'saldo',
        'password',
        'foto',
        'canteen_id',

    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'saldo' => 'decimal:2',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

     // Helper untuk mendapatkan URL foto
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        return asset('images/default-avatar.png');
    }

    // Helper untuk mendapatkan inisial nama
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return $initials;
    }


    /**
     * Deteksi tipe user berdasarkan format NIS/NIP.
     * Dianggap GURU jika:
     *   - Diawali "NIP" (case-insensitive), contoh: NIP001
     *   - Atau 18 digit (setelah strip spasi), contoh: 19850715 201001 2 004
     */
    public function detectTipeUser(): string
    {
        $clean = preg_replace('/\s+/', '', $this->nis_nip);
        if (preg_match('/^NIP/i', $this->nis_nip) || preg_match('/^\d{18}$/', $clean)) {
            return 'guru';
        }
        return 'siswa';
    }

    public function isSiswa(): bool
    {
        return $this->tipe_user === 'siswa';
    }

    public function isGuru(): bool
    {
        return $this->tipe_user === 'guru';
    }

    public function getTipeUserLabelAttribute(): string
    {
        return match($this->tipe_user) {
            'siswa' => '🎒 Siswa',
            'guru'  => '👨‍🏫 Guru',
            default => '👤 User',
        };
    }

}
