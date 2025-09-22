<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\Pemesanan;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingDetailController extends Controller
{
    /**
     * Tampilkan halaman detail booking.
     * Mendukung pengisian data melalui query parameters agar kompatibel dengan alur saat ini.
     * Jika venue_uuid disediakan, ambil nama dan lokasi venue dari database.
     */
    public function show(Request $request)
    {
        $keys = [
            'booking_id','trans_id','venue_img','venue_name','venue_loc',
            'tanggal','waktu','tamu','nama','email','telepon','tanggal_booking',
            'harga_paket','metode','total','diskon','hemat','venue_uuid','status'
        ];
        $data = [];
        foreach ($keys as $k) {
            $val = $request->query($k);
            if (!is_null($val)) {
                $data[$k] = $val;
            }
        }

        // Jika venue_uuid disediakan, ambil data venue dari database
        if (isset($data['venue_uuid'])) {
            $venue = Venue::where('venue_uuid', $data['venue_uuid'])->first();
            if ($venue) {
                $data['venue_name'] = $venue->name;
                $data['venue_loc'] = $venue->lokasi;
                // Jika venue_img belum diset, gunakan dari venue
                if (!isset($data['venue_img'])) {
                    $data['venue_img'] = $venue->img;
                }
            }
        }

        // Ambil status booking dari database jika tidak dikirim di query
        if (!isset($data['status']) && isset($data['booking_id'])) {
            $p = Pemesanan::find($data['booking_id']);
            if ($p && !empty($p->status)) {
                $data['status'] = $p->status;
            } else {
                $data['status'] = 'pending';
            }
        }

        // Lengkapi info venue dari booking_id (override nilai placeholder/param)
        if (isset($data['booking_id'])) {
            $p = Pemesanan::with('venue')->find($data['booking_id']);
            if ($p && $p->venue) {
                // Selalu timpa nama & lokasi agar tidak tertahan nilai placeholder dari query
                $data['venue_name'] = $p->venue->name ?? $p->venue->nama ?? ($data['venue_name'] ?? null);
                $data['venue_loc'] = $p->venue->lokasi ?? ($data['venue_loc'] ?? null);

                // Resolusi URL gambar
                $imgRaw = is_string($p->venue->img ?? null) ? trim($p->venue->img) : null;
                $imgUrl = null;
                if ($imgRaw) {
                    if (preg_match('#^https?://#i', $imgRaw)) {
                        $imgUrl = $imgRaw;
                    } else {
                        $path = ltrim($imgRaw, '/');
                        if (strpos($path, 'public/') === 0) { $path = substr($path, 7); }
                        $candidate = (strpos($path, 'storage/') === 0) ? $path : ('storage/' . $path);
                        if (file_exists(public_path($candidate))) {
                            $imgUrl = asset($candidate);
                        } elseif (file_exists(public_path('assets/' . $path))) {
                            $imgUrl = asset('assets/' . $path);
                        }
                    }
                }
                if (!$imgUrl && !empty($p->venue->img_blob)) {
                    $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
                    $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
                    $imgUrl = 'data:' . $mime . ';base64,' . base64_encode($p->venue->img_blob);
                }
                if ($imgUrl) {
                    $data['venue_img'] = $imgUrl;
                }
            }
        }

        // Lengkapi ringkasan pembayaran & KTP dari DB jika belum tersedia
        if (isset($p) && $p) {
            if (!isset($data['harga_venue'])) {
                $data['harga_venue'] = $p->venue->harga ?? 0;
            }
            if (!isset($data['harga_paket'])) {
                $pkg = strtolower((string)($p->paket ?? ''));
                $map = ['regular' => 8000000, 'standard' => 12000000, 'premium' => 18000000];
                $data['harga_paket'] = $map[$pkg] ?? ($data['harga_paket'] ?? 0);
            }
            if (!isset($data['metode'])) {
                $data['metode'] = $p->metode_pembayaran ?? ($data['metode'] ?? null);
            }
            if (!isset($data['total'])) {
                $data['total'] = $p->total_harga ?? ($data['total'] ?? null);
            }
            if (empty($data['ktp_url']) && !empty($p->ktp)) {
                $ktpRaw = is_string($p->ktp) ? trim($p->ktp) : null;
                $ktpUrl = null;
                if ($ktpRaw) {
                    if (preg_match('#^https?://#i', $ktpRaw)) {
                        $ktpUrl = $ktpRaw;
                    } else {
                        $path = ltrim($ktpRaw, '/');
                        if (strpos($path, 'public/') === 0) { $path = substr($path, 7); }
                        $candidate = (strpos($path, 'storage/') === 0) ? $path : ('storage/' . $path);
                        if (file_exists(public_path($candidate))) {
                            $ktpUrl = asset($candidate);
                        } elseif (file_exists(public_path('assets/' . $path))) {
                            $ktpUrl = asset('assets/' . $path);
                        }
                    }
                }
                if ($ktpUrl) { $data['ktp_url'] = $ktpUrl; }
            }
        }

        return view('bookingdetail', $data);
    }

    /**
     * Export booking detail to PDF.
     */
    public function exportPdf(Request $request)
    {
        $keys = [
            'booking_id','trans_id','venue_img','venue_name','venue_loc',
            'tanggal','waktu','tamu','nama','email','telepon','tanggal_booking',
            'harga_paket','metode','total','diskon','hemat','venue_uuid','status'
        ];
        $data = [];
        foreach ($keys as $k) {
            $val = $request->query($k);
            if (!is_null($val)) {
                $data[$k] = $val;
            }
        }

        // Jika venue_uuid disediakan, ambil data venue dari database
        if (isset($data['venue_uuid'])) {
            $venue = Venue::where('venue_uuid', $data['venue_uuid'])->first();
            if ($venue) {
                $data['venue_name'] = $venue->name;
                $data['venue_loc'] = $venue->lokasi;
                // Jika venue_img belum diset, gunakan dari venue
                if (!isset($data['venue_img'])) {
                    $data['venue_img'] = $venue->img;
                }
            }
        }

        // Ambil status booking dari database jika tidak dikirim di query
        if (!isset($data['status']) && isset($data['booking_id'])) {
            $p = Pemesanan::find($data['booking_id']);
            if ($p && !empty($p->status)) {
                $data['status'] = $p->status;
            } else {
                $data['status'] = 'pending';
            }
        }

        // Lengkapi info venue dari booking_id jika masih kosong (PDF)
        if (isset($data['booking_id'])) {
            $p = Pemesanan::with('venue')->find($data['booking_id']);
            if ($p && $p->venue) {
                $data['venue_name'] = $p->venue->name ?? $p->venue->nama ?? ($data['venue_name'] ?? null);
                $data['venue_loc'] = $p->venue->lokasi ?? ($data['venue_loc'] ?? null);

                $imgRaw = is_string($p->venue->img ?? null) ? trim($p->venue->img) : null;
                $imgUrl = null;
                if ($imgRaw) {
                    if (preg_match('#^https?://#i', $imgRaw)) {
                        $imgUrl = $imgRaw;
                    } else {
                        $path = ltrim($imgRaw, '/');
                        if (strpos($path, 'public/') === 0) { $path = substr($path, 7); }
                        $candidate = (strpos($path, 'storage/') === 0) ? $path : ('storage/' . $path);
                        if (file_exists(public_path($candidate))) {
                            $imgUrl = asset($candidate);
                        } elseif (file_exists(public_path('assets/' . $path))) {
                            $imgUrl = asset('assets/' . $path);
                        }
                    }
                }
                if (!$imgUrl && !empty($p->venue->img_blob)) {
                    $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
                    $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
                    $imgUrl = 'data:' . $mime . ';base64,' . base64_encode($p->venue->img_blob);
                }
                if ($imgUrl) {
                    $data['venue_img'] = $imgUrl;
                }
            }
        }

        // Lengkapi ringkasan pembayaran & KTP dari DB jika belum tersedia (PDF)
        if (isset($p) && $p) {
            if (!isset($data['harga_venue'])) {
                $data['harga_venue'] = $p->venue->harga ?? 0;
            }
            if (!isset($data['harga_paket'])) {
                $pkg = strtolower((string)($p->paket ?? ''));
                $map = ['regular' => 8000000, 'standard' => 12000000, 'premium' => 18000000];
                $data['harga_paket'] = $map[$pkg] ?? ($data['harga_paket'] ?? 0);
            }
            if (!isset($data['metode'])) {
                $data['metode'] = $p->metode_pembayaran ?? ($data['metode'] ?? null);
            }
            if (!isset($data['total'])) {
                $data['total'] = $p->total_harga ?? ($data['total'] ?? null);
            }
            if (empty($data['ktp_url']) && !empty($p->ktp)) {
                $ktpRaw = is_string($p->ktp) ? trim($p->ktp) : null;
                $ktpUrl = null;
                if ($ktpRaw) {
                    if (preg_match('#^https?://#i', $ktpRaw)) {
                        $ktpUrl = $ktpRaw;
                    } else {
                        $path = ltrim($ktpRaw, '/');
                        if (strpos($path, 'public/') === 0) { $path = substr($path, 7); }
                        $candidate = (strpos($path, 'storage/') === 0) ? $path : ('storage/' . $path);
                        if (file_exists(public_path($candidate))) {
                            $ktpUrl = asset($candidate);
                        } elseif (file_exists(public_path('assets/' . $path))) {
                            $ktpUrl = asset('assets/' . $path);
                        }
                    }
                }
                if ($ktpUrl) { $data['ktp_url'] = $ktpUrl; }
            }
        }

        $pdf = Pdf::loadView('bookingdetail', $data);
        $pdf = Pdf::loadView('bookingdetail', $data);
        return $pdf->download('booking_detail.pdf');
    }
}
