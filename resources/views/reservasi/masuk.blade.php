@extends('layouts.app')

@section('isi')
    <div class="page-head">
        <div>
            <h2>Pesanan Masuk</h2>
            <p class="subtitle">Minta kode pengambilan dari mahasiswa, lalu masukkan untuk konfirmasi.</p>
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

                <p class="tempat">👤 Pemesan: <strong>{{ $r->user->name ?? '-' }}</strong></p>
                <p class="waktu">⏰ Batas ambil:
                    {{ $r->makanan && $r->makanan->batas_waktu ? $r->makanan->batas_waktu->format('d-m-Y H:i') : '-' }}
                </p>

                @if ($r->status == 'dipesan')
                    <form action="{{ route('reservasi.konfirmasi', $r) }}" method="POST" class="form-konfirmasi">
                        @csrf
                        <input type="text" name="kode" placeholder="Ketik kode (contoh: AYM-4821)" required>
                        <button type="submit" class="btn-primary-sm">Konfirmasi Diambil</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>Belum ada pesanan masuk.</p>
        </div>
    @endforelse
@endsection