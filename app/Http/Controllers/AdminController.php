<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\Pemesanan;
use App\Models\User;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Fetch data for tabs
        $venues = Venue::latest()->get();

        // Booking stats
        $total = Pemesanan::count();
        $pending = Pemesanan::where('status', 'pending')->count();
        // Support either 'confirmed' or 'dikonfirmasi' naming
        $confirmed = Pemesanan::whereIn('status', ['confirmed', 'dikonfirmasi'])->count();
        // Support either 'completed' or 'selesai' naming
        $completed = Pemesanan::whereIn('status', ['completed', 'selesai'])->count();
        $revenue = (float) Pemesanan::sum('total_harga');

        $bookingStats = compact('total', 'pending', 'confirmed', 'completed', 'revenue');

        // Recent bookings for list (exclude completed bookings)
        $bookings = Pemesanan::with(['venue', 'user'])
            ->whereNotIn('status', ['completed', 'selesai'])
            ->latest()
            ->take(10)
            ->get();

        // User management data - only show regular users, not admins
        $users = User::where('role', '!=', 'admin')->with('profile')->orderBy('created_at', 'desc')->get();
        $totalUsers = User::where('role', '!=', 'admin')->count();
        // Active users: users who logged in within the last 30 days
        $activeUsers = User::where('role', '!=', 'admin')->where('last_login_at', '>', now()->subDays(30))->count();

        return view('adminpanel', compact('venues', 'bookingStats', 'bookings', 'users', 'totalUsers', 'activeUsers'));
    }

    // Pastikan route /adminpanel memanggil method ini
    public function adminpanel()
    {
        $venues = Venue::all();
        $users = User::where('role', '!=', 'admin')->with('profile')->orderBy('created_at', 'desc')->get();
        $totalUsers = User::where('role', '!=', 'admin')->count();
        // Active users: users who logged in within the last 30 days
        $activeUsers = User::where('role', '!=', 'admin')->where('last_login_at', '>', now()->subDays(30))->count();

        // Booking stats
        $total = Pemesanan::count();
        $pending = Pemesanan::where('status', 'pending')->count();
        $confirmed = Pemesanan::whereIn('status', ['confirmed', 'dikonfirmasi'])->count();
        $completed = Pemesanan::whereIn('status', ['completed', 'selesai'])->count();
        $revenue = (float) Pemesanan::sum('total_harga');

        $bookingStats = compact('total', 'pending', 'confirmed', 'completed', 'revenue');

        // Active bookings for list (exclude completed bookings)
        $bookings = Pemesanan::with(['venue', 'user'])
            ->whereNotIn('status', ['completed', 'selesai'])
            ->latest()
            ->take(10)
            ->get();

        return view('adminpanel', compact('venues', 'users', 'totalUsers', 'activeUsers', 'bookingStats', 'bookings'));
    }

    // Jika Anda sudah punya index() yang melakukan hal yang sama,
    // Anda bisa menghapus salah satu atau biarkan keduanya memanggil fungsi bersama.

    public function confirmBooking(Pemesanan $pemesanan)
    {
        try {
            // Update status to confirmed
            $pemesanan->update(['status' => 'dikonfirmasi']);

            return redirect()->back()->with('success', 'Booking #' . $pemesanan->id . ' berhasil dikonfirmasi.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengkonfirmasi booking. Silakan coba lagi.');
        }
    }

    public function cancelBooking(Pemesanan $pemesanan)
    {
        try {
            // Update status to cancelled
            $pemesanan->update(['status' => 'dibatalkan']);

            return redirect()->back()->with('success', 'Booking #' . $pemesanan->id . ' berhasil dibatalkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan booking. Silakan coba lagi.');
        }
    }

    public function completeBooking(Pemesanan $pemesanan)
    {
        try {
            // Update status to completed and effectively remove from active list
            $pemesanan->update(['status' => 'selesai']);

            return redirect()->back()->with('success', 'Booking #' . $pemesanan->id . ' telah diselesaikan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyelesaikan booking. Silakan coba lagi.');
        }
    }
}
