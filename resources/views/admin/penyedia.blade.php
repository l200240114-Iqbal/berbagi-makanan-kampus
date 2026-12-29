@extends('layouts.app')

@section('isi')
    <h2>Persetujuan Penyedia</h2>

    <h3>Menunggu persetujuan ({{ $menunggu->count() }})</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Mendaftar</th>
            <th>Aksi</th>
        </tr>
        @forelse ($menunggu as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.setujui', $u) }}" method="POST" style="display:inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit">Setujui</button>
                    </form>
                    <form action="{{ route('admin.tolak', $u) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tolak dan hapus pendaftaran ini?')">Tolak</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Tidak ada penyedia yang menunggu.</td>
            </tr>
        @endforelse
    </table>

    <h3 style="margin-top:32px">Penyedia aktif ({{ $aktif->count() }})</h3>
    <table>
        <tr>
            <th>Nama</th>
            <th>Email</th>
        </tr>
        @forelse ($aktif as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">Belum ada penyedia aktif.</td>
            </tr>
        @endforelse
    </table>
@endsection