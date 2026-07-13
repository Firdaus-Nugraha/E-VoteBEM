@extends('layouts.app')

@section('title', 'Atur Jadwal Voting')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h2 class="fw-bold mb-1">Atur Jadwal Voting</h2>
                            <p class="text-muted mb-0">Atur nama pemilihan, waktu pelaksanaan, dan status aktif/nonaktif.</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.jadwal.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_pemilihan" class="form-label fw-semibold">Nama Pemilihan</label>
                            <input type="text" class="form-control" id="nama_pemilihan" name="nama_pemilihan" value="{{ old('nama_pemilihan', $jadwal->nama_pemilihan ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $jadwal->deskripsi ?? '') }}</textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal_mulai" class="form-label fw-semibold">Tanggal Mulai</label>
                                <input type="datetime-local" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', optional($jadwal->tanggal_mulai)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_selesai" class="form-label fw-semibold">Tanggal Selesai</label>
                                <input type="datetime-local" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', optional($jadwal->tanggal_selesai)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>

                        <div class="mb-4 mt-3">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="nonaktif" {{ old('status', $jadwal->status ?? 'nonaktif') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                <option value="aktif" {{ old('status', $jadwal->status ?? 'nonaktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold">Simpan Jadwal Voting</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
