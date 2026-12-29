<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role'     => 'required|in:mahasiswa,penyedia',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak benar.',
            'email.unique'       => 'Email ini sudah terdaftar. Gunakan email lain atau langsung login.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Ulangi password tidak sama dengan password.',
            'role.required'      => 'Pilih peran terlebih dahulu.',
        ]);

        $data['status'] = $data['role'] == 'penyedia' ? 'menunggu' : 'aktif';
        $user = User::create($data);

        if ($user->status == 'menunggu') {
            return redirect()->route('login')
                ->with('sukses', 'Pendaftaran berhasil. Akun penyedia menunggu persetujuan admin.');
        }

        Auth::login($user);
        return redirect('/makanan')->with('sukses', 'Pendaftaran berhasil.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak benar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        // Cek status akun: hanya yang 'aktif' yang boleh masuk
        if (Auth::user()->status != 'aktif') {
            $status = Auth::user()->status;
            Auth::logout();

            $pesan = 'Akun Anda belum aktif atau dinonaktifkan oleh admin.';
            if ($status == 'menunggu') {
                $pesan = 'Akun Anda belum disetujui admin.';
            } elseif ($status == 'ditolak') {
                $pesan = 'Pendaftaran akun Anda ditolak oleh admin.';
            } elseif ($status == 'nonaktif') {
                $pesan = 'Akun Anda telah dinonaktifkan oleh admin.';
            }

            return redirect()->route('login')->withErrors(['email' => $pesan]);
        }

        $request->session()->regenerate();
        return redirect('/makanan');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}