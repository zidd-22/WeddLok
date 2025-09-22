<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PemesananController extends Controller
{
    public function availability(Request $request)
    {
        $validated = $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'tanggal' => 'nullable|date',
        ]);

        if ($request->filled('tanggal')) {
            $exists = Pemesanan::where('venue_id', $validated['venue_id'])
                ->whereDate('tanggal_acara', $validated['tanggal'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'available' => false,
                    'message' => 'Tanggal sudah di booking, mohon pilih tanggal lain',
                ]);
            }

            return response()->json([
                'available' => true,
                'message' => 'Tanggal ini tersedia untuk di booking',
            ]);
        } else {
            // Return list of booked dates for the venue
            $bookedDates = Pemesanan::where('venue_id', $validated['venue_id'])
                ->where('status', '!=', 'cancelled') // assuming cancelled are not booked
                ->pluck('tanggal_acara')
                ->map(function ($date) {
                    return $date->format('Y-m-d');
                })
                ->toArray();

            return response()->json([
                'booked_dates' => $bookedDates,
            ]);
        }
    }

    public function preConfirm(Request $request)
    {
        $data = $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'nama' => 'required|string',
            'telepon' => 'required|string',
            'email' => 'required|email',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'tamu' => 'required|integer|min:1',
            'ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'paket' => 'required|string|in:Regular,Standard,Premium',
            'metode_pembayaran' => 'required|string',
            'total_harga' => 'required|numeric|min:0',
        ]);

        // Check date availability server-side
        $exists = Pemesanan::where('venue_id', $data['venue_id'])
            ->whereDate('tanggal_acara', $data['tanggal'])
            ->exists();
        if ($exists) {
            return back()->withErrors(['tanggal' => 'Tanggal sudah di booking, mohon pilih tanggal lain'])->withInput();
        }

        // Store uploaded KTP temporarily by moving it to storage and keeping path in session
        if ($request->hasFile('ktp')) {
            $data['ktp'] = $request->file('ktp')->store('ktp', 'public');
        }

        // Put into session for confirmation step
        $request->session()->put('booking_draft', $data);

        // If AJAX request, respond with JSON success for popup flow; otherwise, go to confirm page
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true]);
        }
        return redirect()->route('pemesanan.confirm');
    }

    public function confirm(Request $request)
    {
        $draft = $request->session()->get('booking_draft');
        if (!$draft) {
            return redirect()->route('pemesanan');
        }
        return view('pemesanan_confirm', ['draft' => $draft]);
    }

    public function store(Request $request)
    {
        // Prefer session draft if present
        $draft = $request->session()->get('booking_draft');
        if ($draft) {
            $data = $request->validate([
                'metode_pembayaran' => 'required|string|in:BCA,Mandiri,BNI,BRI',
            ]);
            $draft['metode_pembayaran'] = $data['metode_pembayaran'];
        } else {
            // Fallback: single-step submission
            $draft = $request->validate([
                'venue_id' => 'required|exists:venues,id',
                'nama' => 'required|string',
                'telepon' => 'required|string',
                'email' => 'required|email',
                'tanggal' => 'required|date',
                'waktu' => 'required',
                'tamu' => 'required|integer|min:1',
                'ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
                'paket' => 'required|string|in:Regular,Standard,Premium',
                'metode_pembayaran' => 'required|string',
                'total_harga' => 'required|numeric|min:0',
            ]);
            if ($request->hasFile('ktp')) {
                $draft['ktp'] = $request->file('ktp')->store('ktp', 'public');
            }
        }

        // Enforce uniqueness again to avoid race condition
        $exists = Pemesanan::where('venue_id', $draft['venue_id'])
            ->whereDate('tanggal_acara', $draft['tanggal'])
            ->exists();
        if ($exists) {
            return redirect()->route('pemesanan')->withErrors(['tanggal' => 'Tanggal sudah di booking, mohon pilih tanggal lain']);
        }

        // Map payment method to database value
        $paymentMap = [
            'bri' => 'BRI',
            'bca' => 'BCA',
            'mandiri' => 'Mandiri',
            'bni' => 'BNI',
            'syariah' => 'BRI',
            'dana' => 'Dana',
            'gopay' => 'Gopay',
            'shopeepay' => 'Shopee Pay',
            'qris' => 'QRIS'
        ];
        $draft['metode_pembayaran'] = $paymentMap[$draft['metode_pembayaran']] ?? $draft['metode_pembayaran'];

        $pemesanan = new Pemesanan();
        $pemesanan->user_id = Auth::id();
        $pemesanan->venue_id = $draft['venue_id'];
        $pemesanan->nama = $draft['nama'];
        $pemesanan->telepon = $draft['telepon'];
        $pemesanan->email = $draft['email'];
        $pemesanan->tanggal_acara = $draft['tanggal'];
        $pemesanan->waktu_acara = $draft['waktu'];
        $pemesanan->jumlah_tamu = $draft['tamu'];
        $pemesanan->ktp = $draft['ktp'] ?? null;
        $pemesanan->paket = $draft['paket'];
        $pemesanan->metode_pembayaran = $draft['metode_pembayaran'];
        $pemesanan->total_harga = $draft['total_harga'];
        $pemesanan->status = 'pending';
        $pemesanan->save();

        // Clear draft
        $request->session()->forget('booking_draft');

        // If AJAX request, return JSON; otherwise, redirect
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'booking_id' => $pemesanan->id,
                'message' => 'Pemesanan berhasil disimpan!'
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Pemesanan berhasil disimpan!');
    }

    public function history(Request $request)
    {
        $user = Auth::user();

        // Get user's bookings with venue relationship
        $query = Pemesanan::with('venue')
            ->where('user_id', $user->id);

        // Apply filters
        $filters = [
            'q' => $request->get('q', ''),
            'status' => $request->get('status', 'all'),
            'sort' => $request->get('sort', 'terbaru')
        ];

        if (!empty($filters['q'])) {
            $query->whereHas('venue', function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['q'] . '%')
                  ->orWhere('lokasi', 'like', '%' . $filters['q'] . '%');
            });
        }

        if ($filters['status'] !== 'all') {
            $statusMap = [
                'dikonfirmasi' => ['confirmed', 'dikonfirmasi'],
                'menunggu' => ['pending'],
                'dibatalkan' => ['cancelled', 'dibatalkan'],
                'selesai' => ['completed', 'selesai']
            ];
            if (isset($statusMap[$filters['status']])) {
                $query->whereIn('status', $statusMap[$filters['status']]);
            }
        }

        // Apply sorting
        if ($filters['sort'] === 'terlama') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $bookings = $query->get();

        // Calculate statistics for display
        $total = $bookings->count();
        $counts = [
            'dikonfirmasi' => $bookings->whereIn('status', ['confirmed', 'dikonfirmasi'])->count(),
            'menunggu' => $bookings->where('status', 'pending')->count(),
            'dibatalkan' => $bookings->whereIn('status', ['cancelled', 'dibatalkan'])->count(),
            'selesai' => $bookings->whereIn('status', ['completed', 'selesai'])->count(),
        ];

        return view('riwayatbooking', compact('bookings', 'total', 'counts', 'filters'));
    }
}
