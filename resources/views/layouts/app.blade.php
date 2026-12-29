<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berbagi Makanan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="/makanan" class="brand">
                <span class="brand-icon">🍽️</span>
                <span>Berbagi Makanan <small>Kampus</small></span>
            </a>

            <nav class="nav-links">
                <a href="/makanan">Daftar Makanan</a>

                @auth
                    @if (auth()->user()->role == 'penyedia')
                        <a href="/makanan/create" class="nav-cta">+ Tambah Makanan</a>
                        <a href="{{ route('reservasi.masuk') }}">Pesanan Masuk</a>
                    @endif
                    @if (auth()->user()->role == 'mahasiswa')
                        <a href="{{ route('reservasi.index') }}">Pesanan Saya</a>
                    @endif
                    @if (auth()->user()->role == 'admin')
                        <a href="{{ route('admin.penyedia') }}">Persetujuan Penyedia</a>
                    @endif
                @endauth
            </nav>

            <div class="nav-user">
                @auth
                    <span class="user-pill">
                        {{ auth()->user()->name }}
                        <span class="role-tag">{{ auth()->user()->role }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        @if (session('sukses'))
            <div class="sukses">✅ {{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                <strong>⚠️ Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('isi')
    </main>

    <footer class="footer">
        <p>Berbagi Makanan Kampus &bull; Tugas Pemrograman Web</p>
    </footer>
</body>
</html>