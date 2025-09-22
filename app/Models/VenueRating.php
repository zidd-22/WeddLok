<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenueRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'user_id',
        'rating',
        'review',
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
