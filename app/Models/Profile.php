<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'birth_date',
        'address',
        'bio',
        'avatar',
        'total_booking',
        'total_spent',
        'favorite_count',
        'member_status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'total_booking' => 'integer',
        'favorite_count' => 'integer',
        'total_spent' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=eb2323&color=fff&size=80';
    }
}
