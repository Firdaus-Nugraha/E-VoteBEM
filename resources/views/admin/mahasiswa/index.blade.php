@extends('layouts.app')

@section('title', 'Manajemen Mahasiswa')

@section('content')
<div class="container">
    
    <!-- Title Section -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="fw-bold text-dark mb-1">Kelola Data Mahasiswa (DPT)</h2>
            <p class="text-muted mb-0">Impor data pemilih secara massal menggunakan file CSV atau tambah satu per satu secara manual.</p>
        </div>
    </div>

    <!-- Alert Sukses & Error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show p-4 mb-4 border-0 rounded-3 shadow-sm" role="alert" style="border-left: 5px solid #198754 !important;">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-2 fs-4"></i>
                <div>
                    <strong>Sukses!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error-custom alert-dismissible fade show p-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-exclamation me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading fw-bold mb-1">Gagal Memproses Aksi!</h5>
                    <p class="mb-0">{{ $errors->first() }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1.5rem;"></button>
        </div>
    @endif

    <!-- Import & Add Forms Grid -->
    <div class="row g-4 mb-5">
        
        <!-- Left: Import CSV (Mekanisme Singkat) -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-file-import text-primary me-2"></i> Impor Massal via File CSV (Excel)</h5>
                <p class="text-muted small mb-4">
                    Metode cepat untuk memasukkan ratusan data mahasiswa sekaligus. Harap buat data mahasiswa di Microsoft Excel, lalu simpan dengan format <strong>CSV (Comma Separated Values)</strong> sebelum mengunggahnya.
                </p>
                
                <form action="{{ route('admin.mahasiswa.import') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                    @csrf
                    <div class="mb-4">
                        <label for="file_csv" class="form-label fw-semibold text-muted">Pilih Berkas CSV (.csv)</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="file_csv" name="file_csv" accept=".csv" required>
                            <button class="btn btn-primary-custom" type="submit">
                                <i class="fa-solid fa-upload me-1"></i> Impor Sekarang
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Template Download Guide -->
                <div class="p-3 bg-light rounded-3">
                    <h6 class="fw-bold text-dark mb-2 small"><i class="fa-solid fa-circle-info text-primary me-1"></i> Format Template CSV:</h6>
                    <p class="text-muted small mb-2">Pastikan file CSV memiliki struktur kolom baris pertama persis seperti ini (gunakan koma <code>,</code> atau titik koma <code>;</code> sebagai pemisah):</p>
                    <pre class="bg-dark text-light p-3 rounded-2 mb-0 small" style="font-family: monospace; font-size: 0.85rem; overflow-x: auto;">nim,nama,prodi,password
1221006,Rudi Hermawan,Teknik Informatika,passrudi123
1221007,Sari Indah,Sistem Informasi,passsari123
1221008,Dodi Wijaya,Teknik Informatika,password123</pre>
                    <small class="text-muted mt-2 d-block">* Kolom <code>password</code> opsional. Jika dikosongkan, password default mahasiswa otomatis tersetting <strong>password123</strong>.</small>
                </div>
            </div>
        </div>

        <!-- Right: Add Single Mahasiswa Manual -->
        <div class="col-lg-5">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah Mahasiswa Manual</h5>
                <p class="text-muted small mb-4">Input data mahasiswa satu per satu secara langsung.</p>
                
                <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
                    @csrf
                    <!-- NIM -->
                    <div class="mb-3">
                        <label for="nim" class="form-label fw-semibold text-muted small">NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" class="form-control py-2" id="nim" name="nim" placeholder="Contoh: 1221006" value="{{ old('nim') }}" required>
                    </div>
                    
                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold text-muted small">Nama Lengkap</label>
                        <input type="text" class="form-control py-2" id="nama" name="nama" placeholder="Contoh: Rudi Hermawan" value="{{ old('nama') }}" required>
                    </div>
                    
                    <!-- Prodi -->
                    <div class="mb-3">
                        <label for="prodi" class="form-label fw-semibold text-muted small">Program Studi</label>
                        <select class="form-select py-2" id="prodi" name="prodi" required>
                            <option value="Teknik Informatika" {{ old('prodi') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                            <option value="Sistem Informasi" {{ old('prodi') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                        </select>
                    </div>
                    
                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-muted small">Password Akun</label>
                        <input type="password" class="form-control py-2" id="password" name="password" placeholder="Masukkan password default" required>
                    </div>
                    
                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-custom py-2 shadow-sm fw-semibold">
                            <i class="fa-solid fa-plus-circle me-1"></i> Simpan Mahasiswa
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Student Table List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-list text-primary me-2"></i> Daftar Pemilih Terdaftar (DPT)</h5>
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
                            <a href="{{ route('admin.mahasiswa') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </form>
                </div>
                
                @if($mahasiswa->isEmpty())
                    <div class="text-center py-5">
                        <i class="fa-solid fa-users text-muted display-3 mb-3"></i>
                        <h5 class="text-muted fw-bold">Belum Ada Data Mahasiswa</h5>
                        <p class="text-muted small">Silakan tambah manual atau impor data melalui formulir di atas.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0">
                            <thead>
                                <tr class="table-light">
                                    <th class="border-0 text-muted small fw-bold px-3">NIM</th>
                                    <th class="border-0 text-muted small fw-bold">NAMA</th>
                                    <th class="border-0 text-muted small fw-bold">PRODI</th>
                                    <th class="border-0 text-muted small fw-bold text-center">STATUS VOTING</th>
                                    <th class="border-0 text-muted small fw-bold text-center" style="width: 100px;">AKSI</th>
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
                                        <td class="text-center">
                                            <form action="{{ route('admin.mahasiswa.destroy', $mhs->nim) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa {{ $mhs->nama }} beserta seluruh hak suaranya?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm border-2 rounded-3 px-2 py-1" title="Hapus Mahasiswa">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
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
                @endif

            </div>
        </div>
    </div>

</div>
@endsection
