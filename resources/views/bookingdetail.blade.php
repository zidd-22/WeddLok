<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Booking Confirmation</title>
@vite('resources/css/app.css')
<link rel="stylesheet" href="{{ asset('css/bookingdetail.css') }}">
</head>
<body class="text-gray-800 min-h-screen flex flex-col items-center p-4">

@php
  $st = strtolower($status ?? 'pending');
  $bannerBg = 'bg-yellow-500';
  $bannerTitle = 'Pending';
  if (in_array($st, ['confirmed','konfirmasi','disetujui','dikonfirmasi'])) {
    $bannerBg = 'bg-green-600';
    $bannerTitle = 'Booking Dikonfirmasi';
  } elseif (in_array($st, ['canceled','cancelled','dibatalkan'])) {
    $bannerBg = 'bg-red-600';
    $bannerTitle = 'Booking Dibatalkan';
  }
@endphp

<!-- Back Button and Export PDF -->
<div class="w-full max-w-7xl mb-4 flex justify-between items-center">
  <div>
    @if(request()->has('admin_view') && request()->query('admin_view') == 'true')
      <a href="{{ route('adminpanel') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Admin Panel
      </a>
    @else
      <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Dashboard
      </a>
    @endif
  </div>
  <div>
    <a href="{{ route('bookingdetail.pdf', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      Export to PDF
    </a>
  </div>
</div>

<!-- Top container: left booking confirmation & right IDs -->
<div class="w-full max-w-7xl bg-white rounded-lg overflow-hidden shadow-md mb-6 border border-gray-200">
  <div class="flex flex-col md:flex-row md:justify-between md:items-center {{ $bannerBg }} p-5 text-white">
    <div class="flex items-center gap-3 md:w-2/3">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
      <h1 class="font-bold text-lg md:text-xl">{{ $bannerTitle }}</h1>
      <span class="hidden md:inline ml-2">Terima kasih telah mempercayai kami untuk hari istimewa Anda</span>
    </div>
    <div class="md:w-1/3 flex flex-col space-y-1 text-right text-sm md:text-base">
      <span>Booking ID<br /><b>{{ $booking_id ?? 'BK096061' }}</b></span>
      <span>Transaction ID<br /><b>{{ $trans_id ?? 'WV34096062' }}</b></span>
    </div>
  </div>

  <div class="md:flex md:space-x-10 p-6">
    <!-- Informasi Venue -->
    <section class="md:flex-1 mb-6 md:mb-0">
      <h2 class="font-semibold text-gray-800 mb-4">Informasi Venue</h2>
      <div class="flex items-center gap-4 mb-3">
        <img src="{{ $venue_img ?? asset('assets/Dekorasimenarik.png') }}" alt="Foto venue" class="rounded-lg flex-shrink-0 w-20 h-20 object-cover shadow" onerror="this.onerror=null;this.src='{{ asset('assets/Dekorasimenarik.png') }}';" />
        <div>
          <h3 class="font-bold text-lg text-rose-900">{{ $venue_name ?? 'Venue' }}</h3>
          <p class="text-gray-600 text-sm">{{ $venue_loc ?? 'Lokasi' }}</p>
        </div>
      </div>
      <div class="bg-gray-100 p-3 rounded-md text-sm space-y-2 border border-gray-200 w-max">
        <p class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 14h10M5 21h14a2 2 0 002-2v-6H3v6a2 2 0 002 2z"/></svg><strong>Tanggal:</strong> {{ $tanggal ?? 'Jumat, 5 September 2025' }}</p>
        <p class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/></svg><strong>Waktu:</strong> {{ $waktu ?? '13:07' }}</p>
        <p class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8c0-1.105.895-2 2-2h2c1.105 0 2 .895 2 2v9c0 1.105-.895 2-2 2H5c-1.105 0-2-.895-2-2V8zM17 8c0-1.105.895-2 2-2h2c1.105 0 2 .895 2 2v9c0 1.105-.895 2-2 2h-2c-1.105 0-2-.895-2-2V8z"/></svg><strong>Jumlah Tamu:</strong> {{ $tamu ?? '200' }} orang</p>
      </div>
      <div class="mt-4 flex justify-start">
        <button
          type="button"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
          onclick="openKtpModal()">
          Cek Gambar KTP
        </button>
      </div>
    </section>

    <!-- Informasi Pemesan -->
    <section class="md:flex-1 bg-gray-50 rounded-md p-6 text-sm md:text-base">
      <h2 class="font-semibold text-gray-800 mb-4">Informasi Pemesan</h2>
      <p><strong>Nama Lengkap</strong><br /><span class="font-semibold text-gray-900">{{ $nama ?? 'xAZaz' }}</span></p>
      <p class="mt-3"><strong>Email</strong><br /><span class="font-semibold text-gray-900">{{ strtoupper($email ?? 'ADLI@GMAIL') }}</span></p>
      <p class="mt-3"><strong>No. Telepon</strong><br /><span class="font-semibold text-gray-900">{{ $telepon ?? '+62 89756774566' }}</span></p>
      <p class="mt-3"><strong>Tanggal Booking</strong><br /><span class="font-semibold text-gray-900">{{ $tanggal_booking ?? 'Sabtu, 30 Agustus 2025' }}</span></p>
        @if(!empty($ktp_url))
      <div class="mt-4">
        <h3 class="font-semibold text-gray-800 mb-2">Foto KTP</h3>
        <a href="{{ $ktp_url }}" target="_blank" rel="noopener" class="inline-block border border-gray-200 rounded-md overflow-hidden hover:shadow">
          <img src="{{ $ktp_url }}" alt="Foto KTP" class="h-40 w-auto object-cover">
        </a>

      </div>
        @endif
    </section>
  </div>
</div>

<!-- Middle container: Payment summary and Booking + Next steps side by side -->
<div class="w-full max-w-7xl flex flex-col lg:flex-row gap-6 mb-6">
  <!-- Ringkasan Pembayaran -->
  <section class="bg-white rounded-lg shadow-md p-6 flex-1 border border-gray-200">
    <h2 class="flex items-center gap-2 font-semibold text-gray-800 mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a4 4 0 10-8 0v2m8 0v6a4 4 0 01-8 0v-6m8 0H9" />
      </svg>
      Ringkasan Pembayaran
    </h2>
    <div>
      @php
        $hv = (int)($harga_venue ?? 0);
        $priceMap = ['Regular' => 8000000, 'Standard' => 12000000, 'Premium' => 18000000];
        $hp = 0;
        if (isset($harga_paket)) {
          if (is_numeric($harga_paket)) {
            $hp = (int)$harga_paket;
          } elseif (is_string($harga_paket) && isset($priceMap[ucfirst(strtolower($harga_paket))])) {
            $hp = $priceMap[ucfirst(strtolower($harga_paket))];
          }
        }
        $total_venue_paket = $hv + $hp;
      @endphp
      <p class="flex justify-between mb-2 text-gray-700"><span>Harga Venue</span><span class="font-semibold">Rp {{ number_format($hv, 0, ',', '.') }}</span></p>
      <p class="flex justify-between mb-2 text-gray-700"><span>Harga Paket</span><span class="font-semibold">Rp {{ number_format($hp, 0, ',', '.') }}</span></p>
      <p class="flex justify-between mb-2 text-gray-700"><span>Subtotal (Venue + Paket)</span><span class="font-semibold">Rp {{ number_format($total_venue_paket, 0, ',', '.') }}</span></p>
      @if($diskon ?? false)
      <p class="flex justify-between mb-2 text-green-700 font-semibold">
        <span class="flex items-center gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c1.5 0 3-1.5 3-3s-1.344-3-3-3-3 1.344-3 3 1.5 3 3 3z"/></svg> Diskon (15%)
        </span>
        -Rp {{ number_format($diskon, 0, ',', '.') }}
      </p>
      @endif
      <hr class="border-gray-200 mb-3" />
      @php $final_total = isset($total) ? (int)$total : ($total_venue_paket ?? 0); @endphp
      <p class="flex justify-between text-lg font-bold text-green-700"><span>Total Pembayaran</span><span>Rp {{ number_format($final_total, 0, ',', '.') }}</span></p>
      @if($hemat ?? false)
      <p class="text-xs bg-green-100 rounded-md mt-2 px-3 py-1 text-green-800 inline-block">
        % Anda menghemat Rp {{ number_format($hemat, 0, ',', '.') }}!
      </p>
      @endif
      <hr class="border-gray-200 my-4" />
      <p class="flex justify-between items-center text-gray-700">
        <span>Metode Pembayaran</span>
        <span class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><rect width="20" height="14" x="2" y="5" rx="2" ry="2"/></svg>
          {{ strtoupper($metode ?? 'Bank Syariah Indonesia') }}
        </span>
      </p>
    </div>
  </section>

  <div class="flex-1 flex flex-col gap-6">
    <!-- Status Booking -->
    <section class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <h3 class="font-semibold text-gray-800 mb-4">Status Booking</h3>
      <p class="font-semibold text-yellow-700 flex items-center gap-2 mb-1">
        <span class="w-3 h-3 bg-yellow-500 rounded-full inline-block"></span>
        Menunggu Konfirmasi
      </p>
      <p class="text-sm text-gray-600">Tim kami akan menghubungi Anda dalam 24 jam</p>
    </section>

    <!-- Langkah Selanjutnya -->
    <section class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <h3 class="font-semibold text-gray-800 mb-4">Langkah Selanjutnya</h3>
      <form aria-label="Langkah Selanjutnya">
        <label class="flex items-center gap-3 mb-2 cursor-pointer">
          <input type="radio" name="next-step" checked aria-checked="true" />
          <span>Booking dikonfirmasi dan disimpan</span>
        </label>
        <label class="flex items-center gap-3 mb-2 cursor-pointer">
          <input type="radio" name="next-step" />
          <span>Tim menghubungi untuk konfirmasi detail</span>
        </label>
        <label class="flex items-center gap-3 mb-2 cursor-pointer">
          <input type="radio" name="next-step" />
          <span>Pembayaran dan kontrak</span>
        </label>
        <label class="flex items-center gap-3 cursor-pointer">
          <input type="radio" name="next-step" />
          <span>Persiapan acara</span>
        </label>
      </form>
    </section>
  </div>
</div>

<!-- Bottom container: Customer support -->
<footer class="w-full max-w-7xl bg-white rounded-lg shadow-md p-6 text-center text-sm text-gray-700 border border-gray-200">
  <p class="font-semibold">Butuh Bantuan?</p>
  <p class="mb-2">Tim customer service kami siap membantu Anda 24/7</p>
  <p class="mb-2">
    WhatsApp:
    <a href="http://wa.me/628818809235" target="_blank" class="text-green-600 hover:underline">+62 +62 881-880-923</a>   |
    Email:
    <a href="mailto:support@weddingvenue.com" class="text-blue-600 hover:underline">support@weddingvenue.com</a>
  </p>
  <p class="text-xs text-gray-400 mt-6 border-t border-gray-200 pt-4">
    Receipt ini dibuat secara otomatis pada {{ date('d/m/Y') }}<br />
    © 2024 WeddingVenue. Semua hak dilindungi.
  </p>
</footer>

<!-- KTP Modal -->
<div id="ktpModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
  <div class="bg-white p-4 rounded-lg max-w-md w-full mx-4">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold">Foto KTP</h3>
      <button onclick="closeKtpModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
    </div>
    @if(!empty($ktp_url))
    <img src="{{ $ktp_url }}" alt="Foto KTP" class="w-full h-auto rounded">
    @else
    <p class="text-gray-600">Gambar KTP tidak tersedia.</p>
    @endif
  </div>
</div>

<script src="{{ asset('js/bookingdetail.js') }}"></script>

</body>
</html>
