<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Bookspase</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="halaman-masuk d-flex align-items-center justify-content-center p-3">
    <div class="card kartu-masuk border-0 shadow overflow-hidden w-100">
        <div class="kepala-masuk text-center text-white p-4">
            <h2 class="fw-bolder d-flex justify-content-center align-items-center gap-3 mb-1">
                <img src="{{ asset('image/Logo.png') }}" alt="Logo" height="52"> Bookspase
            </h2>
            <div class="teks-hijau">Daftar akun untuk mulai meminjam buku</div>
        </div>

        <form action="{{ url('/daftar') }}" method="POST" enctype="multipart/form-data" class="card-body p-4">
            @csrf

            @foreach (['nama' => ['Nama', 'text'], 'nama_pengguna' => ['Username', 'text'], 'email' => ['Email', 'email'], 'password' => ['Kata sandi', 'password']] as $isian => [$label, $tipe])
                <label class="form-label fw-semibold">{{ $label }}</label>
                <input type="{{ $tipe }}" name="{{ $isian }}" value="{{ $tipe === 'password' ? '' : old($isian) }}" class="form-control @error($isian) is-invalid @enderror">
                @error($isian) <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="mb-3"></div>
            @endforeach

            <label class="form-label fw-semibold"><i class="bi bi-upload me-1"></i>Unggah KTM atau KTP</label>
            <input type="file" name="ktm" accept=".png,.pdf" class="form-control @error('ktm') is-invalid @enderror">
            @error('ktm') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-text">PNG atau JPG, maks. 2 MB.</div>

            <button class="btn btn-primary btn-lg w-100 mt-4">Daftar</button>
            <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ url('/masuk') }}" class="fw-bold">Masuk</a></p>
        </form>
    </div>
</body>
</html>
