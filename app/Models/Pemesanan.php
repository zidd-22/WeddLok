<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'venue_id',
        'nama',
        'telepon',
        'email',
        'tanggal_acara',
        'waktu_acara',
        'jumlah_tamu',
        'ktp',
        'paket',
        'metode_pembayaran',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
        'waktu_acara' => 'datetime:H:i',
        'total_harga' => 'decimal:2',
    ];

    public function venue()
    {
        return $this->belongsTo(\App\Models\Venue::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
