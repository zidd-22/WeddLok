<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\VenueRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VenueRatingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // contoh, biarkan sesuai kebutuhan
    }

    public function store(Request $request, Venue $venue)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login.form')->with('popup', 'login');
        }

        // upsert: one rating per user per venue
        $rating = VenueRating::updateOrCreate(
            [ 'venue_id' => $venue->id, 'user_id' => $userId ],
            [ 'rating' => $data['rating'], 'review' => $data['review'] ?? null ]
        );

        return back()->with('success', 'Terima kasih! Rating Anda telah disimpan.');
    }
}
