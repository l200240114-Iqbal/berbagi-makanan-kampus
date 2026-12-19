@extends('layouts.app')

@section('isi')
    <h2>Daftar Akun</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <label>Password (minimal 6 karakter)</label>
        <input type="password" name="password">

        <label>Ulangi password</label>
        <input type="password" name="password_confirmation">

        <label>Daftar sebagai</label>
        <select name="role">
            <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa (pengambil makanan)</option>
            <option value="penyedia" {{ old('role') == 'penyedia' ? 'selected' : '' }}>Penyedia (tempat makan)</option>
        </select>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
@endsection