@extends('layouts.app')

@section('title', 'Laporan Bobot Domba')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="card mb-3">
        <div class="card-body p-3">
            <div class="d-flex flex-column gap-3">
                <div>
                    <h4 class="mb-1">Laporan Bobot Domba</h4>
                    <p class="text-muted mb-0 small">Rekapitulasi data bobot domba</p>
                </div>
                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    <a href="{{ route('domba.index') }}" class="btn btn-secondary btn-sm flex-fill flex-md-none px-2">
                        <i class="bi bi-arrow-left me-1"></i>
                        <span class="d-none d-sm-inline">Kembali</span>
                    </a>
                    <button onclick="printReport()" class="btn btn-primary btn-sm flex-fill flex-md-none px-2">
                        <i class="bi bi-printer me-1"></i>
                        <span class="d-none d-sm-inline">Cetak</span>
                        <span class="d-inline d-sm-none">Print</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Inisialisasi variabel sebelum loop -->
    @php
        $totalBobot = 0;
        $jumlahTerdokumentasi = 0;
        $jumlahJantan = 0;
        $jumlahBetina = 0;
        // Hitung statistik dari data laporan
        foreach($laporan as $item) {
            if ($item->bobot_terakhir > 0) {
                $totalBobot += $item->bobot_terakhir;
                $jumlahTerdokumentasi++;
            }
            if ($item->jenis_kelamin == 'jantan') {
                $jumlahJantan++;
            } else {
                $jumlahBetina++;
            }
        }
        $rataRata = $jumlahTerdokumentasi > 0 ? $totalBobot / $jumlahTerdokumentasi : 0;
        $persentaseTerdokumentasi = $laporan->total() > 0 ? round(($jumlahTerdokumentasi / $laporan->total()) * 100, 1) : 0;
    @endphp
    <!-- Print Header (Hidden for normal view) -->
    <div class="print-header d-none">
        <div class="text-center mb-3">
            <div style="border-bottom: 1px solid #2c3e50; padding-bottom: 10px; margin-bottom: 15px;">
                
            </div>
            
            <div class="d-flex justify-content-center gap-4 mb-3">
    <div class="stat-card">
        <div class="stat-label">Jantan</div>
        <div class="stat-value">{{ $jumlahJantan }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Betina</div>
        <div class="stat-value">{{ $jumlahBetina }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Domba</div>
        <div class="stat-value">{{ $laporan->total() }}</div>
    </div>
</div>

<style>
    .stat-card {
    text-align: center;
    padding: 12px 20px;
    background: #ffffff;
    border-radius: 8px;
    min-width: 120px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
}

.stat-label {
    font-size: 11px;
    color: #6c757d;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value {
    font-size: 16px;
    font-weight: 600;
    color: #212529;
}
    /* Optional: Add subtle background color variation for each card */
    .stat-card:nth-child(1) {
        border-top: 3px solid #4e73df;
    }
    
    .stat-card:nth-child(2) {
        border-top: 3px solid #e74a3b;
    }
    
    .stat-card:nth-child(3) {
        border-top: 3px solid #1cc88a;
    }
</style>
        </div>
    </div>

    <!-- Info pagination -->
    @if($laporan->hasPages())
    <div class="card mb-3 d-print-none">
        <div class="card-body p-2">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    <span class="d-none d-md-inline">Menampilkan {{ $laporan->firstItem() ?? 0 }}-{{ $laporan->lastItem() ?? 0 }} dari {{ $laporan->total() }}</span>
                    <span class="d-inline d-md-none">{{ $laporan->firstItem() ?? 0 }}-{{ $laporan->lastItem() ?? 0 }}/{{ $laporan->total() }}</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Statistik Ringkas (Mobile First) -->
    @if($laporan->count() > 0)
    <div class="row g-1 g-sm-2 mb-3 d-print-none">
        <div class="col-6 col-sm-3">
            <div class="card text-white bg-primary h-100 border-0 shadow-sm">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-white-50">Total</div>
                            <div class="h4 mb-0">{{ $laporan->total() }}</div>
                        </div>
                        <div class="ms-2">
                            <i class="bi bi-calculator" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card text-white bg-success h-100 border-0 shadow-sm">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-white-50">Diukur</div>
                            <div class="h4 mb-0">{{ $jumlahTerdokumentasi }}</div>
                            <small class="text-white-50">{{ $persentaseTerdokumentasi }}%</small>
                        </div>
                        <div class="ms-2">
                            <i class="bi bi-check-circle" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card text-white bg-warning h-100 border-0 shadow-sm">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-white-50">Belum</div>
                            <div class="h4 mb-0">{{ $laporan->total() - $jumlahTerdokumentasi }}</div>
                        </div>
                        <div class="ms-2">
                            <i class="bi bi-exclamation-circle" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-sm-3">
            <div class="card text-white bg-info h-100 border-0 shadow-sm">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="small text-white-50">Rata²</div>
                            <div class="h4 mb-0">{{ number_format($rataRata, 1) }}<small class="fs-6">kg</small></div>
                        </div>
                        <div class="ms-2">
                            <i class="bi bi-bar-chart" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Laporan Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                <table class="table table-hover mb-0">
                    <thead class="sticky-top" style="top: 0; z-index: 1; background: white;">
                        <tr class="table-light">
                            <th width="40">No</th>
                            <th>ID Domba</th>
                            <th class="d-none d-md-table-cell">Jenis Kelamin</th>
                            <th>Umur</th>
                            <th>Bobot (kg)</th>
                            <th class="d-none d-lg-table-cell">Tanggal Ukur</th>
                            <th class="d-none d-lg-table-cell">Status</th>
                            <th width="100" class="text-center d-lg-none">Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $item)
                        @php
                            $tanggalUkur = $item->tanggal_ukur_terakhir ? \Carbon\Carbon::parse($item->tanggal_ukur_terakhir) : null;
                            $selisihHari = $tanggalUkur ? (int) now()->diffInDays($tanggalUkur) : null;

                            // Calculate age for display
                            $umurText = '-';
                            $umurDetail = '-';
                            if ($item->tanggal_lahir) {
                                $lahir = \Carbon\Carbon::parse($item->tanggal_lahir);
                                $umur = $lahir->diff(now());
                                
                                if ($umur->y > 0) {
                                    $umurText = $umur->y . ' tahun';
                                    if ($umur->m > 0) {
                                        $umurText .= ' ' . $umur->m . ' bulan';
                                    }
                                } else {
                                    if ($umur->m > 0) {
                                        $umurText = $umur->m . ' bulan';
                                        if ($umur->d > 0) {
                                            $umurText .= ' ' . $umur->d . ' hari';
                                        }
                                    } else {
                                        $umurText = $umur->d . ' hari';
                                    }
                                }
                                
                                $umurDetail = 'Lahir: ' . $item->tanggal_lahir->format('d/m/Y');
                            }
                            
                            // Status untuk print dan display
                            $statusText = '-';
                            $statusClass = 'text-muted';
                            $statusBadge = 'bg-secondary';
                            if($selisihHari !== null) {
                                if($selisihHari == 0) {
                                    $statusText = 'Hari ini';
                                    $statusClass = 'text-success';
                                    $statusBadge = 'bg-success';
                                } elseif($selisihHari <= 7) {
                                    $statusText = $selisihHari . ' hari lalu';
                                    $statusClass = 'text-info';
                                    $statusBadge = 'bg-info';
                                } elseif($selisihHari <= 30) {
                                    $statusText = $selisihHari . ' hari lalu';
                                    $statusClass = 'text-warning';
                                    $statusBadge = 'bg-warning';
                                } else {
                                    $statusText = $selisihHari . ' hari lalu';
                                    $statusClass = 'text-danger';
                                    $statusBadge = 'bg-danger';
                                }
                            }
                            
                            // Info untuk mobile
                            $mobileInfo = '';
                            if ($item->jenis_kelamin == 'jantan') {
                                $mobileInfo .= '<span class="badge bg-primary me-1">J</span>';
                            } else {
                                $mobileInfo .= '<span class="badge bg-danger me-1">B</span>';
                            }
                            if ($tanggalUkur) {
                                $mobileInfo .= '<small class="text-muted">' . $tanggalUkur->format('d/m') . '</small>';
                            }
                        @endphp
                        <tr>
                            <td class="align-middle text-center fw-medium">
                                {{ ($laporan->currentPage() - 1) * $laporan->perPage() + $loop->iteration }}
                            </td>
                            <td class="align-middle">
                                <div class="d-flex align-items-start">
                                    <div class="avatar-circle me-2 d-none d-sm-flex">
                                        @if($item->jenis_kelamin == 'jantan')
                                            <i class="bi bi-gender-male text-primary small"></i>
                                        @else
                                            <i class="bi bi-gender-female text-danger small"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $item->nama_domba }}</div>
                                        @if($item->induk)
                                            <small class="text-muted d-block" style="font-size: 0.75rem;">Induk: {{ $item->induk }}</small>
                                        @endif
                                        @if($item->tanggal_lahir)
                                            <small class="text-muted d-block d-md-none" style="font-size: 0.75rem;">Lahir: {{ $item->tanggal_lahir->format('d/m/Y') }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell align-middle">
                                @if($item->jenis_kelamin == 'jantan')
                                    <span class="badge bg-primary">Jantan</span>
                                @else
                                    <span class="badge bg-danger">Betina</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div data-toggle="tooltip" title="{{ $umurDetail }}">
                                    <span class="badge bg-info">{{ $umurText }}</span>
                                </div>
                            </td>
                            <td class="align-middle">
                                @if($item->bobot_terakhir > 0)
                                    <div class="fw-bold text-success">{{ number_format($item->bobot_terakhir, 1) }} kg</div>
                                    @if($tanggalUkur && !$loop->first)
                                        @php
                                            $sebelumnya = $laporan[$loop->index - 1];
                                            if($sebelumnya->bobot_terakhir > 0) {
                                                $selisih = $item->bobot_terakhir - $sebelumnya->bobot_terakhir;
                                                if($selisih > 0) {
                                                    echo '<small class="text-success">↑ ' . number_format($selisih, 1) . ' kg</small>';
                                                } elseif($selisih < 0) {
                                                    echo '<small class="text-danger">↓ ' . number_format(abs($selisih), 1) . ' kg</small>';
                                                }
                                            }
                                        @endphp
                                    @endif
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell align-middle">
                                @if($tanggalUkur)
                                    <div>{{ $tanggalUkur->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $tanggalUkur->diffForHumans() }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell align-middle">
                                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                            </td>
                            <td class="text-center align-middle d-lg-none">
                                <div>{!! $mobileInfo !!}</div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle d-block mb-2" style="font-size: 2rem;"></i>
                                <span>Belum ada data laporan</span>
                            </td>
                        </tr>
                        @endforelse
                        
                        @if($laporan->count() > 0)
                        <tr style="background-color: #f8f9fa; font-weight: bold;">
                            <td colspan="4" class="text-end align-middle">
                                <div class="pe-3">Rata-rata Bobot</div>
                            </td>
                            <td class="align-middle">
                                @if($jumlahTerdokumentasi > 0)
                                    <div class="fw-bold text-primary">{{ number_format($rataRata, 1) }} kg</div>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">
                                        {{ $jumlahTerdokumentasi }} dari {{ $laporan->total() }} domba
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td colspan="3" class="align-middle">
                                <small class="text-muted">
                                    Data per {{ now()->format('d/m/Y H:i') }}
                                </small>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination untuk laporan -->
        @if($laporan->hasPages())
        <div class="card-footer d-print-none p-2">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div class="text-muted small">
                    Halaman {{ $laporan->currentPage() }}/{{ $laporan->lastPage() }}
                </div>
                <nav aria-label="Page navigation">
                    {{ $laporan->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
/* Normal view styles */
.avatar-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

/* Table styling */
.table th {
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    vertical-align: middle;
}

/* Badge styling */
.badge {
    font-weight: 500;
    letter-spacing: 0.3px;
}

/* ===== PRINT STYLES ===== */
@media print {
    /* Reset */
    * {
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
        box-shadow: none !important;
        text-shadow: none !important;
    }
    
    body {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 12px;
        line-height: 1.4;
        color: #000;
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Hide unnecessary elements */
    .sidebar, .navbar, .btn, .d-print-none,
    .pagination, .card-footer, .row.g-2,
    .avatar-circle, .badge.bg-primary, .badge.bg-danger,
    .badge.bg-info, .badge.bg-success, .badge.bg-warning,
    .badge.bg-secondary, i.bi, [class*="bi-"],
    .sticky-top {
        display: none !important;
    }
    
    /* Show print header */
    .print-header {
        display: block !important;
        margin-bottom: 15px;
        page-break-after: avoid;
    }
    
    /* Card styling for print */
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        margin: 0 !important;
        page-break-inside: avoid;
    }
    
    .card-body {
        padding: 0 !important;
    }
    
    /* Table styling for print */
    .table-responsive {
        overflow: visible !important;
        max-height: none !important;
    }
    
    .table {
        width: 100% !important;
        border-collapse: collapse;
        font-size: 11px;
        margin: 0 !important;
        page-break-inside: avoid;
    }
    
    .table th {
        background-color: #f8f9fa !important;
        color: #000 !important;
        border-bottom: 2px solid #000 !important;
        padding: 8px 6px !important;
        font-weight: bold;
        text-align: left;
    }
    
    .table td {
        padding: 6px !important;
        border-bottom: 1px solid #ddd !important;
        color: #000 !important;
    }
    
    .table tr:nth-child(even) td {
        background-color: #f9f9f9 !important;
    }
    
    /* Print specific columns */
    .d-none.d-md-table-cell,
    .d-none.d-lg-table-cell {
        display: table-cell !important;
    }
    
    .d-lg-none {
        display: none !important;
    }
    
    /* Print text styling */
    .table td .fw-bold {
        color: #000 !important;
        font-weight: bold !important;
    }
    
    .table td .text-success {
        color: #000 !important;
        font-weight: bold !important;
    }
    
    .table td .text-muted {
        color: #666 !important;
    }
    
    /* Summary row for print */
    tr[style*="background-color: #f8f9fa"] {
        background-color: #e9ecef !important;
        border-top: 2px solid #000 !important;
    }
    
    tr[style*="background-color: #f8f9fa"] td {
        font-weight: bold !important;
        padding: 8px 6px !important;
    }
    
    /* Page setup */
    @page {
        size: A4 portrait;
        margin: 15mm 10mm;
        
        @top-center {
            content: "Laporan Bobot Domba";
            font-size: 11px;
            color: #666;
            font-weight: normal;
        }
        
        @bottom-center {
            content: "Halaman " counter(page) " dari " counter(pages);
            font-size: 10px;
            color: #666;
            margin-top: 5mm;
        }
    }
    
    /* Page breaks */
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    
    thead {
        display: table-header-group;
    }
    
    tfoot {
        display: table-footer-group;
    }
    
    /* Footer info */
    .print-footer {
        display: block !important;
        margin-top: 20px;
        padding-top: 10px;
        border-top: 1px solid #ddd;
        font-size: 10px;
        color: #666;
        text-align: right;
    }
}

/* ===== MOBILE STYLES ===== */
@media (max-width: 768px) {
    .table {
        font-size: 0.8rem;
    }
    
    .table th, 
    .table td {
        padding: 0.5rem !important;
    }
    
    .h4 {
        font-size: 1.1rem;
    }
    
    .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
    }
    
    .avatar-circle {
        width: 28px;
        height: 28px;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .table {
        font-size: 0.75rem;
    }
    
    .table th, 
    .table td {
        padding: 0.4rem !important;
    }
    
    .card-body {
        padding: 0.75rem !important;
    }
    
    .btn {
        padding: 0.25rem 0.375rem;
        font-size: 0.7rem;
    }
    
    .avatar-circle {
        width: 24px;
        height: 24px;
        font-size: 0.8rem;
    }
    
    .badge {
        font-size: 0.65rem;
    }
}

@media (max-width: 400px) {
    .table {
        font-size: 0.7rem;
    }
    
    .table th, 
    .table td {
        padding: 0.3rem !important;
    }
    
    .h4 {
        font-size: 1rem;
    }
    
    .btn {
        padding: 0.2rem 0.3rem;
        font-size: 0.65rem;
    }
    
    .badge {
        font-size: 0.6rem;
        padding: 0.15rem 0.3rem;
    }
}

/* Tooltip styling */
[data-toggle="tooltip"] {
    cursor: help;
    border-bottom: 1px dotted #999;
}
</style>
@endpush

@push('scripts')
<script>
// Auto-adjust table height on mobile
function adjustTableHeight() {
    const tableContainer = document.querySelector('.table-responsive');
    if (tableContainer && window.innerWidth < 768) {
        const windowHeight = window.innerHeight;
        const headerOffset = 200;
        tableContainer.style.maxHeight = (windowHeight - headerOffset) + 'px';
    }
}

// Enhanced print function
function printReport() {
    // Backup original styles
    const originalStyles = {};
    const elements = document.querySelectorAll('.card, .table, .table th, .table td, body');
    elements.forEach(el => {
        originalStyles[el] = el.getAttribute('style');
    });
    
    // Show all columns for print
    document.querySelectorAll('.d-none.d-md-table-cell, .d-none.d-lg-table-cell').forEach(el => {
        el.classList.remove('d-none');
    });
    
    // Hide mobile columns
    document.querySelectorAll('.d-lg-none').forEach(el => {
        el.classList.add('d-none');
    });
    
    // Show print header
    document.querySelector('.print-header')?.classList.remove('d-none');
    
    // Remove badge colors for print
    document.querySelectorAll('.badge').forEach(badge => {
        badge.classList.remove('bg-primary', 'bg-danger', 'bg-info', 'bg-success', 'bg-warning', 'bg-secondary');
        badge.style.backgroundColor = '#f8f9fa';
        badge.style.color = '#000';
        badge.style.border = '1px solid #ddd';
    });
    
    // Prepare page title
    const originalTitle = document.title;
    document.title = 'Laporan Bobot Domba - ' + new Date().toLocaleDateString('id-ID');
    
    // Trigger print
    setTimeout(() => {
        window.print();
        
        // Restore after printing
        setTimeout(() => {
            document.title = originalTitle;
            document.querySelector('.print-header')?.classList.add('d-none');
            
            // Restore hidden columns
            document.querySelectorAll('.d-md-table-cell, .d-lg-table-cell').forEach(el => {
                el.classList.add('d-none');
            });
            
            // Show mobile columns
            document.querySelectorAll('.d-lg-none').forEach(el => {
                el.classList.remove('d-none');
            });
            
            // Restore badge colors
            document.querySelectorAll('.badge').forEach(badge => {
                badge.style.backgroundColor = '';
                badge.style.color = '';
                badge.style.border = '';
            });
        }, 500);
    }, 1000);
}

// Initialize on load
document.addEventListener('DOMContentLoaded', function() {
    adjustTableHeight();
    window.addEventListener('resize', adjustTableHeight);
    
    // Initialize tooltips
    const tooltips = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'))
        .map(function (tooltip) {
            return new bootstrap.Tooltip(tooltip)
        });
});
</script>
@endpush
@endsection