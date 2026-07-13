@extends('layouts.app')

@section('title', 'Voting Berhasil')

@section('styles')
<style>
    /* Tambahan kustomisasi untuk feedback sukses */
    .success-card {
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        border: none;
        overflow: hidden;
    }
    .success-header-gradient {
        background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
        color: white;
        padding: 3rem 2rem 2rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            
            <!-- Success Card -->
            <div class="card success-card bg-white">
                
                <!-- Success Header with Animation -->
                <div class="success-header-gradient text-center">
                    <div class="success-checkmark mb-4">
                        <div class="check-icon">
                            <span class="icon-line line-tip"></span>
                            <span class="icon-line line-long"></span>
                            <div class="icon-circle"></div>
                            <div class="icon-fix"></div>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">Voting Berhasil</h3>
                    <p class="mb-0 text-white-50 small">Transaksi suara dicatat secara aman dalam blockchain-like database</p>
                </div>
                
                <!-- Success Body & Info Receipt -->
                <div class="card-body p-4 p-md-5 text-center">
                    
                    <!-- TEXT PERSIS DIWAJIBKAN USER -->
                    <h5 class="fw-bold text-dark lh-base mb-4 px-2">
                        "Terima kasih. Suara Anda telah berhasil direkam dan tidak dapat diubah kembali."
                    </h5>
                    
                    <hr class="my-4 text-muted bg-opacity-25">
                    
                    <!-- Rincian Suara Masuk -->
                    <div class="text-start mb-4">
                        <h6 class="text-muted fw-bold small text-uppercase mb-3"><i class="fa-solid fa-receipt me-1"></i> Rincian Bukti Voting:</h6>
                        
                        <div class="receipt-detail p-4 rounded-3">
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted small fw-semibold">Nama Mahasiswa:</div>
                                <div class="col-sm-8 fw-bold text-dark">{{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted small fw-semibold">Pilihan Paslon:</div>
                                <div class="col-sm-8 fw-bold text-primary">
                                    No. Urut {{ $votedPaslon }} - {{ $votedPaslonName }}
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted small fw-semibold">Waktu Voting:</div>
                                <div class="col-sm-8 fw-bold text-dark">
                                    <i class="fa-regular fa-clock me-1"></i> {{ $voteTime }} WIB
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 text-muted small fw-semibold">Status Transaksi:</div>
                                <div class="col-sm-8">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3 py-2 rounded-pill small fw-bold">
                                        <i class="fa-solid fa-circle-check me-1"></i> Voting Berhasil
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('realcount') }}" class="btn btn-outline-primary border-2 py-25 fw-bold rounded-3">
                            <i class="fa-solid fa-chart-simple me-2"></i> Pantau Hasil Real Count
                        </a>
                        <button type="button" class="btn btn-danger py-25 fw-bold rounded-3 shadow-sm mt-2" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa-solid fa-sign-out-alt me-2"></i> Keluar / Logout
                        </button>
                    </div>
                    
                </div>
            </div>

            <!-- Footer kpum -->
            <div class="text-center text-muted mt-4 small">
                KPUM BEM &copy; {{ date('Y') }} - Universitas
            </div>
            
        </div>
    </div>
</div>
@endsection
