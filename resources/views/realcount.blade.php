@extends('layouts.app')

@section('title', 'Real Count Pemilihan BEM')

@section('styles')
<style>
    /* Styling khusus live real count */
    .live-indicator {
        display: inline-flex;
        align-items: center;
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        font-weight: 700;
        border-radius: 50px;
        padding: 0.35rem 0.85rem;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    .pulse-dot {
        width: 8px;
        height: 8px;
        background-color: #dc3545;
        border-radius: 50%;
        margin-right: 6px;
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
        animation: pulse 1.6s infinite;
    }
    @keyframes pulse {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
        }
        70% {
            transform: scale(1);
            box-shadow: 0 0 0 8px rgba(220, 53, 69, 0);
        }
        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
        }
    }
    .stat-card {
        border-radius: 16px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
    }
</style>
@endsection

@section('content')
<div class="container">
    
    <!-- Title / Live Header -->
    <div class="row align-items-center mb-5">
        <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
            <h2 class="fw-bold text-dark mb-1">Hasil Perhitungan Suara Nyata (Real Count)</h2>
            <p class="text-muted mb-0">Hasil perolehan suara pemilihan Ketua dan Wakil Ketua BEM secara langsung.</p>
        </div>
        <div class="col-md-4 text-center text-md-end">
            <div class="live-indicator border border-danger border-opacity-10 shadow-sm">
                <span class="pulse-dot"></span>
                <span>REAL-TIME UPDATE (2 DETIK)</span>
            </div>
            <div class="small text-muted mt-1" id="last-update-wrapper">
                Pembaruan Terakhir: <span id="last-update" class="fw-bold text-dark">{{ date('H:i:s') }}</span>
            </div>
        </div>
    </div>
    
    @if(!$jadwal)
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="card glass-card p-5 border-0 text-center">
                    <i class="fa-solid fa-circle-exclamation text-muted display-1 mb-4"></i>
                    <h3 class="fw-bold text-dark">Pemilihan Belum Tersedia</h3>
                    <p class="text-muted">Tidak ada jadwal pemilihan aktif yang sedang berjalan saat ini.</p>
                </div>
            </div>
        </div>
    @else
        <!-- Stats Summary Grid -->
        <div class="row g-4 mb-5">
            <!-- Total Pemilih -->
            <div class="col-md-4">
                <div class="card stat-card bg-white p-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 me-3">
                            <i class="fa-solid fa-users fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small fw-bold text-uppercase mb-1">Daftar Pemilih (DPT)</h6>
                            <h3 class="fw-bold mb-0 text-dark" id="stat-total-mahasiswa">{{ $totalMahasiswa }}</h3>
                            <small class="text-muted">Total Mahasiswa Aktif</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Suara Masuk -->
            <div class="col-md-4">
                <div class="card stat-card bg-white p-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="p-3 bg-success bg-opacity-10 text-success rounded-3 me-3">
                            <i class="fa-solid fa-square-check fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small fw-bold text-uppercase mb-1">Total Suara Masuk</h6>
                            <h3 class="fw-bold mb-0 text-dark" id="stat-suara-masuk">{{ $totalSuaraMasuk }}</h3>
                            <small class="text-muted">Jumlah partisipan voting</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Persentase Partisipasi -->
            <div class="col-md-4">
                <div class="card stat-card bg-white p-3">
                    <div class="card-body d-flex align-items-center">
                        <div class="p-3 bg-info bg-opacity-10 text-info rounded-3 me-3">
                            <i class="fa-solid fa-chart-line fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small fw-bold text-uppercase mb-1">Partisipasi (Turnout)</h6>
                            <h3 class="fw-bold mb-0 text-dark"><span id="stat-partisipasi">{{ $partisipasi }}</span>%</h3>
                            <small class="text-muted">Dari total pemilih tetap</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <!-- Left: Visualization Chart -->
            <div class="col-lg-6">
                <div class="card stat-card bg-white p-4 h-100">
                    <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-chart-pie me-2 text-primary"></i> Grafik Perolehan Suara</h5>
                    <div class="d-flex justify-content-center align-items-center py-4" style="position: relative; height: 350px;">
                        <canvas id="realCountChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Right: Candidate Summary Progress Bars -->
            <div class="col-lg-6">
                <div class="card stat-card bg-white p-4 h-100">
                    <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-list-ol me-2 text-primary"></i> Rincian Suara Kandidat</h5>
                    
                    <div class="d-flex flex-column gap-4" id="candidates-progress-container">
                        @foreach($hasil as $index => $item)
                            @php
                                $colors = ['bg-color-paslon-1', 'bg-color-paslon-2', 'bg-color-paslon-3'];
                                $colorClass = $colors[$index % count($colors)];
                            @endphp
                            <div class="candidate-stat-row" data-id="{{ $item->id_kandidat }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <span class="badge bg-secondary me-2">PASLON {{ $item->kandidat->nomor_urut }}</span>
                                        <span class="fw-bold text-dark text-truncate d-inline-block align-middle" style="max-width: 250px;">
                                            {{ $item->kandidat->nama_ketua }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold text-dark block fs-5" id="candidate-suara-{{ $item->id_kandidat }}">
                                            {{ $item->jumlah_suara }} Suara
                                        </span>
                                        <span class="text-muted small block ms-1" id="candidate-persen-{{ $item->id_kandidat }}">
                                            ({{ $item->persentase }}%)
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="progress rounded-pill shadow-inner" style="height: 14px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated {{ $colorClass }}" 
                                         role="progressbar" 
                                         id="progress-bar-{{ $item->id_kandidat }}"
                                         style="width: {{ $item->persentase }}%" 
                                         aria-valuenow="{{ $item->persentase }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    @endif

</div>
@endsection

@section('scripts')
@if($jadwal)
    <!-- Chart.js library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            var ctx = document.getElementById('realCountChart').getContext('2d');
            var realCountChart;

            // Inisialisasi Chart.js
            function initChart(labels, data, colors) {
                realCountChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        family: "'Outfit', sans-serif",
                                        size: 13,
                                        weight: '600'
                                    },
                                    padding: 20
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        var label = context.label || '';
                                        var value = context.raw || 0;
                                        var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        var percentage = total > 0 ? ((value / total) * 100).toFixed(2) : 0;
                                        return label + ': ' + value + ' suara (' + percentage + '%)';
                                    }
                                }
                            }
                        },
                        cutout: '65%'
                    }
                });
            }

            // Inisialisasi awal chart dengan data backend Laravel
            var initialLabels = [];
            var initialData = [];
            var initialColors = ['#d32f2f', '#fd7e14', '#ffb300'];

            @foreach($hasil as $index => $item)
                initialLabels.push("Paslon {{ $item->kandidat->nomor_urut }} ({{ $item->kandidat->nama_ketua }})");
                initialData.push({{ $item->jumlah_suara }});
            @endforeach

            initChart(initialLabels, initialData, initialColors);

            // AJAX jQuery setInterval Auto-Refresh 2 Detik (2000 ms)
            setInterval(function() {
                $.ajax({
                    url: "{{ route('api.realcount') }}",
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'success') {
                            // Update Timestamps
                            $('#last-update').text(response.timestamp);
                            
                            // Update Stats Card
                            $('#stat-total-mahasiswa').text(response.total_mahasiswa);
                            $('#stat-suara-masuk').text(response.total_suara_masuk);
                            $('#stat-partisipasi').text(response.partisipasi);

                            // Update Progress Bars & Text detail per kandidat
                            response.candidates.forEach(function(cand) {
                                $('#candidate-suara-' + cand.id_kandidat).text(cand.jumlah_suara + ' Suara');
                                $('#candidate-persen-' + cand.id_kandidat).text('(' + cand.persentase + '%)');
                                
                                var progressBar = $('#progress-bar-' + cand.id_kandidat);
                                progressBar.css('width', cand.persentase + '%');
                                progressBar.attr('aria-valuenow', cand.persentase);
                            });

                            // Update Chart.js Data
                            if (realCountChart) {
                                realCountChart.data.datasets[0].data = response.chart.data;
                                realCountChart.data.labels = response.chart.labels;
                                realCountChart.update();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Koneksi AJAX bermasalah: ' + error);
                    }
                });
            }, 2000); // 2000 milidetik = 2 detik
        });
    </script>
@endif
@endsection
