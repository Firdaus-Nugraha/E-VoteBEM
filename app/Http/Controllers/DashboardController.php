<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kandidat;
use App\Models\JadwalVoting;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard Mahasiswa.
     */
    public function index()
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // JIKA status_voting == 1 (Sudah Voting): Kunci akses, alihkan langsung ke halaman Sukses
        if ($mahasiswa->status_voting) {
            return redirect()->route('sukses');
        }

        // Ambil jadwal pemilihan yang berstatus aktif
        $jadwal = JadwalVoting::where('status', 'aktif')
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now())
            ->first();

        // Ambil daftar kandidat terurut berdasarkan nomor urut
        $kandidat = Kandidat::orderBy('nomor_urut', 'asc')->get();

        return view('dashboard', compact('mahasiswa', 'jadwal', 'kandidat'));
    }

    /**
     * Tampilkan halaman Detail Kandidat.
     */
    public function showDetail($id)
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Proteksi jika sudah memilih
        if ($mahasiswa->status_voting) {
            return redirect()->route('sukses');
        }

        $kandidat = Kandidat::findOrFail($id);
        
        $jadwal = JadwalVoting::where('status', 'aktif')
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now())
            ->first();

        return view('detail', compact('mahasiswa', 'kandidat', 'jadwal'));
    }
}
