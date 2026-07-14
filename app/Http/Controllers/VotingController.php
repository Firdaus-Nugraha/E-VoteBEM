<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Kandidat;
use App\Models\JadwalVoting;
use App\Models\Voting;
use App\Models\HasilVoting;
use App\Models\Mahasiswa;

class VotingController extends Controller
{
    /**
     * Proses Voting (Submit Vote).
     */
    public function store(Request $request)
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // 1. Cek kembali status voting mahasiswa langsung ke DB (mencegah manipulasi session)
        $mhsDb = Mahasiswa::where('nim', $mahasiswa->nim)->first();
        if (!$mhsDb || $mhsDb->status_voting) {
            return redirect()->route('sukses')->with('error', 'Anda sudah menggunakan hak suara Anda.');
        }

        // 2. Validasi input kandidat
        $request->validate([
            'id_kandidat' => 'required|integer|exists:kandidat,id_kandidat',
        ]);

        $idKandidat = $request->id_kandidat;

        // 3. Ambil jadwal pemilihan aktif saat ini
        $jadwal = JadwalVoting::where('status', 'aktif')
            ->where('tanggal_mulai', '<=', now())
            ->where('tanggal_selesai', '>=', now())
            ->first();

        if (!$jadwal) {
            return back()->withErrors(['error' => 'Tidak ada sesi pemilihan aktif saat ini.']);
        }

        $waktuSekarang = now();

        // 4. Jalankan transaksi database (Database Transaction)
        DB::beginTransaction();
        try {
            // A. Simpan data pilihan ke tabel voting
            $vote = Voting::create([
                'nim' => $mahasiswa->nim,
                'id_kandidat' => $idKandidat,
                'id_jadwal' => $jadwal->id_jadwal,
                'waktu_voting' => $waktuSekarang,
            ]);

            // B. Update status_voting pada tabel mahasiswa menjadi 1
            $mhsDb->status_voting = 1;
            $mhsDb->save();

            // C. Hitung ulang total suara untuk jadwal voting aktif ini
            $totalSuara = Voting::where('id_jadwal', $jadwal->id_jadwal)->count();

            // D. Hitung ulang dan update hasil voting untuk masing-masing kandidat
            $kandidatList = Kandidat::all();
            foreach ($kandidatList as $kand) {
                $suaraKandidat = Voting::where('id_jadwal', $jadwal->id_jadwal)
                    ->where('id_kandidat', $kand->id_kandidat)
                    ->count();

                $persentase = $totalSuara > 0 ? round(($suaraKandidat / $totalSuara) * 100, 2) : 0;

                // Update atau Buat data hasil voting
                HasilVoting::updateOrCreate(
                    [
                        'id_kandidat' => $kand->id_kandidat,
                        'id_jadwal' => $jadwal->id_jadwal,
                    ],
                    [
                        'jumlah_suara' => $suaraKandidat,
                        'persentase' => $persentase,
                    ]
                );
            }

            // Commit transaksi jika sukses semua
            DB::commit();

            // Ambil info kandidat pilihan untuk halaman feedback sukses
            $kandidatPilihan = Kandidat::find($idKandidat);
            
            // Simpan detail voting di session untuk ditampilkan di halaman sukses
            $request->session()->put('voted_paslon', $kandidatPilihan->nomor_urut);
            $request->session()->put('voted_paslon_name', $kandidatPilihan->nama_ketua . ' & ' . $kandidatPilihan->nama_wakil);
            $request->session()->put('vote_time', $waktuSekarang->format('Y-m-d H:i:s'));
            $request->session()->put('vote_success', true);

            return redirect()->route('sukses');

        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi kesalahan
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan sistem saat memproses suara Anda. Silakan coba lagi. ' . $e->getMessage()]);
        }
    }

    /**
     * Tampilkan Halaman Sukses / Feedback Voting.
     */
    public function sukses()
    {
        $mahasiswa = Auth::guard('mahasiswa')->user();

        // Mahasiswa harus login & sudah memilih untuk mengakses halaman sukses
        if (!$mahasiswa) {
            return redirect()->route('login');
        }

        if (!$mahasiswa->status_voting) {
            return redirect()->route('dashboard');
        }

        // Coba ambil rincian voting dari session, jika tidak ada, ambil langsung dari database
        $votedPaslon = session('voted_paslon');
        $votedPaslonName = session('voted_paslon_name');
        $voteTime = session('vote_time');

        if (!$votedPaslon || !$votedPaslonName || !$voteTime) {
            $votingRecord = Voting::where('nim', $mahasiswa->nim)->latest()->first();
            if ($votingRecord) {
                $votedPaslon = $votingRecord->kandidat->nomor_urut;
                $votedPaslonName = $votingRecord->kandidat->nama_ketua . ' & ' . $votingRecord->kandidat->nama_wakil;
                $voteTime = $votingRecord->waktu_voting->format('Y-m-d H:i:s');
            } else {
                // Keadaan tidak valid, status_voting 1 tapi tidak ada record voting
                // Seharusnya tidak mungkin terjadi jika transaksi berjalan lancar
                return redirect()->route('dashboard')->withErrors(['error' => 'Data voting tidak ditemukan.']);
            }
        }

        $votingRecord = Voting::where('nim', $mahasiswa->nim)->latest()->first();

if ($votingRecord) {

        $jadwal = JadwalVoting::find($votingRecord->id_jadwal);

        if ($jadwal && $jadwal->status == 'nonaktif' && $jadwal->hasil_diumumkan) {

            $hasil = HasilVoting::with('kandidat')
                ->where('id_jadwal', $jadwal->id_jadwal)
                ->orderByDesc('jumlah_suara')
                ->get();

            $pemenang = $hasil->first();

            return view('pengumuman', compact(
                'mahasiswa',
                'hasil',
                'pemenang'
            ));
        }
    }
        return view('sukses', compact('mahasiswa', 'votedPaslon', 'votedPaslonName', 'voteTime'));
    }
}
