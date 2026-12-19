@extends('layouts.app')

@section('isi')
    <h2>Daftar Makanan Tersedia</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Makanan</th>
            <th>Tempat</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Batas Ambil</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse ($makanans as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($m->foto)
                        <img src="{{ asset('uploads/' . $m->foto) }}" width="80">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $m->nama_makanan }}</td>
                <td>{{ $m->nama_tempat }}</td>
                <td>{{ $m->jumlah }}</td>
                <td>{{ $m->harga == 0 ? 'Gratis' : 'Rp ' . number_format($m->harga, 0, ',', '.') }}</td>
                <td>{{ $m->batas_waktu->format('d-m-Y H:i') }}</td>
                <td>{{ $m->status }}</td>
                <td>
                    <a href="{{ route('makanan.show', $m) }}">Detail</a>
                    @auth
                        @if (auth()->id() == $m->user_id)
                            | <a href="{{ route('makanan.edit', $m) }}">Edit</a> |
                            <form action="{{ route('makanan.destroy', $m) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        @endif
                    @endauth
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Belum ada data makanan.</td>
            </tr>
        @endforelse
    </table>
@endsection