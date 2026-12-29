@extends('layouts.app')

@section('isi')
    <div class="page-head">
        <div>
            <h2>Pesanan Saya</h2>
            <p class="subtitle">Tunjukkan kode pengambilan kepada penyedia saat mengambil makanan.</p>
        </div>
    </div>

    @forelse ($reservasis as $r)
        <div class="kartu-makanan">
            <div class="kartu-tengah">
                <div class="judul-row">
                    <h3>{{ $r->makanan->nama_makanan ?? 'Makanan dihapus' }}</h3>
                    <span class="badge {{ $r->status == 'batal' ? 'habis' : ($r->status == 'diambil' ? 'diambil' : 'tersedia') }}">
                        {{ ucfirst($r->status) }}
                    </span>
                </div>

                <p class="tempat">📍 {{ $r->makanan->nama_tempat ?? '-' }}</p>
                <p class="waktu">⏰ Batas ambil:
                    {{ $r->makanan && $r->makanan->batas_waktu ? $r->makanan->batas_waktu->format('d-m-Y H:i') : '-' }}
                </p>

                <div class="tiket-kode">
                    <span>Kode Pengambilan</span>
                    <strong>{{ $r->kode_pengambilan }}</strong>
                </div>

                @if ($r->status == 'dipesan' && $r->makanan && now() <= $r->makanan->batas_waktu)
                    <form action="{{ route('reservasi.batal', $r) }}" method="POST" style="margin-top: 10px;">
                        @csrf
                        <button type="submit" class="btn-danger-sm" onclick="return confirm('Batalkan reservasi ini?')">Batalkan Pesanan</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>Belum ada reservasi. <a href="/makanan">Lihat daftar makanan</a></p>
        </div>
    @endforelse
@endsection