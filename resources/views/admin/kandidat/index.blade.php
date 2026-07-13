@extends('layouts.app')

@section('title', 'Manajemen Kandidat')

@section('content')
<div class="container">
    
    <!-- Title / Action Grid -->
    <div class="row align-items-center mb-5">
        <div class="col-sm-8 text-center text-sm-start mb-3 mb-sm-0">
            <h2 class="fw-bold text-dark mb-1">Kelola Data Pasangan Calon BEM</h2>
            <p class="text-muted mb-0">Manajemen biodata, nomor urut, visi-misi, serta berkas foto pasangan calon.</p>
        </div>
        <div class="col-sm-4 text-center text-sm-end">
            <a href="{{ route('admin.kandidat.create') }}" class="btn btn-primary-custom py-2 px-4 shadow-sm fw-semibold">
                <i class="fa-solid fa-plus-circle me-1"></i> Tambah Pasangan Calon
            </a>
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
                    <h5 class="alert-heading fw-bold mb-1">Terjadi Kesalahan!</h5>
                    <p class="mb-0">{{ $errors->first() }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1.5rem;"></button>
        </div>
    @endif

    <!-- Candidates Table List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-user-group text-primary me-2"></i> Daftar Kandidat Terdaftar</h5>
                
                @if($kandidat->isEmpty())
                    <div class="text-center py-5">
                        <i class="fa-solid fa-user-slash text-muted display-3 mb-3"></i>
                        <h5 class="text-muted fw-bold">Belum Ada Data Pasangan Calon</h5>
                        <p class="text-muted small">Klik tombol "Tambah Pasangan Calon" di atas untuk menambahkan data baru.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0">
                            <thead>
                                <tr class="table-light">
                                    <th class="border-0 text-muted small fw-bold px-3 text-center" style="width: 80px;">NO. URUT</th>
                                    <th class="border-0 text-muted small fw-bold" style="width: 100px;">FOTO</th>
                                    <th class="border-0 text-muted small fw-bold">PASANGAN CALON (KETUA &amp; WAKIL)</th>
                                    <th class="border-0 text-muted small fw-bold">VISI &amp; MISI</th>
                                    <th class="border-0 text-muted small fw-bold text-center" style="width: 150px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kandidat as $item)
                                    <tr>
                                        <!-- Nomor Urut -->
                                        <td class="text-center">
                                            <span class="badge bg-primary rounded-circle d-inline-flex align-items-center justify-content-center fw-extrabold fs-6" style="width: 40px; height: 40px;">
                                                {{ $item->nomor_urut }}
                                            </span>
                                        </td>
                                        
                                        <!-- Foto Thumbnail -->
                                        <td>
                                            <div class="rounded-3 overflow-hidden border bg-light" style="width: 80px; height: 80px; position: relative;">
                                                <img src="{{ asset($item->foto) }}" alt="Foto Paslon {{ $item->nomor_urut }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        </td>
                                        
                                        <!-- Nama Paslon -->
                                        <td>
                                            <div class="fw-bold text-dark mb-1">{{ $item->nama_ketua }}</div>
                                            <div class="text-muted small mb-2"><span class="badge bg-light text-muted border">Ketua</span></div>
                                            <div class="fw-bold text-dark mb-1">{{ $item->nama_wakil }}</div>
                                            <div class="text-muted small"><span class="badge bg-light text-muted border">Wakil</span></div>
                                        </td>
                                        
                                        <!-- Visi Misi Truncated -->
                                        <td>
                                            <div class="mb-2">
                                                <strong>Visi:</strong> <span class="text-muted small d-block text-truncate" style="max-width: 350px;">"{{ $item->visi }}"</span>
                                            </div>
                                            <div>
                                                <strong>Misi:</strong> <span class="text-muted small d-block text-truncate" style="max-width: 350px;">{{ str_replace("\n", " | ", $item->misi) }}</span>
                                            </div>
                                        </td>
                                        
                                        <!-- Action Buttons -->
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <a href="{{ route('admin.kandidat.edit', $item->id_kandidat) }}" class="btn btn-outline-primary btn-sm border-2 rounded-3 px-3 py-15 fw-bold" title="Edit Paslon">
                                                    <i class="fa-solid fa-edit me-1"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.kandidat.destroy', $item->id_kandidat) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pasangan nomor urut {{ $item->nomor_urut }} ({{ $item->nama_ketua }} &amp; {{ $item->nama_wakil }})? Tindakan ini akan menghapus permanen suara dan foto paslon.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm border-2 rounded-3 px-3 py-15 fw-bold" title="Hapus Paslon">
                                                        <i class="fa-solid fa-trash-can me-1"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>

</div>
@endsection
