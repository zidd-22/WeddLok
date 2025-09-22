<!DOCTYPE html>
<html lang="id" data-auth="{{ Auth::check() ? '1' : '0' }}" data-popup="{{ session('popup') }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>WeddLock</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- App CSS -->
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <meta name="booking-detail-url" content="{{ url('bookingdetail') }}">
</head>
<body>

<header class="header-wedd">
  <div class="header-grid">

    <!-- Baris 1: brand kiri (logo + tulisan), login kanan -->
    <div class="d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <img src="{{ asset('assets/logo.png') }}" alt="Logo" style="height:32px;width:32px;margin-right:10px;">
        <span class="brand">WeddLok</span>
      </div>
      <div id="navbar-account"></div>

      <!-- Template untuk mengisi navbar via JS (berbasis status login) -->
      <template id="navbar-template">
        @if(Auth::check())
        <div class="dropdown">
          <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
          </button>
          <ul class="dropdown-menu dropdown-menu-end profile-dropdown" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profile Saya</a></li>
            <li><a class="dropdown-item" href="{{ route('pengaturan') }}">Pengaturan</a></li>
            <li><a class="dropdown-item" href="{{ route('riwayat.booking') }}">Riwayat Booking</a></li>
            @if(Auth::user()->role === 'admin')
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-primary" href="{{ route('adminpanel') }}">
                  <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                </a>
              </li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">Logout</button>
              </form>
            </li>
          </ul>
        </div>
        @else
        <button type="button" class="btn btn-primary px-3" onclick="showLoginPopup()">
          <i class="bi bi-box-arrow-in-right me-1"></i>Login
        </button>
        @endif
      </template>
    </div>

    <!-- Baris 2: search bar dan tombol Kategori di satu baris -->
    <div class="d-flex align-items-center gap-3">
      <div class="search-wrap flex-grow-1">
        <div class="input-group search-input">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="text" id="searchVenueDashboard" class="form-control" placeholder="Cari venue...">
        </div>
        <div id="categorySelectedText" class="mt-2 text-secondary" style="display:none;"></div>
      </div>
      <div class="dropdown">
        <button class="btn btn-filter dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-list-ul me-1"></i>Kategori
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#" data-category="Indoor">Indoor</a></li>
          <li><a class="dropdown-item" href="#" data-category="Outdoor">Outdoor</a></li>
        </ul>
      </div>
    </div>

  </div>
</header>

<!-- Section: Card Bangunan -->
<section class="my-4 section-max">
  <h2 class="mb-4 fw-bold text-center" style="color:var(--wine); text-align:center;">Bangunan Tersedia untuk Booking</h2>
  <div class="row g-4" id="venue-list">
    @forelse($venues as $v)
      <!-- tampilkan card venue -->
      <div class="col-md-4">
        <div class="venue-card" data-category="{{ $v->category ?? '' }}">
          @php
            $imgRaw = is_string($v->img ?? null) ? trim($v->img) : null;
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
                }
              }
            }
            $avg = method_exists($v, 'averageRating') ? $v->averageRating() : null;
            // Fallback: use blob if file not accessible (e.g., storage:link missing)
            $imgSrc = $imgUrl;
            if (!$imgSrc && isset($v->img_blob) && $v->img_blob) {
              $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
              $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
              $imgSrc = 'data:' . $mime . ';base64,' . base64_encode($v->img_blob);
            }
          @endphp
          <img src="{{ $imgSrc ?: asset('assets/Dekorasimenarik.png') }}" alt="{{ $v->name ?? $v->nama }}">
          <span class="rating-badge"><i class="bi bi-star-fill"></i> {{ $avg !== null ? number_format($avg, 1) : '-' }}</span>
          <div class="p-3">
            <h5 class="fw-bold">{{ $v->name ?? $v->nama }}</h5>
            <div class="text-muted mb-2" style="font-size:0.98rem">{{ $v->location ?? $v->lokasi }}</div>
            <div class="mb-2" style="font-size:0.9rem">
              @php
                $count = isset($v->ratings) ? $v->ratings->count() : 0;
              @endphp
              <span class="text-warning"><i class="bi bi-star-fill"></i></span>
              <span>{{ $avg !== null ? number_format($avg, 1) : 'Belum ada rating' }}</span>
              @if($count)
                <span class="text-muted"> ({{ $count }} ulasan)</span>
              @endif
            </div>
            <p class="card-text">{{ $v->desc }}</p>
            <div class="text-muted small fw-semibold mb-1">Fasilitas</div>
            <div class="mb-2">
              @if($v->category)
                <span class='badge bg-primary me-1'>{{ $v->category }}</span>
              @endif
              @php
                $features = is_array($v->features) ? $v->features : (json_decode($v->features, true) ?: []);
              @endphp
              @foreach($features as $f)
                <span class='badge bg-secondary me-1'>{{ $f }}</span>
              @endforeach
            </div>
            @if(!is_null($v->harga))
              <div class="mb-2 fw-bold" style="color:var(--wine); font-size:1.05rem;">
                Rp {{ number_format((float) $v->harga, 0, ',', '.') }}
              </div>
            @endif
            <a href="{{ route('pemesanan', ['venue_id' => $v->id]) }}" class="btn btn-primary btn-booking" data-idx="{{ $loop->index }}">Booking Sekarang</a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="text-center text-muted py-5" style="min-height:180px; display:flex; align-items:center; justify-content:center;">
          Belum ada lokasi untuk di booking :(
        </div>
      </div>
    @endforelse
  </div>
</section>

<!-- About Section -->
<section class="about-section">
  <h2>Mengapa Memilih Kami?</h2>
  <p>Kami berkomitmen memberikan pengalaman terbaik untuk hari istimewa Anda</p>

  <div class="features">
    <div class="feature">
      <img src="{{ asset('assets/Venueberkualtias.png') }}" alt="Venue">
      <h3>Venue Berkualitas</h3>
      <p>Venue pilihan dengan standar internasional dan fasilitas lengkap</p>
    </div>

    <div class="feature">
      <img src="https://img.icons8.com/color/48/diamond.png" alt="Paket">
      <h3>Paket Fleksibel</h3>
      <p>Berbagai pilihan paket sesuai kebutuhan dan budget Anda</p>
    </div>

    <!-- Pelayanan Profesional dipindahkan ke tengah -->
    <div class="feature" style="order:2; flex-basis:100%; text-align:center;">
      <img src="https://img.icons8.com/ios-filled/50/000000/service.png" alt="Pelayanan">
      <h3>Pelayanan Profesional</h3>
      <p>Tim profesional siap membantu menjadikan acara Anda sukses</p>
    </div>

    <div class="feature">
      <img src="https://img.icons8.com/ios-filled/50/000000/food.png" alt="Catering">
      <h3>Catering Lezat</h3>
      <p>Menu catering lezat dengan variasi masakan lokal dan internasional</p>
    </div>

    <div class="feature">
      <img src="{{ asset('assets/Dekorasimenarik.png') }}" alt="Dekorasi">
      <h3>Dekorasi Menarik</h3>
      <p>Dekorasi menarik dan elegan untuk memperindah acara Anda</p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="py-4">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
      <div class="text-center text-md-start" style="transform: translateX(-8px);">
        <h3 class="mb-1">WeddingVenue</h3>
        <p class="mb-1">Mewujudkan pernikahan impian Anda bersama venue terbaik di Indonesia</p>
        <small class="text-muted d-block d-md-inline">© 2024 WeddingVenue. All rights reserved.</small>
      </div>

      <div class="mt-3 mt-md-0">
          <div class="d-flex justify-content-center justify-content-md-end align-items-center gap-3 mb-2">
          <!-- Social icons with labels to the right on larger screens -->
          <div class="social-column">
            <div class="social-item">
              <a href="https://www.instagram.com/weddlok_?igsh=YjBtaHdiMmVhM2I4" class="text-decoration-none social-link instagram" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">
                <i class="bi bi-instagram" style="font-size:1.25rem;"></i>
              </a>
              <div class="social-label">
                <div class="fw-bold">Instagram</div>
                <small class="text-muted">@weddlok_</small>
              </div>
            </div>

            <div class="social-item">
              <a href="https://www.facebook.com/share/19yE7BoFa1/" class="text-decoration-none social-link facebook" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">
                <i class="bi bi-facebook" style="font-size:1.25rem;"></i>
              </a>
              <div class="social-label">
                <div class="fw-bold">Facebook</div>
                <small class="text-muted">@weddlok</small>
              </div>
            </div>

            <div class="social-item">
              <a href="http://wa.me/628818809235" class="text-decoration-none social-link whatsapp" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">
                <i class="bi bi-whatsapp" style="font-size:1.25rem;"></i>
              </a>
              <div class="social-label">
                <div class="fw-bold">WhatsApp</div>
                <small class="text-muted">+62 881-880-9235</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Booking success popup -->
<div id="bookingSuccessOverlay" style="display:none; position:fixed; inset:0; background: rgba(0,0,0,0.6); z-index:1050; align-items:center; justify-content:center;">
  <div style="background:#fff; border-radius:14px; padding:20px 22px; max-width:380px; width:92%; box-shadow:0 18px 50px rgba(0,0,0,.25); text-align:center;">
    <div class="mx-auto mb-3" style="width:64px; height:64px; background:#dcfce7; border-radius:50%; display:flex; align-items:center; justify-content:center;">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h3 class="fw-bold mb-1" style="color:#14532d;">Venue berhasil di booking</h3>
    <p class="text-muted mb-3">Pemesanan Anda telah disimpan. Tim kami akan menghubungi Anda segera.</p>
    <div class="d-grid gap-2">
      <a id="lihatDetailBookingBtn" href="#" class="btn btn-success" style="background:#16a34a; border:none;">Lihat detail booking</a>
      <button id="closeBookingSuccessBtn" class="btn btn-outline-secondary">Tutup</button>
    </div>
  </div>
</div>

<!-- Popup Login dari login.blade.php -->
<div class="overlay-login" id="overlayLogin" style="display:none;">
  <div class="popup-login">
    <button class="close-btn-login" onclick="document.getElementById('overlayLogin').style.display='none'">&times;</button>
    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="User Icon">
    <h2>Masuk ke Akun</h2>
    <p>Masuk untuk melanjutkan booking venue pernikahan</p>
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any() && session('popup') === 'login')
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <input type="hidden" name="redirect_to" id="redirectToInput" value="">
      <input type="email" name="email" placeholder="contoh@gmail.com" required autofocus>
      <input type="password" name="password" placeholder="Masukkan Password" required>
      <button type="submit">Masuk</button>
    </form>
    <p>Belum punya akun?
      <a href="#" onclick="document.getElementById('overlayLogin').style.display='none';document.getElementById('overlayRegister').style.display='flex';return false;">Daftar di sini</a>
    </p>
  </div>
</div>

<!-- Popup Register dari register.blade.php -->
<div class="overlay-register" id="overlayRegister" style="display:none;">
  <div class="popup-register">
    <button class="close-btn-register" onclick="document.getElementById('overlayRegister').style.display='none'">&times;</button>
    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="User Icon">
    <h2>Daftar Akun</h2>
    <p>Buat akun untuk booking venue pernikahan</p>
    @if ($errors->any() && session('popup') === 'register')
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <input type="text" name="name" placeholder="Nama Lengkap" required>
      <input type="email" name="email" placeholder="contoh@gmail.com" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
      <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun?
      <a href="#" onclick="document.getElementById('overlayRegister').style.display='none';document.getElementById('overlayLogin').style.display='flex';return false;">Login di sini</a>
    </p>
  </div>
</div>

<!-- Bootstrap + App JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
