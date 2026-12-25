@extends('layouts.app')

@section('title', $buku->judul . ' — Book Crossing Kampus')

@section('content')
    @php
        $sisa = max(0, $buku->sisaStok());
    @endphp

    <div class="mb-3">
        <a href="{{ route('katalog.index') }}" class="btn btn-sm btn-link text-decoration-none px-0">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    @if ($buku->sampul)
                        <img src="{{ asset('storage/' . $buku->sampul) }}"
                             class="img-fluid rounded w-100 object-fit-cover" style="max-height: 360px;"
                             alt="Sampul {{ $buku->judul }}">
                    @else
                        <div class="bg-secondary-subtle rounded d-flex align-items-center justify-content-center"
                             style="height: 320px;">
                            <i class="bi bi-book fs-1 text-secondary"></i>
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge text-bg-light border text-secondary">
                            {{ $buku->kategori->nama ?? 'Umum' }}
                        </span>
                        @if ($sisa > 0)
                            <span class="badge text-bg-success-subtle text-success border border-success-subtle">
                                Tersedia {{ $sisa }} dari {{ $buku->stok }}
                            </span>
                        @else
                            <span class="badge text-bg-secondary-subtle text-secondary border">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="h3 fw-semibold mb-1">{{ $buku->judul }}</h1>
                    <p class="text-muted mb-3">Penulis: {{ $buku->penulis }}</p>

                    <h2 class="h6 fw-semibold">Sinopsis</h2>
                    <p class="text-secondary mb-4" style="white-space: pre-line;">{{ $buku->sinopsis }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        @auth
                            @if (Route::has('peminjaman.store') && $sisa > 0)
                                <form method="POST" action="{{ route('peminjaman.store', $buku) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-bookmark-plus me-1"></i> Pinjam Buku
                                    </button>
                                </form>
                            @endif

                            @if (Route::has('favorit.toggle'))
                                <form method="POST" action="{{ route('favorit.toggle', $buku) }}">
                                    @csrf
                                    <button type="submit"
                                            class="btn {{ $isFavorit ? 'btn-danger' : 'btn-outline-danger' }}">
                                        <i class="bi {{ $isFavorit ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                                        {{ $isFavorit ? 'Di Favorit' : 'Tambah Favorit' }}
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn btn-primary">
                                Masuk untuk Meminjam / Favorit
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
