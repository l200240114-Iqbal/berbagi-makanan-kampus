@extends('layouts.app')

@section('isi')
    <h2>Detail Makanan</h2>
    @if ($makanan->foto)
    <img src="{{ asset('uploads/' . $makanan->foto) }}" width="250">
@endif
    <p>Makanan: {{ $makanan->nama_makanan }}</p>
    <p>Tempat: {{ $makanan->nama_tempat }}</p>
    <p>Jumlah: {{ $makanan->jumlah }} porsi</p>
    <p>Harga: {{ $makanan->harga == 0 ? 'Gratis' : 'Rp ' . number_format($makanan->harga, 0, ',', '.') }}</p>
    <p>Batas ambil: {{ $makanan->batas_waktu->format('d-m-Y H:i') }}</p>
    <p>Status: {{ $makanan->status }}</p>
    <a href="/makanan">Kembali</a>
@endsection