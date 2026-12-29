<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    private function buatKode($namaMakanan)
    {
        $huruf = preg_replace('/[^a-zA-Z]/', '', $namaMakanan);
        $prefix = strtoupper(substr($huruf, 0, 3));
        if (strlen($prefix) < 3) {
            $prefix = 'MKN';
        }
        return $prefix . '-' . rand(1000, 9999);
    }

    public function store(Makanan $makanan)
    {
        if (!Auth::check() || Auth::user()->role != 'mahasiswa') {
            return back()->withErrors(['msg' => 'Hanya mahasiswa yang bisa mereservasi makanan.']);
        }

        if ($makanan->status != 'tersedia' || $makanan->jumlah <= 0) {
            return back()->withErrors(['msg' => 'Maaf, makanan sudah habis.']);
        }

        if (now() > $makanan->batas_waktu) {
            return back()->withErrors(['msg' => 'Waktu pengambilan sudah lewat.']);
        }

        $makanan->jumlah = $makanan->jumlah - 1;
        if ($makanan->jumlah == 0) {
            $makanan->status = 'habis';
        }
        $makanan->save();

        $kode = $this->buatKode($makanan->nama_makanan);

        Reservasi::create([
            'makanan_id'       => $makanan->id,
            'user_id'          => Auth::id(),
            'kode_pengambilan' => $kode,
            'status'           => 'dipesan',
        ]);

        return redirect()->route('reservasi.index')
            ->with('sukses', 'Reservasi berhasil! Kode pengambilan: ' . $kode);
    }

    public function index()
    {
        if (!Auth::check() || Auth::user()->role != 'mahasiswa') {
            abort(403);
        }

        $reservasis = Reservasi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reservasi.index', compact('reservasis'));
    }

    public function batal(Reservasi $reservasi)
    {
        if ($reservasi->user_id != Auth::id()) {
            abort(403);
        }

        if ($reservasi->status != 'dipesan') {
            return back()->withErrors(['msg' => 'Reservasi ini tidak bisa dibatalkan.']);
        }

        $makanan = $reservasi->makanan;

        if (now() > $makanan->batas_waktu) {
            return back()->withErrors(['msg' => 'Sudah lewat batas waktu, tidak bisa dibatalkan.']);
        }

        $makanan->jumlah = $makanan->jumlah + 1;
        if ($makanan->status == 'habis' && $makanan->jumlah > 0) {
            $makanan->status = 'tersedia';
        }
        $makanan->save();

        $reservasi->status = 'batal';
        $reservasi->save();

        return redirect()->route('reservasi.index')->with('sukses', 'Reservasi dibatalkan.');
    }

    public function masuk()
    {
        if (!Auth::check() || Auth::user()->role != 'penyedia') {
            abort(403);
        }

        $reservasis = Reservasi::whereHas('makanan', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reservasi.masuk', compact('reservasis'));
    }

    public function konfirmasi(Request $request, Reservasi $reservasi)
    {
        if (!Auth::check() || Auth::user()->role != 'penyedia') {
            abort(403);
        }

        if ($reservasi->makanan->user_id != Auth::id()) {
            abort(403, 'Ini bukan pesanan untuk makanan Anda.');
        }

        if ($reservasi->status != 'dipesan') {
            return back()->withErrors(['msg' => 'Reservasi ini sudah tidak aktif.']);
        }

        $request->validate([
            'kode' => 'required|string',
        ]);

        if (strtoupper(trim($request->kode)) != strtoupper($reservasi->kode_pengambilan)) {
            return back()->withErrors(['msg' => 'Kode pengambilan salah.']);
        }

        $reservasi->status = 'diambil';
        $reservasi->save();

        return back()->with('sukses', 'Pengambilan berhasil dikonfirmasi.');
    }
}