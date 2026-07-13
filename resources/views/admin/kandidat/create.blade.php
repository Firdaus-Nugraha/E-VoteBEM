@extends('layouts.app')

@section('title', 'Tambah Pasangan Calon')

@section('content')
<div class="container">
    
    <!-- Back Button -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin.kandidat') }}" class="btn btn-link text-decoration-none text-muted p-0">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Paslon
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- Form Card -->
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden mb-5">
                
                <!-- Card Header -->
                <div class="p-4 text-center text-white" style="background: var(--primary-gradient);">
                    <div class="fs-1 mb-2">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Tambah Pasangan Calon BEM</h4>
                    <p class="mb-0 text-white-50 small">Masukkan data lengkap pasangan kandidat beserta foto profilnya.</p>
                </div>
                
                <!-- Card Body -->
                <div class="card-body p-4 p-md-5">
                    
                    @if ($errors->any())
                        <div class="alert alert-error-custom alert-dismissible fade show p-3 mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                                <div>
                                    <strong>Gagal Menyimpan!</strong> {{ $errors->first() }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1rem;"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.kandidat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-4">
                            <!-- Nomor Urut -->
                            <div class="col-md-4">
                                <label for="nomor_urut" class="form-label fw-semibold text-muted">Nomor Urut</label>
                                <div class="input-group border rounded-3 overflow-hidden bg-white">
                                    <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                        <i class="fa-solid fa-list-ol"></i>
                                    </span>
                                    <input type="number" 
                                           class="form-control border-0 ps-1 py-2" 
                                           id="nomor_urut" 
                                           name="nomor_urut" 
                                           min="1"
                                           value="{{ old('nomor_urut') }}" 
                                           placeholder="Contoh: 1" 
                                           required>
                                </div>
                            </div>

                            <!-- Foto Berkas -->
                            <div class="col-md-8">
                                <label for="foto" class="form-label fw-semibold text-muted">Foto Pasangan Calon</label>
                                <input type="file" 
                                       class="form-control py-2" 
                                       id="foto" 
                                       name="foto" 
                                       accept="image/*"
                                       required>
                                <small class="text-muted block mt-1">Gunakan foto berformat JPG/PNG dengan resolusi persegi (1:1), maksimal 2MB.</small>
                            </div>

                            <!-- Nama Ketua -->
                            <div class="col-md-6">
                                <label for="nama_ketua" class="form-label fw-semibold text-muted">Nama Lengkap Ketua BEM</label>
                                <div class="input-group border rounded-3 overflow-hidden bg-white">
                                    <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                        <i class="fa-solid fa-user-graduate"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-0 ps-1 py-2" 
                                           id="nama_ketua" 
                                           name="nama_ketua" 
                                           value="{{ old('nama_ketua') }}" 
                                           placeholder="Nama Ketua" 
                                           required>
                                </div>
                            </div>

                            <!-- Nama Wakil -->
                            <div class="col-md-6">
                                <label for="nama_wakil" class="form-label fw-semibold text-muted">Nama Lengkap Wakil Ketua BEM</label>
                                <div class="input-group border rounded-3 overflow-hidden bg-white">
                                    <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                        <i class="fa-solid fa-user-graduate"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-0 ps-1 py-2" 
                                           id="nama_wakil" 
                                           name="nama_wakil" 
                                           value="{{ old('nama_wakil') }}" 
                                           placeholder="Nama Wakil" 
                                           required>
                                </div>
                            </div>

                            <!-- Visi -->
                            <div class="col-12">
                                <label for="visi" class="form-label fw-semibold text-muted">Visi Pasangan Calon</label>
                                <textarea class="form-control rounded-3" 
                                          id="visi" 
                                          name="visi" 
                                          rows="3" 
                                          placeholder="Tuliskan visi pasangan..." 
                                          required>{{ old('visi') }}</textarea>
                            </div>

                            <!-- Misi -->
                            <div class="col-12">
                                <label for="misi" class="form-label fw-semibold text-muted">Misi Pasangan Calon</label>
                                <textarea class="form-control rounded-3" 
                                          id="misi" 
                                          name="misi" 
                                          rows="5" 
                                          placeholder="Tuliskan misi dengan enter sebagai pemisah poin.&#10;Contoh:&#10;1. Mengadakan kolaborasi antar prodi.&#10;2. Membangun transparansi anggaran." 
                                          required>{{ old('misi') }}</textarea>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end align-items-center mt-5">
                            <a href="{{ route('admin.kandidat') }}" class="btn btn-outline-secondary px-4 py-2 border-2 fw-semibold rounded-3 me-3">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary-custom px-5 py-2 rounded-3 fw-semibold shadow-sm">
                                <i class="fa-solid fa-circle-check me-1"></i> Simpan Kandidat
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
