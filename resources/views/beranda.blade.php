@extends('layouts.app')

@section('content')
@if (!$cari && !$kategori)
    @auth
        <h2 class="fw-bold">Selamat datang, {{ auth()->user()->name }}!</h2>
    @endauth

    <div class="banner p-5 my-3 d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-light text-primary">PERPUSTAKAAN DIGITAL</span>
            <h1 class="display-4 fw-bolder my-3">Buku bagus,<br><span class="text-primary">cerita baru.</span></h1>
            <p>Temukan bacaan favoritmu, intip sinopsisnya, dan pinjam buku dengan mudah.</p>
            <a href="#katalog" class="btn btn-primary">Jelajahi Katalog <i class="bi bi-arrow-right"></i></a>
        </div>
        <i class="bi bi-book text-primary d-none d-md-block ikon-banner"></i>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($statistik as [$label, $jumlah, $ikon])
            <div class="col-6 col-lg-3">
                <div class="kartu-statistik text-white p-3 d-flex justify-content-between">
                    <div><h3 class="fw-bold mb-0">{{ $jumlah }}</h3>{{ $label }}</div>
                    <i class="bi bi-{{ $ikon }} fs-4"></i>
                </div>
            </div>
        @endforeach
    </div>
@endif

<h3 class="fw-bold" id="katalog">Koleksi Buku</h3>
<p class="fw-semibold">{{ $daftarBuku->count() }} buku</p>

<div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
    @forelse ($daftarBuku as $buku)
        <div class="col">
            <div class="card h-100 p-2 rounded-4">
                <div class="sampul warna-{{ $buku->id % 6 }}">{{ $buku->judul }}</div>
                <div class="card-body px-1 d-flex flex-column">
                    @if ($buku->stok > $buku->dipinjam)
                        <span class="badge text-bg-success align-self-start">Tersedia</span>
                    @else
                        <span class="badge text-bg-danger align-self-start">Stok habis</span>
                    @endif
                    <h6 class="fw-bold mt-2 mb-1">{{ $buku->judul }}</h6>
                    <small class="text-muted mb-3">{{ $buku->penulis }}</small>
                    <a href="{{ url('/buku/' . $buku->id) }}" class="btn btn-outline-primary btn-sm mt-auto"><i class="bi bi-eye me-1"></i>Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p>Buku tidak ditemukan.</p>
    @endforelse
</div>
@endsection
