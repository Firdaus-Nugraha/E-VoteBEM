<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Mahasiswa;

class PasswordController extends Controller
{
    /**
     * Tampilkan form ganti password mahasiswa.
     */
    public function showChangePassword()
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();
        return view('mahasiswa.password', compact('mahasiswa'));
    }

    /**
     * Proses pergantian password mahasiswa.
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal harus 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Cek apakah password saat ini cocok dengan di database
        if (!Hash::check($request->current_password, $mahasiswa->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        // Simpan password baru
        $mhsDb = Mahasiswa::find($mahasiswa->nim);
        $mhsDb->password = Hash::make($request->new_password);
        $mhsDb->save();

        return back()->with('success', 'Password Anda berhasil diperbarui!');
    }
}
