<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lokasi',
        'desc',
        'img',
        'img_blob',
        'features',
        'harga',
        'category',
        'venue_uuid',
    ];

    protected $casts = [
        'features' => 'array',
        'harga' => 'decimal:2',
    ];

    public function pemesanans()
    {
        return $this->hasMany(\App\Models\Pemesanan::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(\App\Models\VenueRating::class);
    }

    public function averageRating(): ?float
    {
        // use eager loaded relation if available
        $relation = $this->getRelationValue('ratings');
        $ratings = $relation ? $relation : $this->ratings()->get();
        if (!$ratings || $ratings->count() === 0) {
            return null;
        }
        return round($ratings->avg('rating'), 1);
    }
}
