@extends('layouts.app')

@section('title', 'Katalog Buku — Book Crossing Kampus')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Katalog Buku Kampus</h1>
            <p class="text-muted mb-0 small">
                Cari buku, saring berdasarkan kategori, dan cek ketersediaan stok sebelum meminjam.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('katalog.index') }}" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="q" class="form-label small text-muted mb-1">Judul atau Penulis</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Contoh: Laravel, Desain, Novel...">
                </div>
                <div class="col-md-4">
                    <label for="kategori" class="form-label small text-muted mb-1">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ (string) request('kategori') === (string) $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if (request()->hasAny(['q', 'kategori']) && (request('q') || request('kategori')))
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    @if ($bukuList->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                <p class="mb-0 text-muted">Belum ada buku yang cocok dengan pencarian atau filter ini.</p>
            </div>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($bukuList as $buku)
                @php
                    $sisa = max(0, $buku->sisaStok());
                    $sudahFavorit = in_array($buku->id, $favoritIds, true);
                @endphp
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        @if ($buku->sampul)
                            <img src="{{ asset('storage/' . $buku->sampul) }}"
                                 class="card-img-top object-fit-cover" style="height: 210px;"
                                 alt="Sampul {{ $buku->judul }}">
                        @else
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center"
                                 style="height: 210px;">
                                <i class="bi bi-book fs-1 text-secondary"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge text-bg-light border text-secondary">
                                    {{ $buku->kategori->nama ?? 'Umum' }}
                                </span>
                                @if ($sisa > 0)
                                    <span class="badge text-bg-success-subtle text-success border border-success-subtle">
                                        Tersedia ({{ $sisa }})
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary-subtle text-secondary border">
                                        Habis
                                    </span>
                                @endif
                            </div>

                            <h2 class="h6 fw-semibold mb-1">{{ $buku->judul }}</h2>
                            <p class="small text-muted mb-2">{{ $buku->penulis }}</p>
                            <p class="small text-secondary mb-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $buku->sinopsis }}
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
                                <a href="{{ route('katalog.show', $buku) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>

                                @auth
                                    @if (Route::has('favorit.toggle'))
                                        <form method="POST" action="{{ route('favorit.toggle', $buku) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm {{ $sudahFavorit ? 'btn-danger' : 'btn-outline-secondary' }}"
                                                    title="{{ $sudahFavorit ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">
                                                <i class="bi {{ $sudahFavorit ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $bukuList->links() }}
        </div>
    @endif
@endsection
