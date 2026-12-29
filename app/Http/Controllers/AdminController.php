<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $menunggu = User::where('role', 'penyedia')
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        $aktif = User::where('role', 'penyedia')
            ->where('status', 'aktif')
            ->orderBy('name')
            ->get();

        $nonaktif = User::where('role', 'penyedia')
            ->where('status', 'nonaktif')
            ->orderBy('name')
            ->get();

        return view('admin.index', compact('menunggu', 'aktif', 'nonaktif'));
    }

    public function setujui(User $user)
    {
        if ($user->role != 'penyedia') {
            abort(404);
        }

        $user->status = 'aktif';
        $user->save();

        return back()->with('sukses', 'Penyedia ' . $user->name . ' berhasil disetujui.');
    }

    // Tolak hanya untuk pendaftar yang masih menunggu
    public function tolak(User $user)
    {
        if ($user->role != 'penyedia' || $user->status != 'menunggu') {
            return back()->withErrors(['msg' => 'Hanya pendaftar yang menunggu yang bisa ditolak.']);
        }

        $user->status = 'ditolak';
        $user->save();

        return back()->with('sukses', 'Pendaftaran penyedia ' . $user->name . ' ditolak.');
    }

    // Nonaktifkan penyedia aktif tanpa menghapus data
    public function nonaktifkan(User $user)
    {
        if ($user->role != 'penyedia' || $user->status != 'aktif') {
            return back()->withErrors(['msg' => 'Hanya penyedia aktif yang bisa dinonaktifkan.']);
        }

        $user->status = 'nonaktif';
        $user->save();

        return back()->with('sukses', 'Penyedia ' . $user->name . ' dinonaktifkan.');
    }

    public function aktifkan(User $user)
    {
        if ($user->role != 'penyedia' || $user->status != 'nonaktif') {
            return back()->withErrors(['msg' => 'Hanya penyedia nonaktif yang bisa diaktifkan.']);
        }

        $user->status = 'aktif';
        $user->save();

        return back()->with('sukses', 'Penyedia ' . $user->name . ' diaktifkan kembali.');
    }
}