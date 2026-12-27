<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Bookspase</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="halaman-masuk d-flex align-items-center justify-content-center p-3">
    <div class="card kartu-masuk border-0 shadow overflow-hidden w-100">
        <div class="kepala-masuk text-center text-white p-4">
            <h2 class="fw-bolder d-flex justify-content-center align-items-center gap-3 mb-1">
                @if (file_exists(public_path('image/Logo.png')))
                    <img src="{{ asset('image/Logo.png') }}" alt="Logo" height="52">
                @else
                    <i class="bi bi-book"></i>
                @endif
                Bookspase
            </h2>
            <div class="teks-hijau">Silakan masuk untuk melanjutkan</div>
        </div>

        <form action="{{ url('/masuk') }}" method="POST" class="card-body p-4">
            @csrf

            <label class="form-label fw-semibold">Username</label>
            <div class="input-group input-group-lg mb-3">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" class="form-control" placeholder="Masukkan username">
            </div>

            <label class="form-label fw-semibold">Kata sandi</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="sandi" class="form-control" placeholder="Masukkan kata sandi">
                <button type="button" class="btn border" id="lihatSandi"><i class="bi bi-eye"></i></button>
            </div>

            @if ($errors->any())
                <div class="text-danger small mt-2">{{ $errors->first() }}</div>
            @endif

            <button class="btn btn-primary btn-lg w-100 mt-4"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>

            <p class="text-center mt-3">Belum punya akun? <a href="{{ url('/daftar') }}" class="fw-bold">Daftar</a></p>
            <hr>
            <div class="text-center text-muted"><i class="bi bi-info-circle me-1"></i>Bookspase</div>
        </form>
    </div>

    <script>
        document.getElementById('lihatSandi').addEventListener('click', function () {
            const sandi = document.getElementById('sandi');
            sandi.type = sandi.type === 'password' ? 'text' : 'password';
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>
