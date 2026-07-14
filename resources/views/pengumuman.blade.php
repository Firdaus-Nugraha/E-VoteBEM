@extends('layouts.app')

@section('title', 'Pengumuman Hasil Pemilihan')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden"
                 style="background: linear-gradient(135deg,#ffffff 0%,#f1f5f9 100%); border-left:6px solid var(--primary-color)!important;">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <span class="badge bg-success px-3 py-2 rounded-pill mb-3">
                                <i class="fa-solid fa-bullhorn me-1"></i>
                                Hasil Resmi Telah Diumumkan
                            </span>

                            <h2 class="fw-bold mb-2">
                                Terima kasih, {{ $mahasiswa->nama }} 👋
                            </h2>

                            <p class="text-muted fs-5 mb-0">
                                Anda telah menggunakan hak suara.
                                Berikut adalah hasil resmi Pemilihan Ketua dan Wakil Ketua BEM.
                            </p>

                        </div>
                        <div class="col-md-4 text-end d-none d-md-block">
                            <i class="fa-solid fa-trophy text-warning"
                               style="font-size:110px; opacity:.15;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemenang -->
    <div class="row mb-4">
        <div class="col-lg-5">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body text-center p-5">
                    <div class="mb-3">
                        <i class="fa-solid fa-crown text-warning"
                           style="font-size:70px;"></i>
                    </div>

                    <div class="text-muted small mb-2">
                        PASANGAN PEMENANG
                    </div>

                    <span class="badge bg-primary px-3 py-2 rounded-pill mb-3">
                        Nomor Urut {{ $pemenang->kandidat->nomor_urut }}
                    </span>

                    <h4 class="fw-bold mb-1">
                        {{ $pemenang->kandidat->nama_ketua }}
                    </h4>

                    <div class="text-primary fw-bold fs-4 mb-2">
                        &
                    </div>

                    <h4 class="fw-bold mb-4">
                        {{ $pemenang->kandidat->nama_wakil }}
                    </h4>

                    <div class="row text-center">
                        <div class="col-6">
                            <h3 class="fw-bold text-success">
                                {{ $pemenang->jumlah_suara }}
                            </h3>

                            <small class="text-muted">
                                Jumlah Suara
                            </small>

                        </div>
                        <div class="col-6">

                            <h3 class="fw-bold text-primary">
                                {{ $pemenang->persentase }}%
                            </h3>

                            <small class="text-muted">
                                Persentase
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="col-lg-7">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fa-solid fa-chart-column text-primary me-2"></i>
                        Rekapitulasi Hasil
                    </h5>

                    @foreach($hasil as $item)

                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <strong>
                                        Paslon {{ $item->kandidat->nomor_urut }}
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        {{ $item->kandidat->nama_ketua }}
                                        &
                                        {{ $item->kandidat->nama_wakil }}
                                    </small>

                                </div>
                                <div class="text-end">

                                    <strong>
                                        {{ $item->jumlah_suara }} Suara
                                    </strong>

                                    <br>

                                    <small class="text-primary fw-bold">
                                        {{ $item->persentase }}%
                                    </small>

                                </div>
                            </div>

                            <div class="progress rounded-pill"
                                 style="height:10px;">

                                <div class="progress-bar"

                                     role="progressbar"

                                     style="width: {{ $item->persentase }}%">

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Detail -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fa-solid fa-table text-primary me-2"></i>
                        Detail Perolehan Suara
                    </h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Pasangan Calon</th>
                                    <th class="text-center">
                                        Jumlah Suara
                                    </th>
                                    <th class="text-center">
                                        Persentase
                                    </th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($hasil as $item)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $item->kandidat->nomor_urut }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                {{ $item->kandidat->nama_ketua }}
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $item->kandidat->nama_wakil }}
                                            </small>
                                        </td>

                                        <td class="text-center fw-bold">
                                            {{ $item->jumlah_suara }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">
                                             {{ $item->persentase }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection