<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Saya</title>
  <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
<body>
  <!-- HEADER -->
  <header>
    <a href="{{ route('dashboard') }}" class="back-btn">← kembali</a>
    <div class="header-center">
      <h2>Profil saya</h2>
      <span>Kelola informasi dan preferensi akun anda</span>
    </div>
  </header>
@if (session('success'))
  <div style="max-width:800px;margin:10px auto;background:#d1e7dd;color:#0f5132;border:1px solid #badbcc;border-radius:6px;padding:10px 12px;">
    {{ session('success') }}
  </div>
@endif
@if ($errors->any())
  <div style="max-width:800px;margin:10px auto;background:#f8d7da;color:#842029;border:1px solid #f5c2c7;border-radius:6px;padding:10px 12px;">
    <ul style="margin:0;padding-left:18px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

  <!-- PROFILE INFO & STATS IN ONE CONTAINER -->
  <div class="profile-main-container">
    <div class="profile-container">
      <!-- Foto Profil bisa diedit -->
      <div style="position:relative; display:inline-block;">
        <img id="profilePicImg" src="{{ $profile->avatar_url }}" alt="Foto Profil" class="profile-pic-img" style="width:80px; height:80px; border-radius:50%; object-fit:cover;">
        <label for="avatarInput" style="position:absolute; right:0; bottom:0; background:#fff; border-radius:50%; padding:4px; cursor:pointer; box-shadow:0 1px 4px rgba(0,0,0,0.12);">
          <img src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/icons/pencil.svg" alt="Edit Foto" style="width:18px; height:18px;">
        </label>
              </div>
      <!-- Username bisa diedit -->
      <div style="display:flex; align-items:center; justify-content:center; gap:6px; margin-top:10px;">
        <input type="text" id="mainUsername" value="{{ $user->name }}" readonly style="font-size:18px; font-weight:bold; border:none; background:transparent; text-align:center; width:110px;">
        <button id="saveUsernameBtn" onclick="saveUsernameEdit()" style="display:none; background:#28a745; color:white; border:none; border-radius:6px; padding:2px 10px; font-size:13px; cursor:pointer;">Simpan</button>
      </div>
      @if($user->role === 'admin')
      <div class="member-badge">⭐ Admin</div>
      @endif
      <!-- Email terhubung dengan informasi personal -->
      <div class="email" id="mainEmail" style="font-size:14px; color:gray; margin-top:10px;">{{ $user->email }}</div>
      <div class="joined">Bergabung sejak 26 Agustus 2025</div>
      <!-- STATS tanpa kotak -->
      <div class="stats" style="background: none; box-shadow: none; padding: 0; gap: 30px;">
        <div>
          <h3 style="margin:0; font-size:20px; color:#eb2323;">0</h3>
          <p style="margin:5px 0 0; font-size:14px;">Total Booking</p>
        </div>
        <div>
          <h3 style="margin:0; font-size:20px; color:#28a745;">0</h3>
          <p style="margin:5px 0 0; font-size:14px;">Selesai</p>
        </div>
        <div>
          <h3 style="margin:0; font-size:20px; color:#007bff;">0</h3>
          <p style="margin:5px 0 0; font-size:14px;">Favorit</p>
        </div>
      </div>
    </div>
  </div>

  <!-- STATISTIK -->
  <div class="statistik">
    <div class="item">
      <span>Total Pengeluaran</span>
      <span class="highlight">Rp 0</span>
    </div>
    <div class="item">
      <span>Booking Terbaru</span>
      <span>Belum Ada</span>
    </div>
    <div class="item">
      <span>Status Member</span>
      @if($user->role === 'admin')
      <span class="member-badge">Admin</span>
      @endif
    </div>
  </div>

  <!-- TABS -->
  <div class="tabs">
    <div class="tab active" onclick="switchTab('personal')">Informasi Personal</div>
    @if($user->role === 'user')
    <div class="tab" onclick="switchTab('aktivitas')">Aktivitas</div>
    @endif
  </div>

  <!-- TAB CONTENT -->
  <div id="personal" class="tab-content active">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <h3>Informasi Personal</h3>
      <!-- Edit icon di kanan atas -->
      <button id="editBtn" onclick="enableEdit()" style="background:none; border:none; cursor:pointer;">
        <img src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/icons/pencil-square.svg" alt="Edit" style="width:22px; height:22px;">
      </button>
    </div>
    <form id="profileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="personal-info">
      <div class="info-group">
        <label>Nama Lengkap</label>
        <input type="text" id="namaInput" name="name" value="{{ old('name', $user->name) }}" readonly>
      </div>
      <div class="info-group">
        <label>Email</label>
        <input type="text" id="emailInput" name="email" value="{{ old('email', $user->email) }}" readonly>
      </div>
      <div class="info-group">
        <label>Nomor Telepon</label>
        <input type="text" id="telpInput" name="phone" value="{{ old('phone', $profile->phone) }}" readonly>
      </div>
      <div class="info-group">
        <label>Tanggal Lahir</label>
        <input type="date" id="lahirInput" name="birth_date" value="{{ old('birth_date', optional($profile->birth_date)->format('Y-m-d')) }}" readonly>
      </div>
      <div class="info-group full">
        <label>Alamat</label>
        <input type="text" id="alamatInput" name="address" value="{{ old('address', $profile->address) }}" readonly>
      </div>
      <div class="info-group full">
        <label>Bio</label>
        <input type="text" id="bioInput" name="bio" value="{{ old('bio', $profile->bio) }}" readonly>
      </div>
      <div class="info-group full">
        <label>Foto Profil</label>
        <input type="file" id="avatarInput" name="avatar" accept="image/*" onchange="previewImage(event); document.getElementById('profileForm').submit();">
      </div>
    </div>
    <!-- Tombol simpan & batal muncul saat edit -->
    <div id="editActions" style="display:none; margin-top:18px; text-align:right;">
      <button type="submit" form="profileForm" style="background:#28a745; color:white; border:none; border-radius:6px; padding:7px 18px; margin-right:8px; cursor:pointer;">Simpan</button>
      <button onclick="cancelEdit()" type="button" style="background:#eb2323; color:white; border:none; border-radius:6px; padding:7px 18px; cursor:pointer;">Batal</button>
    </div>
    </form>
  </div>


  @if($user->role === 'user')
  <div id="aktivitas" class="tab-content">
  <div class="activity-box">
    <h3>Booking Terbaru</h3>
    <div class="empty-booking">Belum ada booking yang dibuat</div>
  </div>

  <div class="activity-box">
    <h3>Pencapaian</h3>
    <div class="achievement-card">
      <div class="title">First Booking</div>
      <div class="subtitle">Booking pertama berhasil</div>
    </div>
  </div>
</div>
@endif

  <script src="{{ asset('js/profile.js') }}"></script>
</body>
</html>
