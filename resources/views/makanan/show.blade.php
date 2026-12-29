@extends('layouts.app')

@section('isi')
    <div class="page-head">
        <div>
            <h2>Detail Makanan</h2>
            <p class="subtitle">Informasi lengkap makanan yang dibagikan.</p>
        </div>
    </div>

    @php
        $wa = preg_replace('/[^0-9]/', '', $makanan->nomor_wa ?? '');
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        } elseif (str_starts_with($wa, '8')) {
            $wa = '62' . $wa;
        }
    @endphp

    <div class="kartu-makanan" style="align-items: flex-start;">
        <div class="kartu-kiri">
            @if ($makanan->foto)
                <img src="{{ asset('uploads/' . $makanan->foto) }}" alt="{{ $makanan->nama_makanan }}" style="width: 180px; height: 180px;">
            @else
                <div class="tanpa-foto" style="width: 180px; height: 180px;">Tidak ada foto</div>
            @endif
        </div>

        <div class="kartu-tengah">
            <div class="judul-row">
                <h3>{{ $makanan->nama_makanan }}</h3>
                <span class="badge {{ $makanan->status }}">{{ ucfirst($makanan->status) }}</span>
            </div>

            <p class="tempat">{{ $makanan->nama_tempat }}</p>

            <div class="meta-row">
                <p class="harga">
                    {{ $makanan->harga == 0 ? 'Gratis' : 'Rp ' . number_format($makanan->harga, 0, ',', '.') }}
                </p>
                <p class="waktu">Batas ambil: {{ $makanan->batas_waktu->format('d-m-Y H:i') }}</p>
            </div>

            <p class="sisa">Sisa porsi: <strong>{{ $makanan->jumlah }} porsi</strong></p>

            <div class="kontak-row">
                @if ($makanan->link_maps)
                    <a href="{{ $makanan->link_maps }}" target="_blank" rel="noopener" class="chip-link">
                        Lihat Lokasi (Google Maps)
                    </a>
                @endif

                @if ($makanan->nomor_wa)
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="chip-link">
                        WhatsApp: {{ $makanan->nomor_wa }}
                    </a>
                @endif
            </div>
        </div>

        <div class="kartu-kanan">
            <div class="aksi-vertikal">
                @if (auth()->check() && auth()->user()->role == 'mahasiswa' && $makanan->status == 'tersedia' && $makanan->jumlah > 0 && now() <= $makanan->batas_waktu)
                    <form action="{{ route('reservasi.store', $makanan) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-reservasi" style="width: 100%;">Reservasi</button>
                    </form>
                @endif

                <a href="/makanan" class="btn-outline-sm" style="width: 100%;">Kembali</a>
            </div>
        </div>
    </div>
@endsection