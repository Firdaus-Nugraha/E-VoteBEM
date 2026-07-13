<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;
use App\Models\Admin;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        // Jika sudah login, alihkan ke dashboard masing-masing
        if (Auth::guard('mahasiswa')->check()) {
            $mahasiswa = Auth::guard('mahasiswa')->user();
            if ($mahasiswa->status_voting) {
                return redirect()->route('sukses');
            }
            return redirect()->route('dashboard');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('login');
    }

    /**
     * Proses autentikasi login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_id' => 'required|string', // Bisa berupa NIM (Mahasiswa) atau Username (Admin)
            'password' => 'required|string',
        ]);

        $loginId = $credentials['login_id'];
        $password = $credentials['password'];

        // Coba autentikasi sebagai Mahasiswa (NIM)
        $mahasiswa = Mahasiswa::find($loginId);
        if ($mahasiswa) {
            if (Auth::guard('mahasiswa')->attempt(['nim' => $loginId, 'password' => $password])) {
                $request->session()->regenerate();
                
                // Pengecekan status voting mahasiswa
                if ($mahasiswa->status_voting) {
                    // Simpan data voting mahasiswa di session untuk halaman sukses jika diperlukan
                    $votingRecord = \App\Models\Voting::where('nim', $mahasiswa->nim)->latest()->first();
                    if ($votingRecord) {
                        $request->session()->put('voted_paslon', $votingRecord->kandidat->nomor_urut);
                        $request->session()->put('voted_paslon_name', $votingRecord->kandidat->nama_ketua . ' & ' . $votingRecord->kandidat->nama_wakil);
                        $request->session()->put('vote_time', $votingRecord->waktu_voting->format('Y-m-d H:i:s'));
                    }
                    
                    return redirect()->route('sukses')->with('info', 'Anda sudah melakukan voting sebelumnya.');
                }
                
                return redirect()->route('dashboard');
            }
        }

        // Coba autentikasi sebagai Admin (Username)
        $admin = Admin::where('username', $loginId)->first();
        if ($admin) {
            if (Auth::guard('admin')->attempt(['username' => $loginId, 'password' => $password])) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
        }

        // Jika salah satu gagal
        return back()->withErrors([
            'login_id' => 'Akun Tidak Valid',
        ])->withInput($request->only('login_id'));
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        if (Auth::guard('mahasiswa')->check()) {
            Auth::guard('mahasiswa')->logout();
        }

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
