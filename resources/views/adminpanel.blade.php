<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <meta name="base-url" content="{{ url('/') }}">

  <!-- Admin Panel CSS -->
  <link rel="stylesheet" href="{{ asset('css/adminpanel.css') }}">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="{{ route('dashboard') }}" class="nav-link text-dark">&larr; Kembali ke Beranda</a>
      <div class="flex-grow-1 text-center">
        <h3 class="fw-bold m-0">Admin Panel</h3>
      </div>
      <div style="width:120px"></div>
    </div>
  </nav>

  <div class="container py-4">
    <!-- Flash Messages -->
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <!-- Title -->
    <div class="text-center mb-4">
      <h3 class="fw-bold">Admin Dashboard</h3>
      <p class="text-muted">Kelola venue, booking, dan Crud Users dari satu tempat</p>
    </div>

    <!-- Tabs -->
    <ul id="adminTabs" class="nav nav-pills justify-content-center mb-4 admin-tabs">
      <li class="nav-item"><a class="nav-link active" data-tab="venue">Venue Management</a></li>
      <li class="nav-item"><a class="nav-link" data-tab="booking">Booking Management</a></li>
      <li class="nav-item"><a class="nav-link" data-tab="crud">User Management</a></li>
    </ul>

    <!-- Venue Management Section (existing content) -->
    <section id="section-venue" class="panel-section active">
      <!-- Statistic Cards -->
      @php
        $totalVenues = $venues->count();
        $totalAvg = 0;
        $countVenuesWithRating = 0;
        foreach($venues as $v) {
          $avg = method_exists($v, 'averageRating') ? $v->averageRating() : null;
          if ($avg !== null) {
            $totalAvg += $avg;
            $countVenuesWithRating++;
          }
        }
        $overallAvg = $countVenuesWithRating > 0 ? $totalAvg / $countVenuesWithRating : 0;
      @endphp
      <div class="row g-3 mb-4 text-center justify-content-center">
        <div class="col-md-3">
          <div class="card card-stat p-3">
            <i class="bi bi-calendar3 fs-4 text-primary"></i>
            <h5 class="mt-2">Total Venue</h5>
            <p class="fs-4 fw-bold">{{ $totalVenues }}</p>
          </div>
        </div>
                <div class="col-md-3">
          <div class="card card-stat p-3">
            <i class="bi bi-star-fill fs-4 text-warning"></i>
            <h5 class="mt-2">Rating Rata-rata</h5>
            <p class="fs-4 fw-bold">{{ number_format($overallAvg, 1) }}</p>
          </div>
        </div>
      </div>

      <!-- Search & Add Venue -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <input type="text" id="searchVenueAdmin" class="form-control w-50" placeholder="Cari venue...">
        <button class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#modalTambahVenue"><i class="bi bi-plus-lg"></i> Tambah Venue</button>
      </div>

      <!-- Modal Tambah Venue -->
      <div class="modal fade" id="modalTambahVenue" tabindex="-1" aria-labelledby="modalTambahVenueLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form id="formTambahVenue" method="POST" action="{{ route('venue.store') }}" enctype="multipart/form-data">
              @csrf
              <div class="modal-header">
                <h5 class="modal-title" id="modalTambahVenueLabel">Tambah Venue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Nama Venue</label>
                  <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Lokasi</label>
                  <input type="text" name="location" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Deskripsi</label>
                  <textarea name="desc" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Harga (Rp)</label>
                  <input type="number" name="price" class="form-control" min="0" step="1000">
                </div>
                <div class="mb-3">
                  <label class="form-label">Gambar</label>
                  <input type="file" name="img" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Kategori</label>
                  <select name="category" class="form-select" required>
                    <option value="" disabled selected>Pilih kategori</option>
                    <option value="Indoor">Indoor</option>
                    <option value="Outdoor">Outdoor</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Fitur (pisahkan dengan koma)</label>
                  <input type="text" name="features" class="form-control">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tambah Venue</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Venue Cards -->
      <div class="row g-4" id="venue-list">
        @php
          $venues = isset($venues) ? $venues : \App\Models\Venue::all();
        @endphp
        @forelse($venues as $v)
          <div class="col-md-4">
            <div class="venue-card">
              @php
                $imgRaw = isset($v->img) ? (is_string($v->img) ? trim($v->img) : $v->img) : null;
                $imgUrl = null;
                if (is_string($imgRaw) && $imgRaw !== '') {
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
              // Fallback: gunakan blob jika file tidak dapat diakses (mis. storage:link belum dibuat)
              $imgSrc = $imgUrl;
              if (!$imgSrc && isset($v->img_blob) && $v->img_blob) {
                $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
                $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
                $imgSrc = 'data:' . $mime . ';base64,' . base64_encode($v->img_blob);
              }
              $avg = method_exists($v, 'averageRating') ? $v->averageRating() : null;
              $count = isset($v->ratings) ? $v->ratings->count() : 0;
              @endphp
              <img src="{{ $imgSrc ?: asset('assets/Dekorasimenarik.png') }}" alt="{{ isset($v->name) ? $v->name : (isset($v->nama) ? $v->nama : '') }}">
              <span class="rating-badge"><i class="bi bi-star-fill"></i> {{ $avg !== null ? number_format($avg, 1) : '-' }}</span>
              <div class="p-3">
                <h5 class="fw-bold">{{ isset($v->name) ? $v->name : (isset($v->nama) ? $v->nama : '') }}</h5>
                <div class="text-muted mb-2" style="font-size:0.98rem">{{ isset($v->location) ? $v->location : (isset($v->lokasi) ? $v->lokasi : '') }}</div>
                <div class="mb-2" style="font-size:0.9rem">
                  <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                  <span>{{ $avg !== null ? number_format($avg, 1) : 'Belum ada rating' }}</span>
                  @if($count)
                    <span class="text-muted"> ({{ $count }} ulasan)</span>
                  @endif
                </div>
                <p class="card-text">{{ $v->desc }}</p>
                <hr class="my-2">
                <div class="text-muted small fw-semibold mb-1">Fasilitas</div>
                <div class="mb-2">
                  @if($v->category)
                    <span class='badge bg-primary me-1'>{{ $v->category }}</span>
                  @endif
                  @php
                    $features = is_array($v->features) ? $v->features : (json_decode($v->features, true) ?: (is_string($v->features) ? explode(',', $v->features) : []));
                  @endphp
                  @foreach($features as $f)
                    <span class='badge bg-secondary me-1'>{{ $f }}</span>
                  @endforeach
                </div>
                <hr class="my-2">
                <div class="mb-2 fw-bold" style="color:var(--maroon); font-size:1.05rem;">
                  Rp {{ number_format((float) (isset($v->price) ? $v->price : (isset($v->harga) ? $v->harga : 0)), 0, ',', '.') }}
                </div>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-warning btn-sm" data-action="edit" data-id="{{ $v->id }}" data-name="{{ isset($v->name) ? $v->name : (isset($v->nama) ? $v->nama : '') }}" data-location="{{ isset($v->location) ? $v->location : (isset($v->lokasi) ? $v->lokasi : '') }}" data-desc="{{ $v->desc }}" data-price="{{ isset($v->price) ? $v->price : (isset($v->harga) ? $v->harga : '') }}" data-features="{{ is_array($v->features) ? implode(',', $v->features) : $v->features }}" data-category="{{ $v->category ?? '' }}"><i class="bi bi-pencil"></i> Edit</button>
                  <button type="button" class="btn btn-danger btn-sm" data-action="delete" data-id="{{ $v->id }}" data-name="{{ isset($v->name) ? $v->name : (isset($v->nama) ? $v->nama : '') }}"><i class="bi bi-trash"></i> Hapus</button>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center text-muted">Tidak ada venue.</div>
        @endforelse
      </div>

      <!-- Edit Venue Modal -->
      <div class="modal fade" id="modalEditVenue" tabindex="-1" aria-labelledby="modalEditVenueLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form id="formEditVenue" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditVenueLabel">Edit Venue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Nama Venue</label>
                  <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Lokasi</label>
                  <input type="text" name="location" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Deskripsi</label>
                  <textarea name="desc" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Harga (Rp)</label>
                  <input type="number" name="price" class="form-control" min="0" step="1000">
                </div>
                <div class="mb-3">
                  <label class="form-label">Ganti Gambar (opsional)</label>
                  <input type="file" name="img" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Kategori</label>
                  <select name="category" class="form-select" required>
                    <option value="" disabled selected>Pilih kategori</option>
                    <option value="Indoor">Indoor</option>
                    <option value="Outdoor">Outdoor</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Fitur (pisahkan dengan koma)</label>
                  <input type="text" name="features" class="form-control">
                </div>
                <!-- HAPUS seluruh blok fasilitas di sini -->
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Delete Confirmation Modal -->
      <div class="modal fade" id="modalDeleteVenue" tabindex="-1" aria-labelledby="modalDeleteVenueLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form id="formDeleteVenue" method="POST">
              @csrf
              @method('DELETE')
              <div class="modal-header">
                <h5 class="modal-title" id="modalDeleteVenueLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p>Yakin untuk menghapus venue <strong id="deleteVenueName"></strong>?</p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Booking Management Section -->
    <section id="section-booking" class="panel-section">
      @php
      $stats = isset($bookingStats) ? $bookingStats : ['total'=>0,'pending'=>0,'confirmed'=>0,'completed'=>0,'revenue'=>0];
      @endphp
      <div class="row g-3 mb-4 booking-dashboard text-center">
        <div class="col-6 col-md-2"><div class="card p-3"><h5>Total Booking</h5><div class="fs-4 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-6 col-md-2"><div class="card p-3"><h5>Pending</h5><div class="fs-4 fw-bold">{{ $stats['pending'] }}</div></div></div>
        <div class="col-6 col-md-2"><div class="card p-3"><h5>Dikonfirmasi</h5><div class="fs-4 fw-bold">{{ $stats['confirmed'] }}</div></div></div>
        <div class="col-6 col-md-2"><div class="card p-3"><h5>Selesai</h5><div class="fs-4 fw-bold">{{ $stats['completed'] }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><h5>Total Revenue</h5><div class="fs-5 fw-bold text-success">Rp {{ number_format((float)$stats['revenue'],0,',','.') }}</div></div></div>
      </div>

      <div class="booking-list">
        @php
        $list = isset($bookings) ? $bookings : \App\Models\Pemesanan::with(['venue','user'])->latest()->take(20)->get();
        @endphp
        @forelse($list as $b)
          <div class="card mb-3 p-3">
            <div class="d-flex gap-3 align-items-start">
              <div style="width:120px; height:80px; overflow:hidden; border-radius:8px; background:#f7f7f7;">
                @if($b->venue)
                  @php
                    $imgRaw = is_string($b->venue->img ?? null) ? trim($b->venue->img) : null;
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
                    if (!$imgUrl && !empty($b->venue->img_blob)) {
                      $ext = is_string($imgRaw) ? strtolower(pathinfo($imgRaw, PATHINFO_EXTENSION)) : '';
                      $mime = ($ext === 'png') ? 'image/png' : 'image/jpeg';
                      $imgUrl = 'data:' . $mime . ';base64,' . base64_encode($b->venue->img_blob);
                    }
                    $imgSrc = $imgUrl ?: asset('assets/Dekorasimenarik.png');
                  @endphp
                  <img src="{{ $imgSrc }}" alt="{{ $b->venue->name ?? $b->venue->nama ?? 'Venue' }}" style="width:100%; height:100%; object-fit:cover;">
                @endif
              </div>
              <div class="flex-grow-1">
                <h5 class="mb-1">{{ $b->venue->name ?? $b->venue->nama ?? 'Venue' }} - {{ $b->venue->lokasi ?? $b->venue->location ?? '-' }}</h5>
                <div class="text-muted small">Booking ID: #{{ $b->id }}</div>
                <div class="mt-2 small">
                  <b>Customer:</b> {{ $b->nama }} | <b>Email:</b> {{ $b->email }} | <b>Telepon:</b> {{ $b->telepon }}<br>
                  <b>Tanggal:</b> {{ \Carbon\Carbon::parse($b->tanggal_acara)->translatedFormat('d M Y') }} | <b>Waktu:</b> {{ \Carbon\Carbon::parse($b->waktu_acara)->format('H:i') }} | <b>Tamu:</b> {{ $b->jumlah_tamu }} | <b>Paket:</b> {{ $b->paket }}
                </div>
              </div>
              <div class="text-end" style="min-width:210px;">
                @php
                  $status = strtolower($b->status);
                  $label = 'Pending'; $badge = 'bg-warning-subtle text-warning-emphasis';
                  if(in_array($status,['confirmed','dikonfirmasi'])) { $label='Dikonfirmasi'; $badge='bg-success-subtle text-success-emphasis'; }
                  elseif(in_array($status,['cancelled','dibatalkan'])) { $label='Dibatalkan'; $badge='bg-danger-subtle text-danger-emphasis'; }
                  elseif(in_array($status,['completed','selesai'])) { $label='Selesai'; $badge='bg-primary-subtle text-primary-emphasis'; }
                @endphp
                <div class="mb-2"><span class="badge {{ $badge }} px-3 py-2">{{ $label }}</span></div>
                <div class="fw-bold mb-2">Rp {{ number_format((float)$b->total_harga,0,',','.') }}</div>
                <div class="d-flex gap-2 justify-content-end">
                  @php
                    $params = [
                      'booking_id' => $b->id,
                      'trans_id' => 'WV'.$b->id,
                      'venue_uuid' => $b->venue->venue_uuid ?? '',
                      'tanggal' => \Carbon\Carbon::parse($b->tanggal_acara)->translatedFormat('d M Y'),
                      'waktu' => \Carbon\Carbon::parse($b->waktu_acara)->format('H:i'),
                      'tamu' => $b->jumlah_tamu,
                      'nama' => $b->nama,
                      'email' => $b->email,
                      'telepon' => $b->telepon,
                      'tanggal_booking' => $b->created_at->format('d M Y'),
                      'harga_paket' => $b->harga_paket ?? $b->total_harga,
                      'metode' => $b->metode ?? 'transfer',
                      'total' => $b->total_harga,
                      'admin_view' => 'true',
                    ];
                    $detailUrl = url('bookingdetail') . '?' . http_build_query($params);
                  @endphp
                  <a href="{{ $detailUrl }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i> Detail</a>

                  @if(!in_array($status, ['confirmed', 'dikonfirmasi', 'cancelled', 'dibatalkan', 'completed', 'selesai']))
                    <form method="POST" action="{{ route('admin.booking.confirm', $b) }}" onsubmit="return confirm('Konfirmasi booking #{{ $b->id }}?')">
                      @csrf
                      <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-check2"></i> Konfirmasi
                      </button>
                    </form>
                    <form method="POST" action="{{ route('admin.booking.cancel', $b) }}" onsubmit="return confirm('Batalkan booking #{{ $b->id }}?')">
                      @csrf
                      <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x"></i> Batalkan
                      </button>
                    </form>
                  @elseif(in_array($status, ['confirmed', 'dikonfirmasi', 'cancelled', 'dibatalkan']))
                    <form method="POST" action="{{ route('admin.booking.complete', $b) }}" onsubmit="return confirm('Selesaikan booking #{{ $b->id }}?')">
                      @csrf
                      <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check-circle"></i> Selesai
                      </button>
                    </form>
                  @elseif(in_array($status, ['completed', 'selesai']))
                    <span class="text-success small">
                      <i class="bi bi-check-circle-fill"></i> Booking Selesai
                    </span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="text-center text-muted">Belum ada booking.</div>
        @endforelse
      </div>
    </section>

    <!-- CRUD Management Section -->
    <section id="section-crud" class="panel-section">
      <div id="crudSection">
        <header class="text-center">
          <h4>User Management System</h4>
          <p>Kelola data Users</p>
        </header>


        <!-- USERS SECTION -->
        <div id="users" class="section active">
          <div class="dashboard d-flex gap-3 justify-content-center flex-wrap">
            <div class="card card-stat p-3" style="min-width: 250px;">
              <h5>Total Users</h5>
              <p class="fs-4 fw-bold">{{ $totalUsers ?? 0 }}</p>
            </div>
            <div class="card card-stat p-3" style="min-width: 250px;">
              <h5>Active Users</h5>
              <p class="fs-4 fw-bold">{{ $activeUsers ?? 0 }}</p>
            </div>
          </div>
          <div class="search-bar">
            <input type="text" id="searchUserAdmin" class="form-control" placeholder="Cari user (nama atau email)..." style="max-width:360px;">
          </div>
          @forelse($users as $user)
          <div class="user-card">
            @php
              $isActive = $user->last_login_at && $user->last_login_at->gt(now()->subDays(30));
            @endphp
            <h5>{{ $user->name }} <span class="status {{ $isActive ? 'active-status' : 'inactive-status' }}">{{ $isActive ? 'active' : 'inactive' }}</span></h5>
            <p class="mb-1">Email: {{ $user->email }}</p>
            <p class="mb-1">Phone: {{ optional($user->profile)->phone ?? '-' }}</p>
            <p class="mb-1">Last Login: {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->format('Y-m-d') : '-' }}</p>
            <p class="mb-0">Join Date: {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('Y-m-d') : '-' }}</p>
          </div>
          @empty
          <div class="text-center text-muted">Belum ada user.</div>
          @endforelse
        </div>



              </div>
    </section>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/adminpanel.js') }}"></script>
</body>
</html>
