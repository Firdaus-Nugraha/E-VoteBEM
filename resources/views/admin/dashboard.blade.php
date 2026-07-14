@extends('layouts.app')

@section('title', 'Admin Panel E-Voting')

@section('content')
<div class="container">
    
    <!-- Title / Alert -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Panel Kendali Admin (KPUM)</h2>
                    <p class="text-muted mb-0">Manajemen status pemilihan, monitoring pemilih tetap, dan reset sistem.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <form action="{{ route('admin.reset') }}" method="POST" onsubmit="return confirm('PERINGATAN KERAS! Anda akan menghapus seluruh data voting masuk dan mereset status voting semua mahasiswa. Apakah Anda benar-benar yakin ingin melanjutkan?');">
                        @csrf
                        <button type="submit" class="btn btn-danger py-2 px-4 fw-bold shadow-sm rounded-3">
                            <i class="fa-solid fa-rotate-left me-1"></i> Reset Sistem Voting
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Success Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show p-4 mt-4 border-0 rounded-3 shadow-sm" role="alert" style="border-left: 5px solid #198754 !important;">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-circle-check me-2 fs-4"></i>
                        <div>
                            <strong>Sukses!</strong> {{ session('success') }}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="row g-4 mb-5">
        <!-- Turnout -->
        <div class="col-sm-6 col-md-3">
            <div class="card stat-card bg-white p-3">
                <div class="card-body">
                    <h6 class="text-muted small fw-bold text-uppercase mb-1">Partisipasi (Turnout)</h6>
                    <h2 class="fw-extrabold text-primary mb-1">{{ $partisipasi }}%</h2>
                    <div class="progress rounded-pill mb-1" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $partisipasi }}%" aria-valuenow="{{ $partisipasi }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted">Total Suara / Jumlah DPT</small>
                </div>
            </div>
        </div>
        <!-- Total DPT -->
        <div class="col-sm-6 col-md-3">
            <div class="card stat-card bg-white p-3">
                <div class="card-body">
                    <h6 class="text-muted small fw-bold text-uppercase mb-1">Daftar Pemilih Tetap (DPT)</h6>
                    <h2 class="fw-extrabold text-dark mb-1">{{ $totalMahasiswa }}</h2>
                    <small class="text-muted">Orang Mahasiswa Terdaftar</small>
                </div>
            </div>
        </div>
        <!-- Sudah Voting -->
        <div class="col-sm-6 col-md-3">
            <div class="card stat-card bg-white p-3">
                <div class="card-body">
                    <h6 class="text-muted small fw-bold text-uppercase mb-1">Sudah Memilih</h6>
                    <h2 class="fw-extrabold text-success mb-1">{{ $sudahVoting }}</h2>
                    <small class="text-muted">Telah Menggunakan Hak Suara</small>
                </div>
            </div>
        </div>
        <!-- Belum Voting -->
        <div class="col-sm-6 col-md-3">
            <div class="card stat-card bg-white p-3">
                <div class="card-body">
                    <h6 class="text-muted small fw-bold text-uppercase mb-1">Belum Memilih</h6>
                    <h2 class="fw-extrabold text-danger mb-1">{{ $belumVoting }}</h2>
                    <small class="text-muted">Belum Menggunakan Hak Suara</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row g-5">
        
        <!-- Left: Schedule & Candidates -->
        <div class="col-lg-5">
            <!-- Schedule Card -->
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
                <h5 class="fw-bold text-dark mb-3">
                    <i class="fa-solid fa-calendar-day text-primary me-2"></i> Jadwal Pemilihan
                </h5>

                @if($jadwal)
                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="fw-bold text-dark mb-1">{{ $jadwal->nama_pemilihan }}</div>
                        <p class="text-muted small mb-3">{{ $jadwal->deskripsi }}</p>

                        <div class="small text-muted mb-1">
                            <strong>Waktu Mulai:</strong>
                            {{ $jadwal->tanggal_mulai->format('d M Y, H:i') }} WIB
                        </div>

                        <div class="small text-muted mb-3">
                            <strong>Waktu Selesai:</strong>
                            {{ $jadwal->tanggal_selesai->format('d M Y, H:i') }} WIB
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Status Jadwal:</span>

                            @if($jadwal->status == 'aktif')
                                <span class="badge bg-success px-3 py-2 rounded-pill">
                                    <i class="fa-solid fa-play me-1"></i> AKTIF
                                </span>
                            @else
                                <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                    <i class="fa-solid fa-stop me-1"></i> NONAKTIF
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Aktif / Nonaktif --}}
                    <form action="{{ route('admin.toggle-jadwal', $jadwal->id_jadwal) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary border-2 fw-semibold w-100 py-2">
                            @if($jadwal->status == 'aktif')
                                <i class="fa-solid fa-toggle-on text-success me-1"></i>
                                Deaktifkan Jadwal Pemilihan
                            @else
                                <i class="fa-solid fa-toggle-off text-muted me-1"></i>
                                Aktifkan Jadwal Pemilihan
                            @endif
                        </button>
                    </form>

                    {{-- Tombol Umumkan Hasil --}}
                    @if($jadwal->status == 'nonaktif')
                        @if(!$jadwal->hasil_diumumkan)
                            <form action="{{ route('admin.umumkan-hasil', $jadwal->id_jadwal) }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 py-2">
                                    <i class="fa-solid fa-bullhorn me-1"></i>
                                    Umumkan Hasil
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100 py-2 mt-2" disabled>
                                <i class="fa-solid fa-check me-1"></i>
                                Hasil Sudah Diumumkan
                            </button>
                        @endif
                    @endif

                @else
                    <p class="text-muted">Data jadwal pemilihan tidak ditemukan.</p>
                @endif
            </div>

            <!-- Candidates Info -->
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-id-card text-primary me-2"></i> Pasangan Kandidat</h5>
                <div class="d-flex flex-column gap-3">
                    @foreach($kandidat as $item)
                        <div class="d-flex align-items-center p-2 border rounded-3 bg-light bg-opacity-30">
                            <div class="bg-primary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; min-width: 35px;">
                                {{ $item->nomor_urut }}
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 250px;">{{ $item->nama_ketua }}</h6>
                                <small class="text-muted text-truncate d-block" style="max-width: 250px;">{{ $item->nama_wakil }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right: Voter Turnout List (Mahasiswa) -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-users-viewfinder text-primary me-2"></i> Daftar Pemilih &amp; Status Voting</h5>
                    <form method="GET" class="d-flex flex-wrap gap-2">
                        <select name="prodi" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Prodi</option>
                            <option value="Teknik Informatika" {{ request('prodi') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                            <option value="Sistem Informasi" {{ request('prodi') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                        </select>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="sudah" {{ request('status') == 'sudah' ? 'selected' : '' }}>Sudah Memilih</option>
                            <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Memilih</option>
                        </select>
                        @if(request()->hasAny(['prodi','status']))
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-0">
                        <thead>
                            <tr class="table-light">
                                <th class="border-0 text-muted small fw-bold px-3">NIM</th>
                                <th class="border-0 text-muted small fw-bold">NAMA</th>
                                <th class="border-0 text-muted small fw-bold">PRODI</th>
                                <th class="border-0 text-muted small fw-bold text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mahasiswa as $mhs)
                                <tr>
                                    <td class="px-3 fw-bold text-muted">{{ $mhs->nim }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $mhs->nama }}</div>
                                    </td>
                                    <td>{{ $mhs->prodi }}</td>
                                    <td class="text-center">
                                        @if($mhs->status_voting)
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-3 py-2 rounded-pill small fw-bold">
                                                <i class="fa-solid fa-circle-check me-1"></i> Sudah Memilih
                                            </span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-10 px-3 py-2 rounded-pill small fw-bold">
                                                <i class="fa-solid fa-circle-minus me-1"></i> Belum Memilih
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">Menampilkan {{ $mahasiswa->firstItem() }}-{{ $mahasiswa->lastItem() }} dari {{ $mahasiswa->total() }} data</div>
                    <div>{{ $mahasiswa->links('pagination::bootstrap-5') }}</div>
                </div>
                
            </div>
        </div>

    </div>

</div>
@endsection
