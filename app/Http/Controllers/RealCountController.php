<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilVoting;
use App\Models\JadwalVoting;
use App\Models\Kandidat;
use App\Models\Mahasiswa;
use App\Models\Voting;

class RealCountController extends Controller
{
    /**
     * Tampilkan Halaman Real Count / Hasil Voting.
     */
    public function index()
    {
        // Ambil jadwal pemilihan aktif atau terbaru
        $jadwal = JadwalVoting::where('status', 'aktif')->first() ?? JadwalVoting::latest()->first();

        if (!$jadwal) {
            return view('realcount', [
                'jadwal' => null,
                'totalMahasiswa' => 0,
                'totalSuaraMasuk' => 0,
                'partisipasi' => 0,
                'hasil' => collect(),
            ]);
        }

        $totalMahasiswa = Mahasiswa::count();
        $totalSuaraMasuk = Voting::where('id_jadwal', $jadwal->id_jadwal)->count();
        $partisipasi = $totalMahasiswa > 0 ? round(($totalSuaraMasuk / $totalMahasiswa) * 100, 2) : 0;

        // Ambil data hasil voting yang dihubungkan dengan kandidat
        $hasil = HasilVoting::with('kandidat')
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->join('kandidat', 'hasil_voting.id_kandidat', '=', 'kandidat.id_kandidat')
            ->orderBy('kandidat.nomor_urut', 'asc')
            ->select('hasil_voting.*')
            ->get();

        return view('realcount', compact('jadwal', 'totalMahasiswa', 'totalSuaraMasuk', 'partisipasi', 'hasil'));
    }

    /**
     * Endpoint API JSON untuk Real Count.
     * Dipanggil oleh AJAX jQuery setiap 2 detik.
     */
    public function getRealCountData()
    {
        $jadwal = JadwalVoting::where('status', 'aktif')->first() ?? JadwalVoting::latest()->first();

        if (!$jadwal) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada pemilihan aktif.',
                'data' => []
            ]);
        }

        $totalMahasiswa = Mahasiswa::count();
        $totalSuaraMasuk = Voting::where('id_jadwal', $jadwal->id_jadwal)->count();
        $partisipasi = $totalMahasiswa > 0 ? round(($totalSuaraMasuk / $totalMahasiswa) * 100, 2) : 0;

        $hasil = HasilVoting::with('kandidat')
            ->where('id_jadwal', $jadwal->id_jadwal)
            ->join('kandidat', 'hasil_voting.id_kandidat', '=', 'kandidat.id_kandidat')
            ->orderBy('kandidat.nomor_urut', 'asc')
            ->select('hasil_voting.*')
            ->get();

        $chartLabels = [];
        $chartData = [];
        $chartColors = ['#d32f2f', '#fd7e14', '#ffb300']; // Merah, Orange, Gold
        $candidateData = [];

        foreach ($hasil as $index => $item) {
            $label = 'Paslon ' . $item->kandidat->nomor_urut . ' (' . $item->kandidat->nama_ketua . ')';
            $chartLabels[] = $label;
            $chartData[] = $item->jumlah_suara;

            $candidateData[] = [
                'id_kandidat' => $item->id_kandidat,
                'nomor_urut' => $item->kandidat->nomor_urut,
                'nama_ketua' => $item->kandidat->nama_ketua,
                'nama_wakil' => $item->kandidat->nama_wakil,
                'jumlah_suara' => $item->jumlah_suara,
                'persentase' => $item->persentase,
                'color' => $chartColors[$index % count($chartColors)],
            ];
        }

        return response()->json([
            'status' => 'success',
            'timestamp' => now()->format('H:i:s'),
            'total_mahasiswa' => $totalMahasiswa,
            'total_suara_masuk' => $totalSuaraMasuk,
            'partisipasi' => $partisipasi,
            'chart' => [
                'labels' => $chartLabels,
                'data' => $chartData,
                'colors' => array_slice($chartColors, 0, count($chartData)),
            ],
            'candidates' => $candidateData,
        ]);
    }
}
