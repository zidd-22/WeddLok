<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'pemesanan'; // menyesuaikan tabel yang sudah ada

    protected $fillable = [
        'venue_id', 'user_id', 'nama', 'email', 'telepon', 'tanggal', 'waktu', 'tamu',
        'paket', 'metode_pembayaran', 'total_harga', 'status'
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
