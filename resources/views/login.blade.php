@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<style>
    body {
        background: var(--primary-gradient);
    }
    nav.navbar-custom {
        display: none !important; /* Sembunyikan navbar di halaman login */
    }
    main {
        padding: 0 !important;
        margin: 0 !important;
    }
</style>
@endsection

@section('content')
<div class="bg-gradient-auth">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4 px-4 px-md-0">
                
                <!-- Logo & Title -->
                <div class="text-center text-white mb-4">
                    <div class="display-4 fw-bold mb-2">
                        <i class="fa-solid fa-check-to-slot"></i>
                    </div>
                    <h3 class="fw-bold tracking-wide mb-1">KPUM BEM</h3>
                    <p class="text-white-50">Sistem Informasi E-Voting Pemilihan BEM</p>
                </div>
                
                <!-- Login Card -->
                <div class="card glass-card p-4 border-0">
                    <div class="card-body">
                        <h4 class="fw-bold text-center text-dark mb-4">Selamat Datang</h4>
                        
                        <!-- Alert Error -->
                        @if ($errors->any())
                            <div class="alert alert-error-custom alert-dismissible fade show p-3 mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                                    <div>
                                        <!-- Menampilkan pesan error khusus dari controller -->
                                        <strong>Gagal!</strong> {{ $errors->first() }}
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1rem;"></button>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            
                            <!-- Input NIM / Username -->
                            <div class="mb-4">
                                <label for="login_id" class="form-label fw-semibold text-muted">NIM / Username</label>
                                <div class="input-group input-group-merge border rounded-3 overflow-hidden bg-white">
                                    <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                        <i class="fa-solid fa-user"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-0 ps-1 py-2" 
                                           id="login_id" 
                                           name="login_id" 
                                           value="{{ old('login_id') }}" 
                                           placeholder="Masukkan NIM atau Username" 
                                           required 
                                           autofocus>
                                </div>
                            </div>
                            
                            <!-- Input Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-muted">Password</label>
                                <div class="input-group input-group-merge border rounded-3 overflow-hidden bg-white">
                                    <span class="input-group-text border-0 bg-transparent text-muted px-3">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control border-0 ps-1 py-2" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Masukkan Password" 
                                           required>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary-custom py-25 shadow-sm fs-6">
                                    Masuk Ke Sistem <i class="fa-solid fa-right-to-bracket ms-2"></i>
                                </button>
                            </div>
                        </form>
                        
                        <!-- Lihat Real Count Link -->
                        <div class="text-center mt-4">
                            <a href="{{ route('realcount') }}" class="text-decoration-none text-muted fw-semibold small transition-all hover-primary">
                                <i class="fa-solid fa-chart-simple me-1"></i> Pantau Hasil Real Count
                            </a>
                        </div>

                    </div>
                </div>

                <!-- Footer text inside auth bg -->
                <div class="text-center text-white-50 mt-4 small">
                    KPUM &copy; {{ date('Y') }} - Universitas E-Voting
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
