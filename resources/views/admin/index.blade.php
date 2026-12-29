@extends('layouts.app')

@section('isi')
    <div class="page-head">
        <div>
            <h2>Persetujuan Penyedia</h2>
            <p class="subtitle">Setujui calon penyedia baru dan kelola status penyedia yang sudah aktif.</p>
        </div>
    </div>

    <h3 style="margin-top: 20px;">Menunggu persetujuan ({{ $menunggu->count() }})</h3>

    @forelse ($menunggu as $u)
        <div class="kartu-makanan">
            <div class="kartu-tengah">
                <div class="judul-row">
                    <h3>{{ $u->name }}</h3>
                    <span class="badge habis">Menunggu</span>
                </div>
                <p class="tempat">{{ $u->email }}</p>
                <p class="waktu">Mendaftar: {{ $u->created_at->format('d-m-Y H:i') }}</p>
            </div>
            <div class="kartu-kanan">
                <div class="aksi-vertikal">
                    <form action="{{ route('admin.setujui', $u) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-reservasi" style="width:100%;">Setujui</button>
                    </form>
                    <form action="{{ route('admin.tolak', $u) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-danger-sm" style="width:100%;"
                            onclick="return confirm('Tolak pendaftaran penyedia ini?')">Tolak</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>Tidak ada penyedia yang menunggu.</p>
        </div>
    @endforelse

    <h3 style="margin-top: 30px;">Penyedia aktif ({{ $aktif->count() }})</h3>

    @forelse ($aktif as $u)
        <div class="kartu-makanan">
            <div class="kartu-tengah">
                <div class="judul-row">
                    <h3>{{ $u->name }}</h3>
                    <span class="badge tersedia">Aktif</span>
                </div>
                <p class="tempat">{{ $u->email }}</p>
            </div>
            <div class="kartu-kanan">
                <form action="{{ route('admin.nonaktifkan', $u) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-danger-sm"
                        onclick="return confirm('Nonaktifkan penyedia ini? Postingan tetap tersimpan.')">Nonaktifkan</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>Belum ada penyedia aktif.</p>
        </div>
    @endforelse

    @if ($nonaktif->count() > 0)
        <h3 style="margin-top: 30px;">Penyedia nonaktif ({{ $nonaktif->count() }})</h3>

        @foreach ($nonaktif as $u)
            <div class="kartu-makanan is-habis">
                <div class="kartu-tengah">
                    <div class="judul-row">
                        <h3>{{ $u->name }}</h3>
                        <span class="badge habis">Nonaktif</span>
                    </div>
                    <p class="tempat">{{ $u->email }}</p>
                </div>
                <div class="kartu-kanan">
                    <form action="{{ route('admin.aktifkan', $u) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-outline-sm">Aktifkan Kembali</button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection