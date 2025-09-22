<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Loading Screen</title>
<link rel="stylesheet" href="{{ asset('css/loading.css') }}">
</head>
<body>
<div class="loading-container">
    <img src="{{ asset('assets/Screenshot (test).png') }}" alt="Deskripsi">
    <div class="heart">❤️</div>
    <div class="loading-text">WeddLock</div>
</div>
    <script>
        setTimeout(function(){
            window.location.href = "{{ url('/dashboard') }}";
        }, 5000); // 5 detik sebelum pindah ke halaman utama
    </script>
</body>
</html>
