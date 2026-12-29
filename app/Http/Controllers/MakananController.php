<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MakananController extends Controller
{
    private function aturan()
    {
        return [
            'nama_makanan' => 'required|max:100',
            'nama_tempat'  => 'required|max:100',
            'jumlah'       => 'required|integer|min:1',
            'harga'        => 'required|integer|min:0',
            'batas_waktu'  => 'required|date',
            'status'       => 'required|in:tersedia,habis',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'link_maps'    => 'nullable|url|max:500',
            'nomor_wa'     => 'nullable|string|max:20',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];
    }

    private function simpanFoto(Request $request)
    {
        $file = $request->file('foto');
        $nama = time() . '.' . $file->extension();
        $file->move(public_path('uploads'), $nama);
        return $nama;
    }

    private function hapusFoto($nama)
    {
        if ($nama && file_exists(public_path('uploads/' . $nama))) {
            unlink(public_path('uploads/' . $nama));
        }
    }

    private function cekPemilik(Makanan $makanan)
    {
        if ($makanan->user_id != Auth::id()) {
            abort(403, 'Ini bukan makanan milik Anda.');
        }
    }

    public function index()
    {
        $makanans = Makanan::orderBy('batas_waktu')->get();
        return view('makanan.index', compact('makanans'));
    }

    public function create()
    {
        return view('makanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request);
        }

        Makanan::create($data);

        return redirect()->route('makanan.index')->with('sukses', 'Makanan berhasil ditambahkan.');
    }

    public function show(Makanan $makanan)
    {
        return view('makanan.show', compact('makanan'));
    }

    public function edit(Makanan $makanan)
    {
        $this->cekPemilik($makanan);
        return view('makanan.edit', compact('makanan'));
    }

    public function update(Request $request, Makanan $makanan)
    {
        $this->cekPemilik($makanan);

        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $this->hapusFoto($makanan->foto);
            $data['foto'] = $this->simpanFoto($request);
        }

        $makanan->update($data);

        return redirect()->route('makanan.index')->with('sukses', 'Makanan berhasil diubah.');
    }

    public function destroy(Makanan $makanan)
    {
        $this->cekPemilik($makanan);
        $this->hapusFoto($makanan->foto);
        $makanan->delete();

        return redirect()->route('makanan.index')->with('sukses', 'Makanan berhasil dihapus.');
    }

    public function ambil(Makanan $makanan)
    {
        if (!auth()->check() || auth()->user()->role != 'mahasiswa') {
            return back()->withErrors(['msg' => 'Hanya mahasiswa yang bisa mengambil makanan.']);
        }

        if ($makanan->status != 'tersedia' || $makanan->jumlah <= 0) {
            return back()->withErrors(['msg' => 'Maaf, makanan sudah habis.']);
        }

        $makanan->jumlah = $makanan->jumlah - 1;

        if ($makanan->jumlah == 0) {
            $makanan->status = 'habis';
        }

        $makanan->save();

        return redirect('/makanan')->with('sukses', 'Berhasil mengambil 1 porsi ' . $makanan->nama_makanan . '.');
    }
}