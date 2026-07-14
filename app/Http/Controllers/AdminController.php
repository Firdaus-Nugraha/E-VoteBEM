<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\JadwalVoting;
use App\Models\Kandidat;
use App\Models\Voting;
use App\Models\HasilVoting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    /**
     * Tampilkan Dashboard Admin.
     */
    public function index(Request $request)
    {
        $totalMahasiswa = Mahasiswa::count();
        $sudahVoting = Mahasiswa::where('status_voting', 1)->count();
        $belumVoting = $totalMahasiswa - $sudahVoting;
        $partisipasi = $totalMahasiswa > 0 ? round(($sudahVoting / $totalMahasiswa) * 100, 2) : 0;

        $kandidat = Kandidat::orderBy('nomor_urut', 'asc')->get();
        $jadwal = JadwalVoting::first();

        $query = Mahasiswa::query()->orderBy('nim', 'asc');

        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status_voting', $request->status === 'sudah');
        }

        $mahasiswa = $query->paginate(20)->appends($request->only(['prodi', 'status']));

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'sudahVoting',
            'belumVoting',
            'partisipasi',
            'kandidat',
            'jadwal',
            'mahasiswa'
        ));
    }

    /**
     * Ubah status jadwal voting (aktif/nonaktif).
     */
    public function toggleJadwal($id)
    {
        $jadwal = JadwalVoting::findOrFail($id);
        $jadwal->status = $jadwal->status == 'aktif' ? 'nonaktif' : 'aktif';
        $jadwal->save();

        return back()->with('success', 'Status jadwal berhasil diubah menjadi ' . $jadwal->status);
    }

    /**
     * Reset semua data voting (Kembali ke Awal - untuk pengujian).
     */
    public function resetVoting()
    {
        DB::beginTransaction();
        try {
            // Hapus semua data di tabel voting
            Voting::truncate();

            // Set status_voting = 0 untuk seluruh mahasiswa
            Mahasiswa::query()->update(['status_voting' => 0]);

            // Set jumlah_suara = 0 dan persentase = 0.0 di tabel hasil_voting
            HasilVoting::query()->update([
                'jumlah_suara' => 0,
                'persentase' => 0.0,
            ]);

            JadwalVoting::query()->update([
                'hasil_diumumkan' => 0,
            ]);
            DB::commit();
            return back()->with('success', 'Sistem voting berhasil di-reset ke kondisi awal!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal mereset data: ' . $e->getMessage()]);
        }
    }

    /* 
     |--------------------------------------------------------------------------
     | MODUL KELOLA MAHASISWA
     |--------------------------------------------------------------------------
     */

    /**
     * Tampilkan Halaman Kelola Mahasiswa.
     */
    public function showMahasiswa(Request $request)
    {
        $query = Mahasiswa::query()->orderBy('nim', 'asc');

        if ($request->filled('prodi')) {
            $query->where('prodi', $request->prodi);
        }

        if ($request->filled('status')) {
            $query->where('status_voting', $request->status === 'sudah');
        }

        $mahasiswa = $query->paginate(20)->appends($request->only(['prodi', 'status']));

        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Tambah Mahasiswa secara Manual.
     */
    public function storeMahasiswa(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:15|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'prodi' => 'required|in:Teknik Informatika,Sistem Informasi',
            'password' => 'required|string|min:6',
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
            'nim.required' => 'NIM wajib diisi.',
            'nama.required' => 'Nama wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.'
        ]);

        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'password' => Hash::make($request->password),
            'status_voting' => 0,
        ]);

        return back()->with('success', 'Mahasiswa baru berhasil ditambahkan secara manual.');
    }

    /**
     * Impor Mahasiswa Menggunakan Berkas CSV (Mekanisme Singkat Excel).
     */
    public function importMahasiswa(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048'
        ], [
            'file_csv.required' => 'Pilih file CSV terlebih dahulu.',
            'file_csv.mimes' => 'Berkas harus berformat CSV (Comma Separated Values).'
        ]);

        $file = $request->file('file_csv');
        $filePath = $file->getRealPath();

        // Buka file CSV
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return back()->withErrors(['error' => 'Gagal membuka file CSV yang diunggah.']);
        }

        // Baca baris pertama untuk deteksi delimiter (, atau ;)
        $firstLine = fgets($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($handle);

        // Baca header kolom
        $header = fgetcsv($handle, 1000, $delimiter);
        
        // Bersihkan UTF-8 BOM & spasi pada nama kolom
        $header = array_map(function($h) {
            return strtolower(trim(preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $h)));
        }, $header);

        // Pastikan kolom penting tersedia
        if (!in_array('nim', $header) || !in_array('nama', $header)) {
            fclose($handle);
            return back()->withErrors(['error' => 'Format kolom CSV salah. Pastikan terdapat kolom "nim" dan "nama".']);
        }

        $rowCount = 0;
        
        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                if (empty($row) || count($row) < 2) {
                    continue;
                }

                // Gabungkan baris data dengan header kolom
                $data = array_combine($header, array_slice($row, 0, count($header)));

                $nim = isset($data['nim']) ? trim($data['nim']) : '';
                $nama = isset($data['nama']) ? trim($data['nama']) : '';
                $prodi = isset($data['prodi']) ? trim($data['prodi']) : '';
                $password = isset($data['password']) ? trim($data['password']) : '';

                if (empty($nim) || empty($nama)) {
                    continue;
                }

                // Normalisasi Prodi ENUM
                if (strcasecmp($prodi, 'Teknik Informatika') === 0 || strcasecmp($prodi, 'ti') === 0 || strcasecmp($prodi, 'informatika') === 0) {
                    $prodi = 'Teknik Informatika';
                } else {
                    $prodi = 'Sistem Informasi';
                }

                // Hash password, jika kosong default: password123
                $passwordPlain = !empty($password) ? $password : 'password123';
                $hashedPassword = Hash::make($passwordPlain);

                // Update atau Create data Mahasiswa
                Mahasiswa::updateOrCreate(
                    ['nim' => $nim],
                    [
                        'nama' => $nama,
                        'prodi' => $prodi,
                        'password' => $hashedPassword,
                        // status_voting tidak diset ulang jika mahasiswa sudah ada agar tidak membatalkan suara yang sudah sah masuk
                    ]
                );

                $rowCount++;
            }
            fclose($handle);
            DB::commit();

            return back()->with('success', "Sukses mengimpor $rowCount data mahasiswa dari file CSV!");
        } catch (\Exception $e) {
            fclose($handle);
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memproses file CSV: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus Data Mahasiswa.
     */
    public function destroyMahasiswa($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        
        // Hapus juga data votingnya jika mahasiswa sudah memilih
        Voting::where('nim', $nim)->delete();
        
        $mahasiswa->delete();

        return back()->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    /* 
     |--------------------------------------------------------------------------
     | MODUL KELOLA KANDIDAT
     |--------------------------------------------------------------------------
     */

    /**
     * Tampilkan Daftar Kandidat.
     */
    public function showKandidat()
    {
        $kandidat = Kandidat::orderBy('nomor_urut', 'asc')->get();
        return view('admin.kandidat.index', compact('kandidat'));
    }

    /**
     * Tampilkan Form Tambah Kandidat.
     */
    public function createKandidat()
    {
        return view('admin.kandidat.create');
    }

    /**
     * Simpan Kandidat Baru.
     */
    public function storeKandidat(Request $request)
    {
        $request->validate([
            'nomor_urut' => 'required|integer|unique:kandidat,nomor_urut',
            'nama_ketua' => 'required|string|max:100',
            'nama_wakil' => 'required|string|max:100',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'nomor_urut.unique' => 'Nomor urut ini sudah digunakan kandidat lain.',
            'foto.required' => 'Foto pasangan calon wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
        ]);

        $fotoPath = '';
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'paslon_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $fotoPath = 'images/' . $filename;
        }

        DB::beginTransaction();
        try {
            $kandidat = Kandidat::create([
                'nomor_urut' => $request->nomor_urut,
                'nama_ketua' => $request->nama_ketua,
                'nama_wakil' => $request->nama_wakil,
                'visi' => $request->visi,
                'misi' => $request->misi,
                'foto' => $fotoPath,
            ]);

            // Inisialisasi awal hasil voting untuk kandidat baru di jadwal aktif
            $jadwal = JadwalVoting::first();
            if ($jadwal) {
                HasilVoting::create([
                    'id_kandidat' => $kandidat->id_kandidat,
                    'id_jadwal' => $jadwal->id_jadwal,
                    'jumlah_suara' => 0,
                    'persentase' => 0.0,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.kandidat')->with('success', 'Pasangan kandidat baru berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan kandidat: ' . $e->getMessage()]);
        }
    }

    /**
     * Form Edit Kandidat.
     */
    public function editKandidat($id)
    {
        $kandidat = Kandidat::findOrFail($id);
        return view('admin.kandidat.edit', compact('kandidat'));
    }

    /**
     * Update Data Kandidat.
     */
    public function updateKandidat(Request $request, $id)
    {
        $kandidat = Kandidat::findOrFail($id);

        $request->validate([
            'nomor_urut' => 'required|integer|unique:kandidat,nomor_urut,' . $id . ',id_kandidat',
            'nama_ketua' => 'required|string|max:100',
            'nama_wakil' => 'required|string|max:100',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'nomor_urut.unique' => 'Nomor urut ini sudah digunakan kandidat lain.'
        ]);

        $kandidat->nomor_urut = $request->nomor_urut;
        $kandidat->nama_ketua = $request->nama_ketua;
        $kandidat->nama_wakil = $request->nama_wakil;
        $kandidat->visi = $request->visi;
        $kandidat->misi = $request->misi;

        if ($request->hasFile('foto')) {
            // Hapus file foto lama jika ada
            if (!empty($kandidat->foto) && File::exists(public_path($kandidat->foto))) {
                File::delete(public_path($kandidat->foto));
            }

            $file = $request->file('foto');
            $filename = 'paslon_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $kandidat->foto = 'images/' . $filename;
        }

        $kandidat->save();

        return redirect()->route('admin.kandidat')->with('success', 'Data pasangan kandidat berhasil diperbarui!');
    }

    /**
     * Hapus Data Kandidat.
     */
    public function destroyKandidat($id)
    {
        $kandidat = Kandidat::findOrFail($id);

        // Hapus file foto di lokal
        if (!empty($kandidat->foto) && File::exists(public_path($kandidat->foto))) {
            File::delete(public_path($kandidat->foto));
        }

        // HasilVoting dan Voting otomatis terhapus karena cascading di foreign key migration
        $kandidat->delete();

        return redirect()->route('admin.kandidat')->with('success', 'Pasangan kandidat beserta berkas fotonya berhasil dihapus.');
    }

    /* 
     |--------------------------------------------------------------------------
     | MODUL KELOLA JADWAL VOTING
     |--------------------------------------------------------------------------
     */

    /**
     * Tampilkan Halaman Kelola Jadwal.
     */
    public function showJadwal()
    {
        $jadwal = JadwalVoting::first() ?? new JadwalVoting();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    /**
     * Simpan Perubahan Jadwal Voting.
     */
    public function updateJadwal(Request $request)
    {
        $request->validate([
            'nama_pemilihan' => 'required|string|max:100',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
            'deskripsi' => 'nullable|string',
        ], [
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai pemilihan.',
            'nama_pemilihan.required' => 'Nama pemilihan wajib diisi.'
        ]);

        $jadwal = JadwalVoting::first();

        $data = [
            'nama_pemilihan' => $request->nama_pemilihan,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
        ];

        if ($jadwal) {
            $jadwal->update($data);
        } else {
            JadwalVoting::create($data);
        }

        return redirect()->route('admin.jadwal')->with('success', 'Pengaturan jadwal pemilihan berhasil diperbarui!');
    }

        public function umumkanHasil($id)
    {
        $jadwal = \App\Models\JadwalVoting::findOrFail($id);

        $jadwal->hasil_diumumkan = 1;
        $jadwal->save();

        return redirect()->back()->with('success', 'Hasil pemilihan berhasil diumumkan.');
    }
}
