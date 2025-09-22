<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'desc' => 'required|string',
            'price' => 'nullable|numeric',
            'img' => 'nullable|image|mimes:jpg,jpeg,png',
            'features' => 'nullable|string',
            'category' => 'required|in:Indoor,Outdoor'
        ]);

        $imgBytes = null;
        if ($request->hasFile('img')) {
            $uploaded = $request->file('img');
            $data['img'] = $uploaded->store('venues', 'public');
            $imgBytes = file_get_contents($uploaded->getRealPath());
        }

        // Simpan fitur sebagai array
        $data['features'] = $data['features'] ? array_map('trim', explode(',', $data['features'])) : [];

        $venue = new Venue();
        $venue->venue_uuid = (string) Str::uuid();
        $venue->nama = $data['name'];
        $venue->lokasi = $data['location'];
        $venue->desc = $data['desc'];
        $venue->img = $data['img'] ?? null;
        $venue->img_blob = $imgBytes ?? null;
        $venue->harga = $data['price'] ?? null;
        $venue->features = $data['features'];
        $venue->category = $data['category'];
        $venue->save();

        // Redirect ke adminpanel agar venue langsung muncul
        return redirect()->route('adminpanel')->with('success', 'Venue berhasil ditambahkan!');
    }

    public function update(Request $request, Venue $venue)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'location' => 'required|string',
            'desc' => 'required|string',
            'price' => 'nullable|numeric',
            'img' => 'nullable|image|mimes:jpg,jpeg,png',
            'features' => 'nullable|string',
            'category' => 'required|in:Indoor,Outdoor'
        ]);

        // Handle image upload
        if ($request->hasFile('img')) {
            $uploaded = $request->file('img');
            $newPath = $uploaded->store('venues', 'public');
            // delete old image if exists
            if ($venue->img) {
                Storage::disk('public')->delete($venue->img);
            }
            $venue->img = $newPath;
            $venue->img_blob = file_get_contents($uploaded->getRealPath());
        }

        // Normalize features to array
        $featuresArray = isset($data['features']) && $data['features'] !== null && $data['features'] !== ''
            ? array_map('trim', explode(',', $data['features']))
            : [];

        // Map fields
        $venue->nama = $data['name'];
        $venue->lokasi = $data['location'];
        $venue->desc = $data['desc'];
        $venue->harga = $data['price'] ?? null;
        $venue->features = $featuresArray;
        $venue->category = $data['category'];
        $venue->save();

        return redirect()->route('adminpanel')->with('success', 'Venue berhasil diperbarui.');
    }

    public function destroy(Venue $venue)
    {
        // Delete image file if present
        if ($venue->img) {
            Storage::disk('public')->delete($venue->img);
        }
        $venue->delete();

        return redirect()->route('adminpanel')->with('success', 'Venue berhasil dihapus.');
    }
}
