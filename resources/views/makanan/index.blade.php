@extends('layouts.app')

@section('isi')
    <div class="page-head">
        <div>
            <h2>Daftar Makanan Tersedia</h2>
            <p class="subtitle">Selamatkan makanan berlebih di sekitar kampus sebelum terbuang.</p>
        </div>
    </div>

    @forelse ($makanans as $m)
        @php
            $wa = preg_replace('/[^0-9]/', '', $m->nomor_wa ?? '');
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            } elseif (str_starts_with($wa, '8')) {
                $wa = '62' . $wa;
            }
        @endphp

        <div class="kartu-makanan {{ $m->status == 'habis' ? 'is-habis' : '' }}">
            <div class="kartu-kiri">
                @if ($m->foto)
                    <img src="{{ asset('uploads/' . $m->foto) }}" alt="{{ $m->nama_makanan }}">
                @else
                    <div class="tanpa-foto">Tidak ada foto</div>
                @endif
            </div>

            <div class="kartu-tengah">
                <div class="judul-row">
                    <h3>{{ $m->nama_makanan }}</h3>
                    <span class="badge {{ $m->status }}">{{ ucfirst($m->status) }}</span>
                </div>

                <p class="tempat">{{ $m->nama_tempat }}</p>

                <div class="meta-row">
                    <p class="harga">
                        {{ $m->harga == 0 ? 'Gratis' : 'Rp ' . number_format($m->harga, 0, ',', '.') }}
                    </p>
                    <p class="waktu">Ambil sebelum {{ $m->batas_waktu->format('d-m-Y H:i') }}</p>
                </div>

                <div class="kontak-row">
                    @if ($m->link_maps)
                        <a href="{{ $m->link_maps }}" target="_blank" rel="noopener" class="chip-link">
                            Lihat Lokasi (Google Maps)
                        </a>
                    @endif

                    @if ($m->nomor_wa)
                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="chip-link">
                            WhatsApp: {{ $m->nomor_wa }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="kartu-kanan">
                <p class="sisa">Sisa <strong>{{ $m->jumlah }}</strong> porsi</p>

                <div class="aksi-vertikal">
                    <a href="{{ route('makanan.show', $m) }}" class="btn-outline-sm">Detail</a>

                    @if (auth()->check() && auth()->user()->role == 'mahasiswa' && $m->status == 'tersedia' && $m->jumlah > 0 && now() <= $m->batas_waktu)
                        <form action="{{ route('reservasi.store', $m) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-reservasi">Reservasi</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>Belum ada data makanan yang dibagikan.</p>
        </div>
    @endforelse
@endsection