<php>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan</title>
    <link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <a href="{{ route('dashboard') }}" class="back"><i class="fa fa-arrow-left"></i> Kembali</a>
        <h1>Pengaturan</h1>
        <p>Kelola preferensi dan keamanan akun anda</p>
    </header>

    <main class="container">
        <!-- Notifikasi -->
        <section class="card">
            <div class="card-header"><i class="fa fa-bell"></i> Notifikasi</div>
            <div class="card-item">
                <span>Email Notification</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <p class="desc">Terima notifikasi tracking dan update status via email</p>

            <div class="card-item">
                <span>Marketing & Promo</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <p class="desc">Terima informasi promo, diskon, dan penawaran khusus</p>

            <div class="card-item">
                <span>Newsletter</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <p class="desc">Terima newsletter mingguan dengan tips & inspirasi perjalanan</p>
        </section>

        <!-- Keamanan -->
        <section class="card">
            <div class="card-header"><i class="fa fa-lock"></i> Keamanan</div>
            <div class="card-item">
                <span>Teks</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <div class="card-item">
                <span>Teks</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
        </section>

        <!-- Privasi -->
        <section class="card">
            <div class="card-header"><i class="fa fa-shield-halved"></i> Privasi</div>
            <div class="card-item">
                <span>Teks</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <div class="card-item">
                <span>Teks</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
        </section>

        <!-- Bahasa & Wilayah -->
        <section class="card">
            <div class="card-header"><i class="fa fa-language"></i> Bahasa & Wilayah</div>
            <div class="card-item">
                <span>Teks</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
            <div class="card-item">
                <span>Teks</span>
                <label class="switch"><input type="checkbox"><span class="slider"></span></label>
            </div>
        </section>

        <!-- Zona Berbahaya -->
        <section class="card danger">
            <div class="card-header"><i class="fa fa-triangle-exclamation"></i> Zona Berbahaya</div>
            <p class="desc">Tindakan ini akan menghapus akun Anda secara permanen beserta semua data yang terkait. Tindakan ini tidak dapat dibatalkan.</p>
            <button class="btn-danger" onclick="openModal()">Hapus Akun</button>
        </section>
    </main>

    <!-- Modal -->
    <div class="modal" id="confirmModal">
        <div class="modal-content">
            <h2>Apakah anda yakin?</h2>
            <p>Tindakan ini akan menghapus akun Anda secara permanen dan tidak dapat dibatalkan.</p>
            <ul>
                <li>Informasi profil dan pengaturan</li>
                <li>Riwayat booking dan transaksi</li>
                <li>Venue favorit dan preferensi</li>
                <li>Semua data komunikasi dan pesan</li>
            </ul>
            <div class="modal-footer">
                <button onclick="closeModal()">Batalkan</button>
                <button class="btn-danger">Ya, Saya yakin</button>
            </div>
        </div>
    </div>
     <script>
        function openModal() {
            document.getElementById("confirmModal").style.display = "flex";
        }
        function closeModal() {
            document.getElementById("confirmModal").style.display = "none";
        }
    </script>
</body>
</html>
</php>
