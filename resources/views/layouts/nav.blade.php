<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ url('/') }}">
            <i class="bi bi-book-half text-primary"></i>
            <span>Book Crossing Kampus</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-semibold' : '' }}" href="{{ url('/') }}">
                        Katalog
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('favorit.*') ? 'active fw-semibold' : '' }}"
                           href="{{ Route::has('favorit.index') ? route('favorit.index') : '#' }}">
                            Favorit
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active fw-semibold' : '' }}"
                           href="{{ Route::has('peminjaman.index') ? route('peminjaman.index') : '#' }}">
                            Peminjaman Saya
                        </a>
                    </li>

                    @if (auth()->user()->peran === 'admin')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->is('admin*') ? 'active fw-semibold' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}">
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ Route::has('admin.buku.index') ? route('admin.buku.index') : '#' }}">
                                        Kelola Buku
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ Route::has('admin.peminjaman.index') ? route('admin.peminjaman.index') : '#' }}">
                                        Antrean Pinjam
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @guest
                    <a class="btn btn-outline-primary btn-sm" href="{{ Route::has('login') ? route('login') : '#' }}">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">
                            Daftar
                        </a>
                    @endif
                @else
                    <span class="small text-secondary d-none d-md-inline">
                        {{ auth()->user()->nama_pengguna ?? auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                            Keluar
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>
