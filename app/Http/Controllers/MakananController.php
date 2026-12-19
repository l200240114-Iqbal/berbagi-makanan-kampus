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
}