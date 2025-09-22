<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\VenueRatingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingDetailController;
use App\Http\Controllers\ProfileController;
use App\Models\Pemesanan;
use App\Models\Venue;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $venues = Venue::with('ratings')->get();
    return view('dashboard', compact('venues'));
})->name('dashboard');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::match(['get', 'post'], '/transaksi', [AuthController::class, 'showTransactions'])->name('transactions');
Route::get('/adminpanel', [AdminController::class, 'index'])->name('adminpanel')->middleware('auth');
// Aksi admin terhadap booking
Route::post('/admin/booking/{pemesanan}/confirm', [AdminController::class, 'confirmBooking'])->name('admin.booking.confirm')->middleware('auth');
Route::post('/admin/booking/{pemesanan}/cancel', [AdminController::class, 'cancelBooking'])->name('admin.booking.cancel')->middleware('auth');
Route::post('/admin/booking/{pemesanan}/complete', [AdminController::class, 'completeBooking'])->name('admin.booking.complete')->middleware('auth');

// CRUD User (khusus admin mengelola akun user)
Route::match(['put','patch'], '/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update')->middleware('auth');
Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy')->middleware('auth');
Route::post('/admin/users/{user}/make-admin', [AdminController::class, 'makeAdmin'])->name('admin.users.make_admin')->middleware('auth');
Route::get('/pemesanan', function (Request $request) {
    $venue = null;
    if ($request->filled('venue_id')) {
        $venue = Venue::with('ratings')->find($request->input('venue_id'));
    }
    return view('pemesanan', compact('venue'));
})->name('pemesanan')->middleware('auth');
Route::get('/pengaturan', function () {
    return view('pengaturan');
})->name('pengaturan');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show')->middleware('auth');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');
Route::post('/venue/store', [VenueController::class, 'store'])->name('venue.store');
Route::match(['put','patch'], '/venue/{venue}', [VenueController::class, 'update'])->name('venue.update');
Route::delete('/venue/{venue}', [VenueController::class, 'destroy'])->name('venue.destroy');

Route::get('/pemesanan/availability', [PemesananController::class, 'availability'])->name('pemesanan.availability');
Route::post('/pemesanan/preconfirm', [PemesananController::class, 'preConfirm'])->name('pemesanan.preconfirm');
Route::get('/pemesanan/confirm', [PemesananController::class, 'confirm'])->name('pemesanan.confirm');
Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');

// rating venue
Route::post('/venue/{venue}/rating', [VenueRatingController::class, 'store'])->middleware('auth')->name('venue.rating.store');

// Halaman Riwayat Booking
Route::get('/riwayat-booking', [PemesananController::class, 'history'])->name('riwayat.booking')->middleware('auth');

Route::get('/venue/image/{id}', [VenueController::class, 'showImage']);

// Booking detail page (Blade)
Route::get('/bookingdetail', [BookingDetailController::class, 'show'])->name('bookingdetail');
Route::get('/bookingdetail/pdf', [BookingDetailController::class, 'exportPdf'])->name('bookingdetail.pdf');

