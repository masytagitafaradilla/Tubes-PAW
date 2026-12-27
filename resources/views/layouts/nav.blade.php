<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo" height="30" class="me-2">
            </i>Bookspase</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/katalog') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/peminjaman') }}">Peminjaman</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/favorit') }}">Favorit</a></li>

                    @if (auth()->user()->peran === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/buku') }}">Kelola Buku</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/peminjaman') }}">Data Peminjaman</a></li>
                    @endif
                </ul>

                <a class="btn btn-outline-light me-2" href="{{ url('/profil') }}">{{ auth()->user()->name }}</a>
                <form action="{{ url('/keluar') }}" method="POST">
                    @csrf
                    <button class="btn btn-light">Keluar</button>
                </form>
            @else
                <a class="btn btn-light ms-auto" href="{{ url('/masuk') }}">Masuk</a>
            @endauth
        </div>
    </div>
</nav>
