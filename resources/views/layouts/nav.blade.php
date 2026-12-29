<nav class="bg-white border-bottom py-3">
    <div class="container d-flex flex-wrap align-items-center gap-3">
        <a href="{{ url('/') }}" class="fw-bold fs-5 text-primary text-decoration-none">
            <img src="{{ asset('image/Logo.png') }}" alt="Logo" height="40" class="me-1"> Bookspase
        </a>
        <div class="dropdown">
            <button class="btn fw-semibold dropdown-toggle" data-bs-toggle="dropdown">Kategori</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ url('/') }}">Semua</a></li>
                @foreach (\App\Models\Kategori::all() as $k)
                    <li><a class="dropdown-item" href="{{ url('/?kategori=' . $k->id) }}">{{ $k->nama }}</a></li>
                @endforeach
            </ul>
        </div>
        <form action="{{ url('/') }}" class="flex-grow-1">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control rounded-pill" placeholder="Cari judul buku atau penulis...">
        </form>
        @auth
            <a href="{{ url('/favorit') }}" class="btn"><i class="bi bi-heart"></i></a>
            <a href="{{ url('/peminjaman') }}" class="btn"><i class="bi bi-bag"></i></a>
            <div class="dropdown">
                <button class="btn fw-semibold dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ url('/profil') }}">Profil</a></li>
                    @if (auth()->user()->peran === 'admin')
                        <li><a class="dropdown-item" href="{{ url('/admin/buku') }}">Kelola Buku</a></li>
                        <li><a class="dropdown-item" href="{{ url('/admin/peminjaman') }}">Data Peminjaman</a></li>
                    @endif
                    <li>
                        <form action="{{ url('/keluar') }}" method="POST">
                            @csrf
                            <button class="dropdown-item">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
            <a href="{{ url('/masuk') }}" class="btn btn-primary">Masuk</a>
        @endauth
    </div>
</nav>
