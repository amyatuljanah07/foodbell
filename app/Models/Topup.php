<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jumlah',
        'metode',
        'status',
        'payment_id',
        'payment_url',
        'expired_at',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'expired_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}