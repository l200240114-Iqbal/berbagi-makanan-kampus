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
        <a href="/makanan/create">Tambah Makanan</a>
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