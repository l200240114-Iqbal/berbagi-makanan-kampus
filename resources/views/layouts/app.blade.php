<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berbagi Makanan Kampus</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
            <header>
        <h1>Berbagi Makanan Kampus</h1>
        <a href="/makanan">Daftar Makanan</a> |
        @auth
            @if (auth()->user()->role == 'penyedia')
                <a href="/makanan/create">Tambah Makanan</a> |
            @endif
            Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }}) |
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a> |
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </header>

    <main>
        @if (session('sukses'))
            <p class="sukses">{{ session('sukses') }}</p>
        @endif

        @yield('isi')
    </main>

    <footer>
        <p>Tugas Pemrograman Web</p>
    </footer>
</body>
</html>