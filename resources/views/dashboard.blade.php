@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container">
    
    <!-- Welcome Section / Active Schedule -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%); border-left: 6px solid var(--primary-color) !important;">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            @if($jadwal && $jadwal->status == 'aktif')
                                <span class="badge bg-success px-3 py-2 rounded-pill mb-3 fs-7">
                                    <i class="fa-solid fa-circle-check me-1"></i>
                                    Status: Voting Dibuka
                                </span>
                            @else
                                <span class="badge bg-danger px-3 py-2 rounded-pill mb-3 fs-7">
                                    <i class="fa-solid fa-lock me-1"></i>
                                    Status: Voting Ditutup
                                </span>
                            @endif
                            <h2 class="fw-extrabold text-dark mb-2">Halo, {{ $mahasiswa->nama }}!</h2>
                            <p class="text-muted fs-5 mb-0">Silakan gunakan hak suara Anda untuk menentukan masa depan mahasiswa Universitas.</p>
                            
                            @if($jadwal)
                                <div class="mt-4 p-3 bg-white bg-opacity-70 rounded-3 border">
                                    <h6 class="fw-bold mb-1 text-primary"><i class="fa-solid fa-circle-info me-1"></i> Informasi Pemilihan:</h6>
                                    <div class="small text-muted mb-1"><strong>Nama Kegiatan:</strong> {{ $jadwal->nama_pemilihan }}</div>
                                    <div class="small text-muted mb-1"><strong>Waktu Mulai:</strong> {{ $jadwal->tanggal_mulai->format('d M Y - H:i') }} WIB</div>
                                    <div class="small text-muted"><strong>Waktu Selesai:</strong> {{ $jadwal->tanggal_selesai->format('d M Y - H:i') }} WIB</div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4 text-end d-none d-md-block">
                            <i class="fa-solid fa-check-to-slot text-primary text-opacity-10" style="font-size: 10rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Error Jika Terjadi Kendala -->
    @if ($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-error-custom alert-dismissible fade show p-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-circle-exclamation me-3 fs-4"></i>
                        <div>
                            <h5 class="alert-heading fw-bold mb-1">Gagal Memproses Suara!</h5>
                            <p class="mb-0">{{ $errors->first() }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1.5rem;"></button>
                </div>
            </div>
        </div>
    @endif

    <!-- Candidate List Section -->
    <div class="row mb-4">
        <div class="col-12 text-center mb-4">
            <h3 class="fw-bold text-dark">Daftar Pasangan Calon BEM</h3>
            <p class="text-muted">Pilihlah dengan bijak salah satu pasangan calon di bawah ini</p>
        </div>
    </div>

    @if($kandidat->isEmpty())
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="text-muted fs-4">Belum ada kandidat terdaftar pada pemilihan ini.</div>
            </div>
        </div>
    @else
        <div class="row g-4 justify-content-center">
            @foreach($kandidat as $item)
                <div class="col-md-4">
                    <div class="card candidate-card">
                        
                        <!-- Card Photo / Urut -->
                        <div class="candidate-image-wrapper">
                            <span class="number-badge">{{ $item->nomor_urut }}</span>
                            <img src="{{ asset($item->foto) }}" class="candidate-image" alt="Foto Paslon {{ $item->nomor_urut }}">
                        </div>
                        
                        <!-- Card Details -->
                        <div class="card-body p-4 d-flex flex-column text-center">
                            <h5 class="fw-bold mb-1 text-dark">{{ $item->nama_ketua }}</h5>
                            <span class="text-muted small mb-2">Calon Ketua BEM</span>
                            
                            <div class="text-primary fw-bold fs-5 mb-2">&amp;</div>
                            
                            <h5 class="fw-bold mb-1 text-dark">{{ $item->nama_wakil }}</h5>
                            <span class="text-muted small mb-4">Calon Wakil Ketua BEM</span>
                            
                            <!-- Action Buttons -->
                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('detail', $item->id_kandidat) }}" class="btn btn-outline-secondary border-2 fw-semibold py-2">
                                    <i class="fa-solid fa-circle-info me-1"></i> Detail &amp; Visi-Misi
                                </a>
                                @if($jadwal)
                                    <button class="btn btn-primary-custom py-2 btn-vote" 
                                            data-id="{{ $item->id_kandidat }}"
                                            data-nomor="{{ $item->nomor_urut }}"
                                            data-ketua="{{ $item->nama_ketua }}"
                                            data-wakil="{{ $item->nama_wakil }}">
                                        <i class="fa-solid fa-check-double me-1"></i> Voting Paslon Ini
                                    </button>
                                @else
                                    <button class="btn btn-secondary py-2" disabled>
                                        Sesi Voting Ditutup
                                    </button>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif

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
