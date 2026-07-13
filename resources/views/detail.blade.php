@extends('layouts.app')

@section('title', 'Visi & Misi Paslon ' . $kandidat->nomor_urut)

@section('content')
<div class="container">
    
    <!-- Breadcrumb / Back Button -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('dashboard') }}" class="btn btn-link text-decoration-none text-muted p-0">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <!-- Candidate Detail Info -->
    <div class="row g-5">
        
        <!-- Left: Photo Column -->
        <div class="col-md-5 col-lg-4">
            <div class="detail-photo-wrapper position-relative mb-4">
                <span class="number-badge" style="width: 55px; height: 55px; font-size: 1.8rem;">{{ $kandidat->nomor_urut }}</span>
                <img src="{{ asset($kandidat->foto) }}" class="img-fluid w-100" alt="Foto Paslon {{ $kandidat->nomor_urut }}">
            </div>
            
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center">
                <h6 class="text-muted fw-bold small text-uppercase mb-0">Nomor Urut Calon</h6>
                <div class="display-3 fw-extrabold text-primary">{{ $kandidat->nomor_urut }}</div>
            </div>
        </div>
        
        <!-- Right: Description / Visi Misi Column -->
        <div class="col-md-7 col-lg-8">
            <span class="badge bg-primary bg-opacity-10 px-3 py-2 rounded-pill mb-3 fw-bold">
                PROFIL PASANGAN CALON BEM
            </span>
            <h1 class="fw-bold text-dark mb-1">{{ $kandidat->nama_ketua }}</h1>
            <p class="text-muted fs-5 mb-3">Calon Ketua Badan Eksekutif Mahasiswa</p>
            
            <h3 class="fw-bold text-primary text-opacity-40 mb-3">&amp;</h3>
            
            <h1 class="fw-bold text-dark mb-1">{{ $kandidat->nama_wakil }}</h1>
            <p class="text-muted fs-5 mb-5">Calon Wakil Ketua Badan Eksekutif Mahasiswa</p>
            
            <!-- Visi & Misi Tab Navigation -->
            <ul class="nav nav-pills nav-pills-custom mb-4" id="vimiTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="visi-tab" data-bs-toggle="tab" data-bs-target="#visi" type="button" role="tab" aria-controls="visi" aria-selected="true">
                        <i class="fa-solid fa-eye me-1"></i> Visi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="misi-tab" data-bs-toggle="tab" data-bs-target="#misi" type="button" role="tab" aria-controls="misi" aria-selected="false">
                        <i class="fa-solid fa-list-check me-1"></i> Misi
                    </button>
                </li>
            </ul>
            
            <div class="tab-content bg-white p-4 rounded-4 shadow-sm border mb-5" id="vimiTabContent">
                
                <!-- Tab Visi -->
                <div class="tab-pane fade show active" id="visi" role="tabpanel" aria-labelledby="visi-tab">
                    <h5 class="fw-bold text-dark mb-3">Visi Paslon:</h5>
                    <p class="text-muted fs-5 lh-base mb-0" style="text-align: justify;">
                        "{{ $kandidat->visi }}"
                    </p>
                </div>
                
                <!-- Tab Misi -->
                <div class="tab-pane fade" id="misi" role="tabpanel" aria-labelledby="misi-tab">
                    <h5 class="fw-bold text-dark mb-3">Misi Paslon:</h5>
                    <div class="text-muted fs-5 lh-base" style="white-space: pre-line;">
                        {{ $kandidat->misi }}
                    </div>
                </div>
                
            </div>
            
            <!-- Action Button -->
            <div class="d-flex align-items-center">
                @if($jadwal)
                    <button class="btn btn-primary-custom btn-lg px-5 py-3 shadow fs-5 me-3 btn-vote"
                            data-id="{{ $kandidat->id_kandidat }}"
                            data-nomor="{{ $kandidat->nomor_urut }}"
                            data-ketua="{{ $kandidat->nama_ketua }}"
                            data-wakil="{{ $kandidat->nama_wakil }}">
                        <i class="fa-solid fa-check-double me-2"></i> Gunakan Hak Suara Untuk Paslon Ini
                    </button>
                @else
                    <button class="btn btn-secondary btn-lg px-5 py-3" disabled>
                        Sesi Voting Ditutup / Berakhir
                    </button>
                @endif
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg px-4 py-3 border-2 fw-semibold">
                    Kembali
                </a>
            </div>
            
        </div>
        
    </div>

</div>

<!-- Modal Konfirmasi Pilihan -->
<div class="modal fade" id="voteConfirmModal" tabindex="-1" aria-labelledby="voteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            
            <div class="modal-header border-0 pb-0 justify-content-center">
                <div class="text-center pt-3 text-warning">
                    <i class="fa-solid fa-circle-question" style="font-size: 4rem;"></i>
                </div>
            </div>
            
            <div class="modal-body text-center px-4 pt-3 pb-4">
                <h4 class="fw-bold text-dark mb-2" id="voteConfirmModalLabel">Konfirmasi Pilihan</h4>
                <p class="text-muted mb-4">Apakah Anda yakin ingin memilih pasangan nomor urut <span class="fw-bold text-primary" id="confirm-number">X</span>?</p>
                
                <div class="receipt-detail p-3 mb-4 rounded-3 text-start">
                    <div class="small text-muted mb-1"><strong>Calon Ketua BEM:</strong></div>
                    <h5 class="fw-bold mb-3 text-dark" id="confirm-ketua">Nama Ketua</h5>
                    
                    <div class="small text-muted mb-1"><strong>Calon Wakil Ketua BEM:</strong></div>
                    <h5 class="fw-bold mb-0 text-dark" id="confirm-wakil">Nama Wakil</h5>
                </div>
                
                <p class="text-danger small mb-0"><i class="fa-solid fa-triangle-exclamation"></i> Pilihan ini bersifat final dan tidak dapat diubah kembali.</p>
            </div>
            
            <div class="modal-footer border-0 pt-0 pb-4 justify-content-center">
                <button type="button" class="btn btn-outline-secondary px-4 py-2 border-2 fw-semibold rounded-3 me-2" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('vote.store') }}" method="POST" id="voteForm">
                    @csrf
                    <input type="hidden" name="id_kandidat" id="form-kandidat-id">
                    <button type="submit" class="btn btn-success-custom px-4 py-2 rounded-3 fw-semibold shadow-sm">
                        Ya, Konfirmasi &amp; Vote
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Ketika tombol Vote di klik
        $('.btn-vote').on('click', function() {
            var id = $(this).data('id');
            var nomor = $(this).data('nomor');
            var ketua = $(this).data('ketua');
            var wakil = $(this).data('wakil');
            
            // Set value ke elemen modal
            $('#form-kandidat-id').val(id);
            $('#confirm-number').text(nomor);
            $('#confirm-ketua').text(ketua);
            $('#confirm-wakil').text(wakil);
            
            // Tampilkan modal
            $('#voteConfirmModal').modal('show');
        });
    });
</script>
@endsection
