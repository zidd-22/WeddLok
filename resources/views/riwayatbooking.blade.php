<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Riwayat Booking - Aplikasi Booking Tempat Pernikahan</title>
  @vite('resources/css/app.css')
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet' />
  <link rel="stylesheet" href="{{ asset('css/riwayatbooking.css') }}" />
</head>
<body class="bg-rose-50 min-h-screen font-sans text-gray-800 flex flex-col">
  <header class="bg-rose-900 text-white px-5 sm:px-10 py-4 flex flex-col sm:flex-row items-center justify-between">
    <div class="flex items-center space-x-4 w-full sm:w-auto">
      <button aria-label="Kembali" id="btn-back" data-dashboard-url="{{ route('dashboard') }}" class="flex items-center space-x-2 hover:text-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-300 rounded">
        <i class='bx bx-arrow-back text-xl'></i>
        <span class="hidden sm:inline font-semibold">Kembali</span>
      </button>
      <h1 class="font-bold text-lg sm:text-xl whitespace-nowrap truncate max-w-[16rem]">Riwayat Booking</h1>
    </div>
    <p class="text-sm sm:text-base max-w-[32rem] sm:max-w-none text-rose-200 mt-1 sm:mt-0 sm:mr-auto">Kelola dan lihat semua pemesanan venue Anda</p>
    <div class="font-semibold text-right text-white text-lg sm:text-xl whitespace-nowrap select-none">
      Total Booking<br /><span class="text-3xl sm:text-4xl font-extrabold">{{ $total ?? 0 }}</span>
    </div>
  </header>

  <main class="flex-grow p-5 sm:p-10 max-w-7xl mx-auto w-full">
    <form onsubmit="return false;" class="flex flex-col sm:flex-row gap-3 sm:gap-5 mb-8">
      <input
        id="searchVenueRiwayat"
        name="q"
        value="{{ $filters['q'] ?? '' }}"
        type="search"
        placeholder="Cari venue atau lokasi..."
        class="w-full sm:w-1/2 rounded-lg border border-gray-300 focus:border-rose-600 focus:ring-1 focus:ring-rose-600 p-3 shadow-sm text-gray-700"
        aria-label="Cari venue atau lokasi" />
      <select name="status" aria-label="Semua Status" class="w-full sm:w-1/3 rounded-lg border border-gray-300 p-3 shadow-sm text-gray-700 cursor-pointer">
        <option value="all" {{ ($filters['status'] ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status</option>
        <option value="dikonfirmasi" {{ ($filters['status'] ?? '') === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
        <option value="menunggu" {{ ($filters['status'] ?? '') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="dibatalkan" {{ ($filters['status'] ?? '') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        <option value="selesai" {{ ($filters['status'] ?? '') === 'selesai' ? 'selected' : '' }}>Selesai</option>
      </select>
      <button type="submit" class="bg-rose-700 hover:bg-rose-800 focus:bg-rose-900 text-white py-3 px-5 rounded-lg font-semibold text-sm sm:text-base transition-colors shadow-md focus:outline-none focus:ring-4 ring-rose-300">Terapkan</button>
    </form>

    <section class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-12">
      <article class="bg-white rounded-xl shadow p-5 flex flex-col items-center text-center cursor-default">
        <div class="bg-green-600 text-white rounded mb-3 p-1.5">
          <i class='bx bx-check-square text-3xl'></i>
        </div>
        <div class="text-3xl font-bold text-green-700">{{ $counts['dikonfirmasi'] ?? 0 }}</div>
        <p class="mt-1 text-gray-600 text-sm sm:text-base">Dikonfirmasi</p>
      </article>
      <article class="bg-white rounded-xl shadow p-5 flex flex-col items-center text-center cursor-default">
        <div class="bg-amber-400 text-white rounded mb-3 p-1.5">
          <i class='bx bx-hourglass text-3xl'></i>
        </div>
        <div class="text-3xl font-bold text-amber-600">{{ $counts['menunggu'] ?? 0 }}</div>
        <p class="mt-1 text-gray-600 text-sm sm:text-base">Menunggu</p>
      </article>
      <article class="bg-white rounded-xl shadow p-5 flex flex-col items-center text-center cursor-default">
        <div class="bg-red-600 text-white rounded mb-3 p-1.5">
          <i class='bx bx-x-circle text-3xl'></i>
        </div>
        <div class="text-3xl font-bold text-red-700">{{ $counts['dibatalkan'] ?? 0 }}</div>
        <p class="mt-1 text-gray-600 text-sm sm:text-base">Dibatalkan</p>
      </article>
      <article class="bg-white rounded-xl shadow p-5 flex flex-col items-center text-center cursor-default">
        <div class="bg-rose-400 text-white rounded mb-3 p-1.5">
          <i class='bx bx-confetti text-3xl'></i>
        </div>
        <div class="text-3xl font-bold text-rose-600">{{ $counts['selesai'] ?? 0 }}</div>
        <p class="mt-1 text-gray-600 text-sm sm:text-base">Selesai</p>
      </article>
    </section>

    @if(($total ?? 0) === 0)
      <section class="bg-rose-50 rounded-lg border border-rose-200 py-16 flex flex-col items-center justify-center text-center max-w-xl mx-auto">
        <div class="mb-4 text-5xl text-rose-600">
          <i class='bx bx-clipboard'></i>
        </div>
        <h2 class="font-semibold text-lg sm:text-xl text-rose-900 mb-2">Belum ada riwayat booking</h2>
        <p class="text-gray-600 mb-7 max-w-md">Mulai eksplorasi venue impian Anda dan buat booking pertama</p>
        <a href="{{ route('dashboard') }}" class="bg-rose-700 hover:bg-rose-800 focus:bg-rose-900 text-white py-3 px-7 rounded-lg font-semibold text-sm sm:text-base transition-colors shadow-md focus:outline-none focus:ring-4 ring-rose-300">
          Mulai Booking Venue
        </a>
      </section>
    @else
      <section class="space-y-4">
        @forelse($bookings as $b)
          <article class="bg-white rounded-xl shadow p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex-1">
              @php
                $imgRaw = is_string(optional($b->venue)->img) ? trim($b->venue->img) : null;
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
                if (!$imgUrl && !empty(optional($b->venue)->img_blob)) {
                  $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
                  $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
                  $imgUrl = 'data:' . $mime . ';base64,' . base64_encode($b->venue->img_blob);
                }
                $imgSrc = $imgUrl ?: asset('assets/Dekorasimenarik.png');
                $venueName = optional($b->venue)->name ?? optional($b->venue)->nama ?? 'Venue';
                $venueLoc = optional($b->venue)->lokasi ?? optional($b->venue)->location ?? '-';
              @endphp
              <div class="w-16 h-16 rounded-md overflow-hidden bg-gray-100 flex-shrink-0 mb-2">
                <img src="{{ $imgSrc }}" alt="{{ $venueName }}" class="w-full h-full object-cover" />
              </div>
              <h3 class="font-bold text-lg text-rose-900">{{ $venueName }}</h3>
              <p class="text-gray-600 text-sm">{{ $venueLoc }}</p>
              <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-2 text-sm text-gray-700">
                <div><span class="text-gray-500">Tanggal:</span> {{ \Carbon\Carbon::parse($b->tanggal_acara)->translatedFormat('d M Y') }}</div>
                <div><span class="text-gray-500">Waktu:</span> {{ \Carbon\Carbon::parse($b->waktu_acara)->format('H:i') }}</div>
                <div><span class="text-gray-500">Tamu:</span> {{ $b->jumlah_tamu }}</div>
                <div><span class="text-gray-500">Paket:</span> {{ $b->paket }}</div>
              </div>
            </div>
            <div class="text-right">
              @php
                $status = strtolower($b->status);
                $label = 'Menunggu'; $color = 'bg-amber-100 text-amber-700'; $icon = 'bx-hourglass';
                if (in_array($status, ['confirmed','dikonfirmasi'])) { $label = 'Dikonfirmasi'; $color = 'bg-green-100 text-green-700'; $icon = 'bx-check'; }
                elseif (in_array($status, ['cancelled','dibatalkan'])) { $label = 'Dibatalkan'; $color = 'bg-red-100 text-red-700'; $icon = 'bx-x'; }
                elseif (in_array($status, ['completed','selesai'])) { $label = 'Selesai'; $color = 'bg-rose-100 text-rose-700'; $icon = 'bx-confetti'; }

                $params = [
                  'booking_id' => $b->id,
                  'trans_id' => $b->id,
                  'venue_img' => $b->venue ? url('/venue/image/'.$b->venue->id) : asset('assets/Dekorasimenarik.png'),
                  'venue_name' => $b->venue->name ?? 'Venue',
                  'venue_loc' => $b->venue->lokasi ?? '-',
                  'tanggal' => \Carbon\Carbon::parse($b->tanggal_acara)->translatedFormat('d M Y'),
                  'waktu' => \Carbon\Carbon::parse($b->waktu_acara)->format('H:i'),
                  'tamu' => $b->jumlah_tamu,
                  'nama' => $b->nama ?? (Auth::user()->name ?? '-'),
                  'email' => $b->email ?? (Auth::user()->email ?? '-'),
                  'telepon' => $b->telepon ?? (optional(Auth::user()->profile)->phone ?? '-'),
                  'tanggal_booking' => $b->created_at->format('d M Y'),
                  'harga_paket' => $b->harga_paket ?? $b->total_harga,
                  'metode' => $b->metode ?? 'transfer',
                  'total' => $b->total_harga,
                ];
                $detailUrl = url('bookingdetail') . '?' . http_build_query($params);
              @endphp
              <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold {{ $color }}">
                <i class='bx {{ $icon }} text-base'></i> {{ $label }}
              </span>
              <div class="mt-3 font-bold text-rose-900">Rp {{ number_format((float)$b->total_harga, 0, ',', '.') }}</div>
              <div class="text-xs text-gray-500 mt-1">Dibuat: {{ $b->created_at->diffForHumans() }}</div>
              <a href="{{ $detailUrl }}" class="inline-block mt-3 bg-rose-700 hover:bg-rose-800 text-white text-xs font-semibold px-3 py-2 rounded-md shadow">Lihat Detail</a>
            </div>
          </article>
        @empty
          <section class="bg-rose-50 rounded-lg border border-rose-200 py-16 flex flex-col items-center justify-center text-center max-w-xl mx-auto">
            <div class="mb-4 text-5xl text-rose-600">
              <i class='bx bx-clipboard'></i>
            </div>
            <h2 class="font-semibold text-lg sm:text-xl text-rose-900 mb-2">Tidak ada hasil</h2>
            <p class="text-gray-600 mb-2 max-w-md">Ubah kata kunci, filter status, atau urutan untuk melihat booking lainnya.</p>
            <a href="{{ route('riwayat.booking') }}" class="text-rose-700 hover:underline">Bersihkan filter</a>
          </section>
        @endforelse
      </section>
    @endif
  </main>

  <script src="{{ asset('js/riwayatbooking.js') }}"></script>
</body>
</html>
