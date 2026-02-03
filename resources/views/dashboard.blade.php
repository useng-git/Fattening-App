@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="fade-in">
    <!-- Welcome Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
                    <p class="text-muted mb-0">
                        Selamat datang di "Fattening App" monitoring penggemukan domba dengan sistem yang modern, mudah, dan efisien.
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="badge bg-primary p-3">
                        <i class="bi bi-calendar-check fs-4"></i>
                        <div class="mt-2">{{ now()->format('d F Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Domba</h6>
                            <h2 class="mb-0">{{ $stats['total_domba'] ?? 0 }}</h2>
                            <small>{{ $stats['domba_baru_bulan_ini'] ?? 0 }} baru bulan ini</small>
                        </div>
                        <div>
                            <i class="bi bi-calculator fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Pengukuran</h6>
                            <h2 class="mb-0">{{ $stats['total_rekam_bobot'] ?? 0 }}</h2>
                            <small>{{ $stats['rekam_hari_ini'] ?? 0 }} hari ini</small>
                        </div>
                        <div>
                            <i class="bi bi-clipboard-data fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Jantan</h6>
                            <h2 class="mb-0">{{ $stats['domba_jantan'] ?? 0 }}</h2>
                            <small>{{ $stats['total_domba'] > 0 ? round(($stats['domba_jantan'] / $stats['total_domba']) * 100, 1) : 0 }}% dari total</small>
                        </div>
                        <div>
                            <i class="bi bi-gender-male fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Betina</h6>
                            <h2 class="mb-0">{{ $stats['domba_betina'] ?? 0 }}</h2>
                            <small>{{ $stats['total_domba'] > 0 ? round(($stats['domba_betina'] / $stats['total_domba']) * 100, 1) : 0 }}% dari total</small>
                        </div>
                        <div>
                            <i class="bi bi-gender-female fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts and Tables -->
    <div class="row">
        <!-- Grafik Perkembangan -->
        @if(isset($bulan_labels) && count($bulan_labels) > 0)
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Perkembangan 6 Bulan Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="developmentChart" height="250"></canvas>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Domba Terberat -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Domba Terberat</h5>
                </div>
                <div class="card-body">
                    @if(isset($domba_terberat) && $domba_terberat->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($domba_terberat as $domba)
                            <a href="{{ route('domba.show', $domba) }}" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $domba->nama_domba }}</h6>
                                    <small class="text-muted">
                                        @if($domba->jenis_kelamin == 'jantan')
                                            <span class="badge bg-primary me-1">Jantan</span>
                                        @else
                                            <span class="badge bg-danger me-1">Betina</span>
                                        @endif
                                        {{ $domba->umur_lengkap ?? '-' }}
                                    </small>
                                </div>
                                <span class="badge bg-success">
                                    {{ number_format($domba->bobot_terakhir, 1) }} kg
                                </span>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-trophy fs-1 text-muted"></i>
                            <p class="text-muted mt-3">Belum ada data domba</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Pengukuran Terbaru -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Pengukuran Terbaru</h5>
                </div>
                <div class="card-body">
                    @if(isset($pengukuran_terbaru) && $pengukuran_terbaru->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID-Domba</th>
                                        <th>Bobot</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pengukuran_terbaru as $rekam)
                                    <tr>
                                        <td>
                                            <a href="{{ route('domba.show', $rekam->domba) }}" class="text-decoration-none">
                                                {{ $rekam->domba->nama_domba }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                {{ number_format($rekam->bobot, 1) }} kg
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $rekam->tanggal_ukur->format('d/m/Y') }}
                                            </small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-clipboard-data fs-1 text-muted"></i>
                            <p class="text-muted mt-3">Belum ada data pengukuran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('domba.create') }}" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-plus-circle fs-2 mb-2"></i>
                                <span>Tambah Domba</span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('domba.index') }}" class="btn btn-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-list-ul fs-2 mb-2"></i>
                                <span>Lihat Domba</span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('domba.laporan') }}" class="btn btn-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-clipboard-data fs-2 mb-2"></i>
                                <span>Laporan</span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('dashboard') }}" class="btn btn-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-bootstrap-reboot fs-2 mb-2"></i>
                                <span>Refresh</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($bulan_labels) && count($bulan_labels) > 0)
@push('scripts')
<script>
    const ctx = document.getElementById('developmentChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($bulan_labels),
            datasets: [
                {
                    label: 'Domba Baru',
                    data: @json($domba_data ?? []),
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Pengukuran',
                    data: @json($rekam_data ?? []),
                    borderColor: '#4cc9f0',
                    backgroundColor: 'rgba(76, 201, 240, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
@endif

<style>
    .stat-card {
        border: none;
        border-radius: 12px;
        transition: transform 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-card .card-title {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }
    
    .stat-card h2 {
        font-size: 2rem;
        font-weight: 700;
    }
    
    @media (max-width: 768px) {
        .stat-card h2 {
            font-size: 1.5rem;
        }
        
        .btn-group-vertical {
            width: 100%;
        }
    }
</style>
@endsection