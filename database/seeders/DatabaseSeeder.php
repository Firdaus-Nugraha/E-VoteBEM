<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Mahasiswa;
use App\Models\JadwalVoting;
use App\Models\Kandidat;
use App\Models\HasilVoting;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Seed Mahasiswa
        $mahasiswaData = [
            [
                'nim' => '1221001',
                'nama' => 'Rian Hidayat',
                'prodi' => 'Teknik Informatika',
                'password' => Hash::make('password123'),
                'status_voting' => 0,
            ],
            [
                'nim' => '1221002',
                'nama' => 'Siti Aminah',
                'prodi' => 'Sistem Informasi',
                'password' => Hash::make('password123'),
                'status_voting' => 0,
            ],
            [
                'nim' => '1221003',
                'nama' => 'Bambang Pamungkas',
                'prodi' => 'Teknik Informatika',
                'password' => Hash::make('password123'),
                'status_voting' => 0,
            ],
            [
                'nim' => '1221004',
                'nama' => 'Dewi Lestari',
                'prodi' => 'Sistem Informasi',
                'password' => Hash::make('password123'),
                'status_voting' => 0,
            ],
            [
                'nim' => '1221005',
                'nama' => 'Eko Wijaya',
                'prodi' => 'Teknik Informatika',
                'password' => Hash::make('password123'),
                'status_voting' => 0,
            ],
        ];

        foreach ($mahasiswaData as $mhs) {
            Mahasiswa::create($mhs);
        }

        // 3. Seed Jadwal Voting
        $jadwal = JadwalVoting::create([
            'nama_pemilihan' => 'Pemilihan Ketua & Wakil Ketua BEM 2026/2027',
            'deskripsi' => 'Pesta demokrasi pemilihan pimpinan Badan Eksekutif Mahasiswa (BEM) secara elektronik, aman, bebas, dan rahasia.',
            'tanggal_mulai' => '2026-06-01 08:00:00',
            'tanggal_selesai' => '2026-06-30 17:00:00',
            'status' => 'aktif',
        ]);

        // 4. Seed Kandidat
        $kandidatData = [
            [
                'nomor_urut' => 1,
                'nama_ketua' => 'Ahmad Syarif',
                'nama_wakil' => 'Budi Hartono',
                'visi' => 'Mewujudkan BEM yang inklusif, progresif, dan berintegritas tinggi sebagai episentrum pengembangan potensi mahasiswa.',
                'misi' => "1. Mengoptimalkan pelayanan advokasi kemahasiswaan yang responsif dan solutif.\n2. Menciptakan iklim kolaborasi aktif antar seluruh organisasi mahasiswa.\n3. Mewadahi serta menyalurkan minat, bakat, dan kreativitas mahasiswa secara berkelanjutan.\n4. Membangun transparansi informasi dan tata kelola internal organisasi BEM.",
                'foto' => 'images/paslon1.png',
            ],
            [
                'nomor_urut' => 2,
                'nama_ketua' => 'Clara Angelica',
                'nama_wakil' => 'Dedi Pratama',
                'visi' => 'Membangun BEM yang kreatif, solutif, dan adaptif berbasis teknologi dalam menciptakan mahasiswa yang berprestasi nasional.',
                'misi' => "1. Mendorong akselerasi digitalisasi organisasi mahasiswa di tingkat universitas.\n2. Mengadakan program inkubasi prestasi akademik dan non-akademik secara terukur.\n3. Mempererat hubungan sinergis antara mahasiswa dengan pihak pimpinan rektorat.\n4. Menguatkan peran mahasiswa dalam inovasi sosial dan pengabdian masyarakat.",
                'foto' => 'images/paslon2.png',
            ],
            [
                'nomor_urut' => 3,
                'nama_ketua' => 'Eko Prasetyo',
                'nama_wakil' => 'Fani Rahmawati',
                'visi' => 'BEM Bersinar: Mengabdi dengan ketulusan, merangkul dengan kebersamaan, dan berkontribusi nyata bagi mahasiswa serta masyarakat.',
                'misi' => "1. Menyelenggarakan program pengabdian masyarakat yang terintegrasi berbasis keilmuan prodi.\n2. Menjamin transparansi anggaran dan akuntabilitas kinerja setiap kementerian BEM.\n3. Mengaktifkan forum diskusi terbuka guna mendengar kritik dan saran langsung dari mahasiswa.\n4. Mengadakan festival seni, budaya, dan kompetisi olahraga antar fakultas secara tahunan.",
                'foto' => 'images/paslon3.png',
            ],
        ];

        foreach ($kandidatData as $kand) {
            $createdKandidat = Kandidat::create($kand);

            // Inisialisasi awal hasil voting untuk kandidat dan jadwal ini
            HasilVoting::create([
                'id_kandidat' => $createdKandidat->id_kandidat,
                'id_jadwal' => $jadwal->id_jadwal,
                'jumlah_suara' => 0,
                'persentase' => 0.0,
            ]);
        }
    }
}
