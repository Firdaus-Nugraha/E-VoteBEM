@extends('layouts.app')

@section('title', 'Ganti Password Mahasiswa')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5 px-4 px-md-0">
            
            <!-- Breadcrumb / Back Button -->
            <div class="mb-4">
                <a href="{{ route('dashboard') }}" class="btn btn-link text-decoration-none text-muted p-0">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>

            <!-- Password Card -->
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
                
                <!-- Card Header -->
                <div class="p-4 text-center text-white" style="background: var(--primary-gradient);">
                    <div class="fs-1 mb-2">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Ganti Password</h4>
                    <p class="mb-0 text-white-50 small">Demi keamanan akun, silakan ubah password default Anda.</p>
                </div>
                
                <!-- Card Body -->
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Alert Sukses -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show p-3 mb-4" role="alert" style="border-left: 5px solid #198754 !important;">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                                <div>
                                    {{ session('success') }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Alert Error Validasi -->
                    @if ($errors->any())
                        <div class="alert alert-error-custom alert-dismissible fade show p-3 mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                                <div>
                                    <strong>Gagal!</strong> {{ $errors->first() }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1rem;"></button>
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        
                        <!-- Password Saat Ini -->
                        <div class="mb-4">
                            <label for="current_password" class="form-label fw-semibold text-muted">Password Saat Ini</label>
                            <div class="input-group input-group-merge border rounded-3 overflow-hidden bg-white">
                                <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-0 ps-1 py-2" 
                                       id="current_password" 
                                       name="current_password" 
                                       placeholder="Masukkan password saat ini" 
                                       required>
                            </div>
                        </div>
                        
                        <!-- Password Baru -->
                        <div class="mb-4">
                            <label for="new_password" class="form-label fw-semibold text-muted">Password Baru</label>
                            <div class="input-group input-group-merge border rounded-3 overflow-hidden bg-white">
                                <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                    <i class="fa-solid fa-key"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-0 ps-1 py-2" 
                                       id="new_password" 
                                       name="new_password" 
                                       placeholder="Minimal 6 karakter" 
                                       required>
                            </div>
                        </div>
                        
                        <!-- Konfirmasi Password Baru -->
                        <div class="mb-5">
                            <label for="new_password_confirmation" class="form-label fw-semibold text-muted">Konfirmasi Password Baru</label>
                            <div class="input-group input-group-merge border rounded-3 overflow-hidden bg-white">
                                <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-0 ps-1 py-2" 
                                       id="new_password_confirmation" 
                                       name="new_password_confirmation" 
                                       placeholder="Ulangi password baru" 
                                       required>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom py-25 shadow-sm fs-6">
                                <i class="fa-solid fa-shield-halved me-2"></i> Perbarui Password
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
