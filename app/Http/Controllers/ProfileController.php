<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = Auth::user();
        // Lazily create a default profile if none exists
        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $user->name,
                'phone' => null,
                'birth_date' => null,
                'address' => null,
                'bio' => null,
                'avatar' => null,
                'total_booking' => 0,
                'favorite_count' => 0,
                'total_spent' => 0,
                'member_status' => 'New Member',
            ]
        );

        return view('profile', compact('profile', 'user'));
    }

    public function update(Request $request)
    {
        $user = \App\Models\User::find(Auth::id());
        $profile = Profile::firstOrCreate(['user_id' => $user->id]);

        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:login,name,' . $user->id,
            'email' => 'required|email|max:100|unique:login,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $profile->avatar = $avatarPath;
        }

        // Update auth user (login table)
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        // Update profile details
        $profile->full_name = $validated['name'];
        $profile->phone = $validated['phone'] ?? null;
        $profile->birth_date = $validated['birth_date'] ?? null;
        $profile->address = $validated['address'] ?? null;
        $profile->bio = $validated['bio'] ?? null;
        $profile->save();

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
