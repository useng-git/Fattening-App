@extends('layouts.app')

@section('title', 'Detail Domba')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div class="flex-grow-1">
                    <h4 class="mb-2">{{ $domba->nama_domba }}</h4>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        @if($domba->jenis_kelamin == 'jantan')
                            <span class="badge bg-primary">Jantan</span>
                        @else
                            <span class="badge bg-danger">Betina</span>
                        @endif
                        
                        @if($domba->bobot_terakhir > 0)
                            <span class="badge bg-success">{{ number_format($domba->bobot_terakhir, 1) }} kg</span>
                        @else
                            <span class="badge bg-warning">Belum diukur</span>
                        @endif
                        
                        @if($domba->umur_lengkap)
                            <span class="badge bg-info">{{ $domba->umur_lengkap }}</span>
                        @endif
                    </div>
                </div>
                <div class="btn-group w-100 w-md-auto flex-wrap mt-2 mt-md-0">
                    <a href="{{ route('rekam-bobot.create', $domba) }}" class="btn btn-success btn-sm btn-action">
                        <i class="bi bi-plus-circle me-1 me-md-2"></i>
                        <span class="d-none d-md-inline">Tambah Bobot</span>
                        <span class="d-inline d-md-none">Bobot</span>
                    </a>
                    <a href="{{ route('domba.edit', $domba) }}" class="btn btn-warning btn-sm btn-action">
                        <i class="bi bi-pencil me-1 me-md-2"></i>
                        <span class="d-none d-md-inline">Edit</span>
                    </a>
                    <a href="{{ route('domba.index') }}" class="btn btn-secondary btn-sm btn-action">
                        <i class="bi bi-arrow-left me-1 me-md-2"></i>
                        <span class="d-none d-md-inline">Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-3">
        <!-- Informasi Domba -->
        <div class="col-12 col-lg-4 order-2 order-lg-1">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>Informasi Domba
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="fw-medium text-truncate me-2">ID-Domba:</span>
                            <span class="fw-bold text-end text-truncate">{{ $domba->nama_domba }}</span>
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="fw-medium text-truncate me-2">Jenis Kelamin:</span>
                            @if($domba->jenis_kelamin == 'jantan')
                                <span class="badge bg-primary">Jantan</span>
                            @else
                                <span class="badge bg-danger">Betina</span>
                            @endif
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="fw-medium text-truncate me-2">Tanggal Lahir:</span>
                            <span class="text-end">
                                @if($domba->tanggal_lahir)
                                    <span class="d-none d-md-inline">{{ $domba->tanggal_lahir->format('d F Y') }}</span>
                                    <span class="d-inline d-md-none">{{ $domba->tanggal_lahir->format('d/m/Y') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="fw-medium text-truncate me-2">Umur:</span>
                            <span>
                                @if($domba->umur_lengkap)
                                    <span class="badge bg-info">{{ $domba->umur_lengkap }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="fw-medium text-truncate me-2">Indukan:</span>
                            <span class="text-end">{{ $domba->induk ?? '-' }}</span>
                        </div>
                        
                        <div class="list-group-item px-0 py-2">
                            <div class="fw-medium mb-1">Catatan:</div>
                            <div class="text-muted small">{{ $domba->catatan ?? '-' }}</div>
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="fw-medium text-truncate me-2">Tanggal Didaftarkan:</span>
                            <small class="text-muted text-end">
                                <span class="d-none d-md-inline">{{ $domba->created_at->format('d/m/Y H:i') }}</span>
                                <span class="d-inline d-md-none">{{ $domba->created_at->format('d/m/Y') }}</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Statistik Bobot -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>Statistik Bobot
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $bobotData = $domba->rekamBobots()->orderBy('tanggal_ukur')->get();
                        $bobotAwal = $bobotData->first();
                        $bobotAkhir = $bobotData->last();
                    @endphp
                    
                    @if($bobotAwal && $bobotAkhir)
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-truncate me-2">Bobot Awal:</span>
                            <span class="fw-bold">{{ number_format($bobotAwal->bobot, 1) }} kg</span>
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-truncate me-2">Bobot Terakhir:</span>
                            <span class="fw-bold">{{ number_format($bobotAkhir->bobot, 1) }} kg</span>
                        </div>
                        
                        @if($bobotData->count() > 1)
                        @php
                            $pertambahan = $bobotAkhir->bobot - $bobotAwal->bobot;
                            $selisihHari = $bobotAwal->tanggal_ukur->diffInDays($bobotAkhir->tanggal_ukur);
                            $pertambahanPerHari = $selisihHari > 0 ? $pertambahan / $selisihHari : 0;
                        @endphp
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-truncate me-2">Pertambahan:</span>
                            <span class="fw-bold {{ $pertambahan >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $pertambahan >= 0 ? '+' : '' }}{{ number_format($pertambahan, 1) }} kg
                            </span>
                        </div>
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-truncate me-2">Rata-rata/bulan:</span>
                            <span>{{ number_format($pertambahanPerHari * 30, 2) }} kg</span>
                        </div>
                        @endif
                        
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-truncate me-2">Jumlah Pengukuran:</span>
                            <span class="badge bg-primary">{{ $bobotData->count() }} kali</span>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="bi bi-graph-up text-muted display-6"></i>
                        <p class="text-muted mt-2 mb-0">Belum ada data pengukuran</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Grafik dan Riwayat -->
        <div class="col-12 col-lg-8 order-1 order-lg-2">
            <!-- Grafik -->
            @if($rekamBobots->count() > 0)
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>Perkembangan Bobot
                    </h5>
                </div>
                <div class="card-body p-2 p-sm-3">
                    <div class="chart-container" style="position: relative; height: 200px; width:100%">
                        <canvas id="bobotChart"></canvas>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Riwayat Pengukuran -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history me-2"></i>Riwayat Pengukuran
                        </h5>
                        <span class="badge bg-primary">{{ $rekamBobots->total() }} data</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($rekamBobots->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th width="50" class="d-none d-sm-table-cell">#</th>
                                        <th>Tanggal</th>
                                        <th>Bobot</th>
                                        <th class="d-none d-md-table-cell">Kondisi</th>
                                        <th width="100" class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rekamBobots as $rekam)
                                    <tr>
                                        <td class="d-none d-sm-table-cell">{{ ($rekamBobots->currentPage() - 1) * $rekamBobots->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-medium">{{ $rekam->tanggal_ukur->format('d/m/Y') }}</div>
                                            <small class="text-muted d-block">{{ $rekam->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="badge bg-success align-self-start">{{ number_format($rekam->bobot, 1) }} kg</span>
                                                @if(!$loop->first)
                                                    @php
                                                        $sebelumnya = $rekamBobots[$loop->index - 1];
                                                        $selisih = $rekam->bobot - $sebelumnya->bobot;
                                                    @endphp
                                                    @if($selisih > 0)
                                                        <small class="text-success mt-1">
                                                            +{{ number_format($selisih, 1) }} kg
                                                        </small>
                                                    @elseif($selisih < 0)
                                                        <small class="text-danger mt-1">
                                                            {{ number_format($selisih, 1) }} kg
                                                        </small>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            @if($rekam->kondisi_kesehatan)
                                                <span data-bs-toggle="tooltip" data-bs-title="{{ $rekam->kondisi_kesehatan }}">
                                                    {{ Str::limit($rekam->kondisi_kesehatan, 20) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('rekam-bobot.edit', [$domba, $rekam]) }}" 
                                                   class="btn btn-warning btn-action-sm"
                                                   data-bs-toggle="tooltip" 
                                                   data-bs-title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-danger btn-action-sm" 
                                                        onclick="confirmDeleteRekam({{ $rekam->id }})"
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                            <form id="delete-rekam-{{ $rekam->id }}" 
                                                  action="{{ route('rekam-bobot.destroy', [$domba, $rekam]) }}" 
                                                  method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if($rekamBobots->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $rekamBobots->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-clipboard-data text-muted display-6"></i>
                            <h4 class="mt-3 mb-2">Belum ada riwayat pengukuran</h4>
                            <p class="text-muted mb-3">Mulai rekam bobot domba untuk memantau pertumbuhannya</p>
                            <a href="{{ route('rekam-bobot.create', $domba) }}" class="btn btn-success">
                                <i class="bi bi-plus-circle me-2"></i>Tambah Pengukuran
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($rekamBobots->count() > 0)
@push('scripts')
<script>
function confirmDeleteRekam(id) {
    if (confirm('Apakah Anda yakin ingin menghapus rekam bobot ini?')) {
        document.getElementById(`delete-rekam-${id}`).submit();
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});

// Grafik bobot
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('bobotChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const dataGrafik = @json($dataGrafik);
    
    const labels = dataGrafik.map(item => {
        // Shorten dates for mobile
        if (window.innerWidth < 768) {
            return item.tanggal.split('-').slice(1).join('/'); // Show only month/day for mobile
        }
        return item.tanggal;
    });
    const data = dataGrafik.map(item => item.bobot);
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Bobot (kg)',
                data: data,
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4361ee',
                pointBorderColor: '#fff',
                pointBorderWidth: 1.5,
                pointRadius: window.innerWidth < 768 ? 3 : 4,
                pointHoverRadius: window.innerWidth < 768 ? 5 : 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            size: window.innerWidth < 768 ? 11 : 12
                        }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    padding: 8,
                    titleFont: {
                        size: 12
                    },
                    bodyFont: {
                        size: 12
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Bobot (kg)',
                        font: {
                            size: window.innerWidth < 768 ? 11 : 12
                        }
                    },
                    ticks: {
                        font: {
                            size: window.innerWidth < 768 ? 10 : 11
                        },
                        padding: 5
                    },
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    title: {
                        display: window.innerWidth >= 576,
                        text: 'Tanggal Pengukuran',
                        font: {
                            size: window.innerWidth < 768 ? 11 : 12
                        }
                    },
                    ticks: {
                        font: {
                            size: window.innerWidth < 768 ? 9 : 10
                        },
                        maxRotation: window.innerWidth < 768 ? 45 : 0,
                        padding: 8
                    },
                    grid: {
                        drawBorder: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'nearest'
            },
            elements: {
                line: {
                    tension: 0.4
                }
            }
        }
    });
    
    // Update chart on window resize
    window.addEventListener('resize', function() {
        chart.update();
    });
});
</script>
@endpush
@endif

<style>
.list-group-item {
    border-color: #eef2f7;
}

.list-group-item:last-child {
    border-bottom: none;
}

/* Button Responsive Styles */
.btn-action {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.btn-action-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.btn-group {
    gap: 2px;
}

.btn-group > .btn {
    flex: 1;
    min-width: 70px;
}

/* Mobile Optimizations */
@media (max-width: 768px) {
    .card-header h5 {
        font-size: 1.1rem;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.35em 0.65em;
    }
    
    .list-group-item {
        padding: 10px 0;
    }
    
    .table th, 
    .table td {
        padding: 0.5rem;
    }
    
    .chart-container {
        height: 180px !important;
    }
}

@media (max-width: 576px) {
    .btn-group {
        width: 100%;
    }
    
    .btn-group > .btn {
        min-width: 0;
        padding: 0.375rem 0.5rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .table {
        font-size: 0.875rem;
    }
    
    h4 {
        font-size: 1.25rem;
    }
    
    .chart-container {
        height: 160px !important;
    }
}

/* Extra small devices */
@media (max-width: 400px) {
    .btn-group > .btn {
        padding: 0.375rem 0.375rem;
        font-size: 0.75rem;
    }
    
    .btn-group > .btn i {
        margin-right: 0 !important;
    }
    
    .table {
        font-size: 0.8rem;
    }
    
    .table-responsive {
        margin: 0 -1rem;
        padding: 0 1rem;
    }
}

/* Text truncation for small screens */
.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
@endsection