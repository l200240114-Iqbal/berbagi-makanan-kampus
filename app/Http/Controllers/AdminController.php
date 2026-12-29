<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $menunggu = User::where('role', 'penyedia')->where('status', 'menunggu')->latest()->get();
        $aktif = User::where('role', 'penyedia')->where('status', 'aktif')->latest()->get();

        return view('admin.penyedia', compact('menunggu', 'aktif'));
    }

    public function setujui(User $user)
    {
        abort_if($user->role !== 'penyedia', 404);

        $user->update(['status' => 'aktif']);

        return back()->with('sukses', 'Akun ' . $user->name . ' sudah disetujui.');
    }

    public function tolak(User $user)
    {
        abort_if($user->role !== 'penyedia' || $user->status !== 'menunggu', 404);

        $user->delete();

        return back()->with('sukses', 'Pendaftaran ditolak dan akunnya dihapus.');
    }
}