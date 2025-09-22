<php>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pemesanan Venue | WeddLock</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pemesanans.css') }}">
@vite('resources/css/app.css')
</head>
<body>
<div class="main-booking-container">
  <a href="{{ route('dashboard') }}" class="btn-back-dashboard-outer">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
  @if(isset($venue) && $venue)
  <div class="container mb-3 preview-wrap booking-preview" style="max-width: 750px;">
    <div class="venue-card">
      <div class="venue-image">
        @php
          $imgRaw = is_string($venue->img ?? null) ? trim($venue->img) : null;
          $imgUrl = null;
          if ($imgRaw !== null && $imgRaw !== '') {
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
              } elseif (method_exists($venue, 'img') && function_exists('Storage')) {
                try { $imgUrl = Storage::url($imgRaw); } catch (Exception $e) { $imgUrl = null; }
              }
            }
          }
        // Fallback: gunakan blob jika file tidak dapat diakses (mis. storage:link belum dibuat)
        $imgSrc = $imgUrl;
        if (!$imgSrc && isset($venue->img_blob) && $venue->img_blob) {
          $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
          $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
          $imgSrc = 'data:' . $mime . ';base64,' . base64_encode($venue->img_blob);
        }
        @endphp
        <img src="{{ $imgSrc ?: asset('assets/Dekorasimenarik.png') }}" alt="{{ $venue->name ?? $venue->nama }}">
      </div>
      <div class="venue-info">
        <div class="venue-title">{{ $venue->name ?? $venue->nama }}</div>
        <div class="venue-location"><i class="bi bi-geo-alt me-2"></i>{{ $venue->location ?? $venue->lokasi }}</div>
        @if(!is_null($venue->harga))
        <hr class="my-2">
        <div class="text-muted small">Mulai dari</div>
        <div class="venue-price">Rp {{ number_format((float) $venue->harga, 0, ',', '.') }}</div>
        @endif
        @php($vFeatures = is_array($venue->features) ? $venue->features : (json_decode($venue->features, true) ?: []))
        @if(count($vFeatures))
        <hr class="my-2">
        <div class="text-muted small fw-semibold mb-1">Fasilitas</div>
        <div class="facilities">
          <div class="facilities-grid">
            @foreach($vFeatures as $f)
              <div class="facility-item">{{ $f }}</div>
            @endforeach
          </div>
        </div>
        @endif
         @php($avg = method_exists($venue, 'averageRating') ? $venue->averageRating() : null)
        <div class="d-flex align-items-center gap-2 mt-2">
          <span class="text-warning"><i class="bi bi-star-fill"></i></span>
          <span>{{ $avg !== null ? number_format($avg, 1) : 'Belum ada rating' }}</span>
          @if(isset($venue->ratings))
            <span class="text-muted">({{ $venue->ratings->count() }} ulasan)</span>
          @endif
        </div>
        <div class="availability mt-2">Tersedia untuk tanggal pilihan Anda</div>
      </div>
    </div>
  </div>
  @else
  <div class="container mb-3 preview-wrap booking-preview" style="max-width: 750px;">
    <div class="venue-card">
      <div class="venue-info">
        <div class="venue-title">Venue belum dipilih</div>
        <div class="availability text-warning">Tidak ada venue terpilih. Silakan pilih venue dari dashboard.</div>
      </div>
    </div>
  </div>
  @endif
  <!-- Tailwind Packages Section -->
<div class="w-full flex items-center justify-center px-3 mb-4">
  <!-- UPDATED: match popup width to 750px -->
  <section class="w-full max-w-[750px] bg-white rounded-xl shadow-md border border-pink-200 p-6 space-y-6 text-gray-800 font-sans">
    <h2 class="text-xl font-semibold mb-2 border-b border-pink-200 pb-2">Pilihan Paket</h2>

    <!-- Paket Basic -->
    <article class="border border-gray-200 rounded-lg p-4 shadow-sm">
      <div class="flex justify-between items-center mb-3">
        <h3 class="font-semibold text-lg">Paket Basic</h3>
        <span class="text-pink-700 font-bold text-lg">Rp 8.000.000</span>
      </div>
      <ul class="list-disc list-inside space-y-1 text-green-700 text-sm">
        <li>Dekorasi sederhana</li>
        <li>Catering</li>
        <li>Sound system basic</li>
        <li>Dokumentasi foto (50 foto)</li>
        <li>MC & musik background</li>
      </ul>
    </article>

    <!-- Paket Standard (Paling Populer) -->
    <article class="border border-pink-400 rounded-lg p-4 shadow-md relative bg-pink-50">
      <div class="absolute -top-3 left-4 bg-pink-600 text-white uppercase font-semibold text-xs rounded-full px-3 py-1 tracking-wide select-none">
        Paling Populer
      </div>
      <div class="flex justify-between items-center mt-3 mb-3">
        <h3 class="font-semibold text-lg text-pink-700">Paket Standard</h3>
        <span class="text-pink-700 font-extrabold text-lg">Rp 12.000.000</span>
      </div>
      <ul class="list-disc list-inside space-y-1 text-pink-700 text-sm">
        <li>Dekorasi premium</li>
        <li>Catering</li>
        <li>Sound system lengkap</li>
        <li>Dokumentasi foto & video</li>
        <li>MC professional & live music</li>
        <li>Tenda & kursi tambahan</li>
      </ul>
    </article>

    <!-- Paket Premium -->
    <article class="border border-gray-200 rounded-lg p-4 shadow-sm">
      <div class="flex justify-between items-center mb-3">
        <h3 class="font-semibold text-lg">Paket Premium</h3>
        <span class="text-pink-700 font-bold text-lg">Rp 18.000.000</span>
      </div>
      <ul class="list-disc list-inside space-y-1 text-green-700 text-sm">
        <li>Dekorasi mewah custom</li>
        <li>Catering</li>
        <li>Sound system premium</li>
        <li>Dokumentasi cinematic</li>
        <li>MC & live band</li>
        <li>Bridal room & makeup</li>
        <li>Koordinator wedding</li>
      </ul>
    </article>
  </section>
</div>

  @auth
  <div class="container mb-3" style="max-width: 750px;">
    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <strong>Beri Rating Venue ini</strong>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('venue.rating.store', ['venue' => $venue->id]) }}">
          @csrf
          <div class="mb-2">
            <div class="d-inline-flex align-items-center gap-1">
              @for($i=1;$i<=5;$i++)
                <label class="me-1" style="cursor:pointer">
                  <input type="radio" name="rating" value="{{ $i }}" class="d-none" {{ old('rating') == $i ? 'checked' : '' }}>
                  <i class="bi bi-star{{ old('rating') >= $i ? '-fill text-warning' : '' }}" data-value="{{ $i }}"></i>
                </label>
              @endfor
            </div>
          </div>
          <div class="mb-3">
            <textarea name="review" class="form-control" rows="2" placeholder="Tulis ulasan (opsional)">{{ old('review') }}</textarea>
          </div>
          <button type="submit" class="btn btn-sm btn-danger">Kirim</button>
        </form>
      </div>
    </div>
  </div>
  @endauth

  <div class="popup-booking">
    <div class="booking-header">
      <h2>Booking Venue Sekarang</h2>
      <div class="step-indicator">
        <div class="step active" data-step="1">
          <div class="step-circle">1</div>
          <span>Pengisian data</span>
        </div>
        <div class="step-line"></div>
        <div class="step" data-step="2">
          <div class="step-circle">2</div>
          <span>Pilih metode pembayaran</span>
        </div>
        <div class="step-line"></div>
        <div class="step" data-step="3">
          <div class="step-circle">3</div>
          <span>Konfirmasi booking</span>
        </div>
      </div>
    </div>
    <div class="booking-body">
      <form id="multiStepForm" method="POST" action="{{ route('pemesanan.store') }}" enctype="multipart/form-data" data-availability-url="{{ route('pemesanan.availability') }}" data-bookingdetail-url="{{ route('bookingdetail') }}" data-venue-uuid="{{ $venue->venue_uuid ?? '' }}">
        @csrf
        <input type="hidden" name="venue_id" value="{{ $venue->id ?? '' }}">
        <input type="hidden" name="total_harga" id="totalHargaInput" value="">
        <input type="hidden" id="venueHarga" value="{{ $venue->harga ?? 0 }}">
        <input type="hidden" name="tipe_pembayaran" id="tipePembayaranInput" value="full">
        <input type="hidden" name="dp_persen" id="dpPersenInput" value="0">
        <!-- Step 1 -->
        <div class="form-step form-step-active" data-step="1">
          <div class="row mb-3">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Nama Lengkap</label>
              <input type="text" class="form-control" name="nama" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Nomor Telepon</label>
              <input type="tel" class="form-control" name="telepon" required>
            </div>
            <div class="col-12 mb-3 form-email-full">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" class="form-control" name="email" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Tanggal Acara</label>
              <input type="date" class="form-control" name="tanggal" id="tanggalAcara" required>
              <div id="tanggalAvailability" class="form-text mt-1"></div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Waktu Acara</label>
              <input type="time" class="form-control" name="waktu" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Jumlah Tamu</label>
              <input type="number" class="form-control" name="tamu" min="1" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Upload Foto KTP</label>
              <input type="file" class="form-control" name="ktp" accept="image/*" required>
            </div>
          </div>

          <h5 class="fw-bold mb-3" style="color:var(--maroon)">Pilih Paket Venue</h5>
          <div class="row mb-4">
            <div class="col-12 mb-3">
              <label style="width:100%">
                <input type="radio" name="paket" value="Regular" class="paket-radio" required>
                <div class="paket-card p-2 h-100 d-flex flex-column justify-content-center align-items-start">
                  <span class="fw-bold" style="color:#A70101; font-size:1.1rem;">Paket Regular</span>
                  <span class="fw-bold" style="font-size:1rem;">Rp 8.000.000</span>
                </div>
              </label>
            </div>
            <div class="col-12 mb-3">
              <label style="width:100%">
                <input type="radio" name="paket" value="Standard" class="paket-radio" required>
                <div class="paket-card p-2 h-100 d-flex flex-column justify-content-center align-items-start">
                  <span class="fw-bold" style="color:#A70101; font-size:1.1rem;">Paket Standard</span>
                  <span class="fw-bold" style="font-size:1rem;">Rp 12.000.000</span>
                </div>
              </label>
            </div>
            <div class="col-12 mb-3">
              <label style="width:100%">
                <input type="radio" name="paket" value="Premium" class="paket-radio" required>
                <div class="paket-card p-2 h-100 d-flex flex-column justify-content-center align-items-start">
                  <span class="fw-bold" style="color:#A70101; font-size:1.1rem;">Paket Premium</span>
                  <span class="fw-bold" style="font-size:1rem;">Rp 18.000.000</span>
                </div>
              </label>
            </div>
          </div>

          <div class="mt-4 d-flex justify-content-end">
            <button type="button" class="btn btn-booking-now px-4 py-2 fw-semibold fs-5" id="btnNextStep1">Lanjutkan</button>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="form-step" data-step="2" style="display:none;">
          <h5 class="fw-bold mb-3" style="color:var(--maroon)">Pilih Metode Pembayaran</h5>
          <div class="mb-3" id="tipePembayaranSection">
            <label class="form-label fw-semibold d-block mb-2">Tipe Pembayaran</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="tipe_pembayaran_radio" id="tipePembayaranFull" value="full" checked>
              <label class="form-check-label" for="tipePembayaranFull">Bayar Full</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="tipe_pembayaran_radio" id="tipePembayaranDp" value="dp">
              <label class="form-check-label" for="tipePembayaranDp">DP</label>
            </div>
            <div id="dpSelectWrapper" class="mt-2" style="display:none;">
              <label for="dpPercentage" class="form-label">Pilih Persentase DP</label>
              <select id="dpPercentage" class="form-select" style="max-width:200px;">
                <option value="50">50%</option>
                <option value="60">60%</option>
                <option value="70">70%</option>
              </select>
              <small class="text-muted d-block mt-1">Total yang harus dibayar saat ini akan dihitung berdasarkan persentase DP.</small>
            </div>
          </div>
          <div class="payment-accordion">
            <div class="payment-category">
              <button type="button" class="accordion-button" aria-expanded="false">
                <span><i class="bi bi-bank2 me-2"></i>Transfer Bank</span>
                <span class="options-count">5 opsi</span>
                <span class="accordion-icon">&#9660;</span>
              </button>
              <div class="accordion-content">
                <div class="payment-option" data-option="bri">
                  <div class="payment-info">
                    <img src="{{ asset('assets/Bank_BRI.png') }}" alt="Bank BRI" class="bank-logo">
                    <div class="bank-details">
                      <div class="bank-name">Bank BRI</div>
                      <div class="bank-time">1-3 jam kerja</div>
                    </div>
                    <div class="bank-amount">Rp 15.300.000</div>
                  </div>
                </div>
                <div class="payment-option" data-option="bca">
                  <div class="payment-info">
                    <img src="{{ asset('assets/Bank_BCA.png') }}" alt="Bank BCA" class="bank-logo">
                    <div class="bank-details">
                      <div class="bank-name">Bank BCA</div>
                      <div class="bank-time">1-3 jam kerja</div>
                    </div>
                    <div class="bank-amount">Rp 15.300.000</div>
                  </div>
                </div>
                <div class="payment-option" data-option="mandiri">
                  <div class="payment-info">
                    <img src="{{ asset('assets/Bank_Mandiri.png') }}" alt="Bank Mandiri" class="bank-logo">
                    <div class="bank-details">
                      <div class="bank-name">Bank Mandiri</div>
                      <div class="bank-time">1-3 jam kerja</div>
                    </div>
                    <div class="bank-amount">Rp 15.300.000</div>
                  </div>
                </div>
                <div class="payment-option" data-option="bni">
                  <div class="payment-info">
                    <img src="{{ asset('assets/Bank_BNI.png') }}" alt="Bank BNI" class="bank-logo">
                    <div class="bank-details">
                      <div class="bank-name">Bank BNI</div>
                      <div class="bank-time">1-3 jam kerja</div>
                    </div>
                    <div class="bank-amount">Rp 15.300.000</div>
                  </div>
                </div>
                <div class="payment-option" data-option="syariah">
                  <div class="payment-info">
                    <img src="{{ asset('assets/Bank_BRI.png') }}" alt="Bank Syariah" class="bank-logo">
                    <div class="bank-details">
                      <div class="bank-name">Bank Syariah</div>
                      <div class="bank-time">Indonesia</div>
                    </div>
                    <div class="bank-amount">Rp 15.300.000</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="payment-category">
              <button type="button" class="accordion-button" aria-expanded="false">
                <span><i class="bi bi-phone me-2"></i>E-Wallet</span>
                <span class="options-count">4 opsi</span>
                <span class="accordion-icon">&#9660;</span>
              </button>
              <div class="accordion-content">
                <div class="payment-option" data-option="dana">
                  <div class="payment-info">
                   <img src="{{ asset('assets/Dana.png') }}" alt="Bank Syariah" class="bank-logo">
                    <span>Dana</span>
                  </div>
                  <div class="ewallet-amount">Rp 0</div>
                </div>
                <div class="payment-option" data-option="gopay">
                  <div class="payment-info">
                   <img src="{{ asset('assets/Gopay.png') }}" alt="Bank Syariah" class="bank-logo">
                    <span>Gopay</span>
                  </div>
                  <div class="ewallet-amount">Rp 0</div>
                </div>
                <div class="payment-option" data-option="shopeepay">
                  <div class="payment-info">
                   <img src="{{ asset('assets/Shopeepay.png') }}" alt="Bank Syariah" class="bank-logo">
                    <span>Shopee Pay</span>
                  </div>
                  <div class="ewallet-amount">Rp 0</div>
                </div>
                <div class="payment-option" data-option="qris">
                  <div class="payment-info">
                   <img src="{{ asset('assets/qris.png') }}" alt="Bank Syariah" class="bank-logo">
                    <span>QRIS</span>
                  </div>
                  <div class="ewallet-amount">Rp 0</div>
                </div>
              </div>
            </div>
          </div>
          <div class="payment-details" style="display:none; border: 1px solid #f87171; border-radius: 8px; padding: 12px; margin-top: 12px; background: #fef2f2;">
            <div class="payment-details-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 8px;">
              <div>
                <strong id="selectedBankName">Bank Syariah</strong><br>
                <small>Indonesia</small><br>
                <small>1-3 jam kerja</small>
              </div>
              <div id="paymentHeaderAmount" style="color:#ef4444; font-weight:bold;">Rp 0</div>
            </div>
            <div>
              <strong>Informasi Rekening:</strong><br>
              No. Rekening: 1111-2222-3333-444<br>
              Atas Nama: PT WEDDING VENUE INDONESIA
            </div>
            <div style="margin-top: 8px; background: #dbeafe; padding: 8px; border-radius: 4px; color: #2563eb;">
              Petunjuk: Transfer ke rekening tujuan dan kirimkan bukti transfer
            </div>
          </div>
       <div class="qris-scan" style="display:none; border: 1px solid #f87171; border-radius: 8px; padding: 12px; margin-top: 12px; background: #fef2f2; text-align: center;">
         <div class="qris-header" style="margin-bottom: 12px;">
              <strong>Scan QRIS untuk Pembayaran</strong><br>
              <small id="qrisAmount" style="color:#ef4444; font-weight:bold;">Rp 0</small>
            </div>
            <div class="qris-image">
              <img src="{{ asset('assets/scan.jpg') }}" alt="QRIS Code" style="width: 200px; height: 200px; border: 2px solid #ddd; border-radius: 8px;">
            </div>
            <div style="background: #dbeafe; padding: 8px; border-radius: 4px; color: #2563eb;">
              Petunjuk: Scan QR Code dengan aplikasi e-wallet Anda dan selesaikan pembayaran
            </div>
          </div>
          <div class="mt-4 d-flex justify-content-between">
            <button type="button" class="btn btn-secondary" id="btnPrevStep2">Kembali</button>
            <button type="button" class="btn btn-booking-now" id="btnNextStep2">Lanjutkan</button>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="form-step" data-step="3" style="display:none;">
          <h5 class="fw-bold mb-3" style="color:var(--maroon)">Konfirmasi Pemesanan</h5>
          <div class="confirmation-summary mb-3" style="background:#fff; border-radius:8px; padding:12px; box-shadow: 0 2px 6px rgb(0 0 0 / 0.1);">
            <table class="table table-borderless mb-0" style="font-size: 0.9rem;">
              <tbody>
                <tr>
                  <th scope="row" style="width: 40%;">Venue:</th>
                  <td id="confirmVenue" class="fw-semibold">-</td>
                </tr>
                <tr>
                  <th scope="row">Tanggal:</th>
                  <td id="confirmTanggal" class="fw-semibold">-</td>
                </tr>
                <tr>
                  <th scope="row">Waktu:</th>
                  <td id="confirmWaktu" class="fw-semibold">-</td>
                </tr>
                <tr>
                  <th scope="row">Jumlah Tamu:</th>
                  <td id="confirmTamu" class="fw-semibold">-</td>
                </tr>
                <tr>
                  <th scope="row">Paket:</th>
                  <td id="confirmPaket" class="fw-semibold">-</td>
                </tr>
                <tr>
                  <th scope="row">Metode Pembayaran:</th>
                  <td id="confirmMetodePembayaran" class="fw-semibold">-</td>
                </tr>
                <tr>
                  <th scope="row">Total Bayar:</th>
                  <td id="confirmTotalBayar" class="fw-semibold text-danger">-</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="mb-4 d-flex justify-content-between">
            <button type="button" class="btn btn-secondary" id="btnPrevStep3">Kembali</button>
            <button type="submit" class="btn btn-danger">Konfirmasi Booking</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- STEP 4: Loading -->
<section id="step4Loading" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-xl shadow-lg max-w-sm w-full mx-4">
    <div class="spinner" role="status" aria-label="Loading spinner"></div>
    <div class="text-center text-gray-900 font-semibold text-lg">Memproses Booking Anda</div>
    <p class="max-w-xs text-center text-gray-700">Mohon tunggu, kami sedang mengkonfirmasi pemesanan venue Anda...</p>
    <p class="max-w-xs text-center text-red-600 font-semibold">Validasi data dan ketersediaan venue...</p>
  </div>
</section>

<!-- STEP 5: Booking Success Popup overlay -->
<section id="step5SuccessPopup" class="hidden fixed inset-0 bg-black bg-opacity-80 backdrop-blur-sm flex flex-col items-center justify-center text-white p-6" aria-modal="true" role="dialog" aria-labelledby="successTitle" aria-describedby="successDesc">
  <div class="bg-white rounded-lg max-w-sm w-full p-6 text-center text-gray-900 shadow-lg space-y-4">
    <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
      <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
      </svg>
    </div>
    <h2 id="successTitle" class="text-lg font-bold">Booking Berhasil!</h2>
    <p id="successDesc" class="text-gray-700 text-sm">Pemesanan Anda telah dikonfirmasi. Tim kami akan menghubungi Anda segera.</p>
    <button id="goToDetailsBtn" class="mt-4 bg-green-600 text-white rounded-md px-4 py-2 font-semibold hover:bg-green-700 transition">Lihat Detail Booking</button>
  </div>
</section>

<!-- STEP 6 removed: commented out to disable inline detail page rendering -->
<!--
<!-- STEP 6: Booking Detail Page (After success) -->
<section id="bookingDetailPage" class="hidden max-w-3xl mx-auto my-10 p-6 bg-white rounded-xl shadow-lg text-gray-900 space-y-6">
  <header class="flex justify-between items-center border-b border-gray-300 pb-4">
    <div class="text-white bg-green-600 rounded-md p-4 max-w-md space-y-2">
      <div class="flex items-center space-x-3 font-semibold">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.5 12a7.5 7.5 0 1115 0 7.5 7.5 0 01-15 0z" />
        </svg>
        <span>Booking Dikonfirmasi</span>
      </div>
      <div>
        <p>Booking ID: <strong id="bdBookingId">-</strong></p>
        <p>Transaction ID: <strong id="bdTransId">-</strong></p>
        <p class="text-sm mt-1">Terima kasih telah mempercayai kami untuk hari istimewa Anda.</p>
      </div>
    </div>
  </header>

  <article class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <section class="space-y-3 border border-gray-300 rounded-md p-4">
      <h3 class="font-semibold text-lg mb-2">Informasi Venue</h3>
      <div class="flex space-x-4 items-center">
        <img id="bdVenueImg" src="{{ $imgSrc ?? asset('assets/Dekorasimenarik.png') }}" alt="Foto venue" class="h-20 w-28 object-cover rounded-md border border-gray-200" />
        <div>
          <h4 id="bdVenueName" class="font-semibold">-</h4>
          <p id="bdVenueLoc" class="text-gray-600">-</p>
        </div>
      </div>
      <ul class="text-gray-700 mt-2 space-y-1 text-sm">
        <li><strong>Tanggal:</strong> <span id="bdTanggal">-</span></li>
        <li><strong>Waktu:</strong> <span id="bdWaktu">-</span></li>
        <li><strong>Jumlah Tamu:</strong> <span id="bdTamu">-</span> orang</li>
      </ul>
    </section>

    <section class="space-y-3 border border-gray-300 rounded-md p-4">
      <h3 class="font-semibold text-lg mb-2">Informasi Pemesan</h3>
      <ul class="text-gray-700 space-y-1 text-sm">
        <li><strong>Nama Lengkap:</strong> <span id="bdNama">-</span></li>
        <li><strong>Email:</strong> <span id="bdEmail">-</span></li>
        <li><strong>No. Telepon:</strong> <span id="bdTelepon">-</span></li>
        <li><strong>Tanggal Booking:</strong> <span id="bdTanggalBooking">-</span></li>
      </ul>
    </section>
  </article>

  <section class="border border-gray-300 rounded-md p-4 space-y-4">
    <h3 class="font-semibold text-lg">Ringkasan Pembayaran</h3>
    <div class="text-gray-700 space-y-1 text-sm">
      <div class="flex justify-between"><div>Harga Paket</div><div id="bdHargaPaket" class="font-semibold">-</div></div>
      <div class="flex justify-between items-center text-green-600"><div>Diskon</div><div id="bdDiskon">-</div></div>
      <div class="flex justify-between items-center"><div>Metode Pembayaran</div><div id="bdMetode" class="flex items-center space-x-2"><span>-</span></div></div>
      <hr />
      <div class="flex justify-between font-bold text-lg text-black">Total Pembayaran <span id="bdTotal">-</span></div>
      <div id="bdHemat" class="text-green-600 font-semibold text-sm hidden"></div>
    </div>
  </section>

  <section class="space-y-3">
    <div class="border border-gray-300 rounded-md p-4">
      <h3 class="font-semibold text-lg mb-2">Status Booking</h3>
      <p class="text-green-600 font-semibold text-sm">Terkonfirmasi</p>
      <p class="text-gray-700 text-sm">Tim kami akan menghubungi Anda dalam 24 jam</p>
    </div>
    <div class="border border-gray-300 rounded-md p-4 space-y-2">
      <h3 class="font-semibold text-lg mb-1">Langkah Selanjutnya</h3>
      <ul class="list-inside space-y-1 text-gray-700 text-sm">
        <li>✓ Booking dikonfirmasi dan disimpan</li>
        <li>○ Tim menghubungi untuk konfirmasi detail</li>
        <li>○ Pembayaran dan kontrak</li>
        <li>○ Persiapan acara</li>
      </ul>
    </div>
  </section>
</section>
-->


<!-- Payment Popup -->
<div id="paymentOverlay" class="overlay">
  <div id="paymentPanel" class="popup-panel">
    <div class="popup-header"><strong>Pilih Metode Pembayaran</strong></div>
    <form id="paymentForm" method="POST" action="{{ route('pemesanan.store') }}" class="popup-body">
      @csrf
      <div class="mb-3">
        <div class="form-check">
          <input class="form-check-input" type="radio" name="metode_pembayaran" id="m_bca" value="BCA" required>
          <label class="form-check-label" for="m_bca">Bank BCA</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="metode_pembayaran" id="m_mandiri" value="Mandiri" required>
          <label class="form-check-label" for="m_mandiri">Bank Mandiri</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="metode_pembayaran" id="m_bni" value="BNI" required>
          <label class="form-check-label" for="m_bni">Bank BNI</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="metode_pembayaran" id="m_bri" value="BRI" required>
          <label class="form-check-label" for="m_bri">Bank BRI</label>
        </div>
      </div>
      <div class="popup-footer">
        <button type="button" id="btnCancelPayment" class="btn btn-secondary">Batal</button>
        <button type="submit" class="btn btn-danger">Konfirmasi</button>
      </div>
    </form>
  </div>
</div>

<script src="{{ asset('js/pemesanans.js') }}"></script>
<script src="{{ asset('js/rating-stars.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</php>
