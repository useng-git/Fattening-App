@extends('layouts.app')

@section('title', 'Daftar Domba')

@section('content')
<div class="fade-in">
    <!-- Header with Actions -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h4 class="mb-0">Daftar Domba</h4>
                    <p class="text-muted mb-0">Kelola data domba Anda</p>
                </div>
                <div class="w-100 w-md-auto">
                    <a href="{{ route('domba.create') }}" class="btn btn-primary w-100 w-md-auto">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Domba
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Cari nama domba..." id="searchInput">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select class="form-select" id="filterGender">
                        <option value="">Semua Jenis Kelamin</option>
                        <option value="jantan">Jantan</option>
                        <option value="betina">Betina</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select class="form-select" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="with_data">Sudah Diukur</option>
                        <option value="without_data">Belum Diukur</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Summary -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card bg-light h-100">
                <div class="card-body text-center p-3">
                    <h6 class="text-muted mb-2">Total Domba</h6>
                    <h3 class="mb-0">{{ $dombas->total() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-light h-100">
                <div class="card-body text-center p-3">
                    <h6 class="text-muted mb-2">Sudah Diukur</h6>
                    <h3 class="mb-0">{{ $dombas->where('bobot_terakhir', '>', 0)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-light h-100">
                <div class="card-body text-center p-3">
                    <h6 class="text-muted mb-2">Jantan</h6>
                    <h3 class="mb-0">{{ $dombas->where('jenis_kelamin', 'jantan')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-light h-100">
                <div class="card-body text-center p-3">
                    <h6 class="text-muted mb-2">Betina</h6>
                    <h3 class="mb-0">{{ $dombas->where('jenis_kelamin', 'betina')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Domba Table -->
    <div class="card">
        <div class="card-body">
            @if($dombas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="dombaTable">
                        <thead>
                            <tr>
                                <th width="40" class="d-none d-md-table-cell">#</th>
                                <th>Domba</th>
                                <th width="100" class="d-none d-md-table-cell">JK</th>
                                <th width="100" class="d-none d-md-table-cell">Umur</th>
                                <th>Bobot</th>
                                <th width="160" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dombas as $domba)
                            <tr>
                                <td class="d-none d-md-table-cell">{{ ($dombas->currentPage() - 1) * $dombas->perPage() + $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            @if($domba->jenis_kelamin == 'jantan')
                                                <i class="bi bi-gender-male text-primary"></i>
                                            @else
                                                <i class="bi bi-gender-female text-danger"></i>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $domba->nama_domba }}</h6>
                                            <div class="d-flex flex-wrap gap-2">
                                                <span class="badge d-md-none">
                                                    @if($domba->jenis_kelamin == 'jantan')
                                                        Jantan
                                                    @else
                                                        Betina
                                                    @endif
                                                </span>
                                                @if($domba->umur_lengkap)
                                                    <span class="badge bg-info d-md-none">{{ $domba->umur_lengkap }}</span>
                                                @endif
                                                @if($domba->induk)
                                                    <small class="text-muted d-block d-md-inline">Induk: {{ $domba->induk }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if($domba->jenis_kelamin == 'jantan')
                                        <span class="badge bg-primary">Jantan</span>
                                    @else
                                        <span class="badge bg-danger">Betina</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if($domba->umur_lengkap)
                                        <span class="badge bg-info">{{ $domba->umur_lengkap }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($domba->bobot_terakhir > 0)
                                        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center">
                                            <span class="badge bg-success mb-1 mb-md-0 me-md-2">
                                                {{ number_format($domba->bobot_terakhir, 1) }} kg
                                            </span>
                                            @php
                                                $rekamTerakhir = $domba->rekamBobots->first();
                                            @endphp
                                            @if($rekamTerakhir)
                                                <small class="text-muted">
                                                    {{ $rekamTerakhir->tanggal_ukur->format('d/m') }}
                                                </small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-warning">Belum diukur</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('domba.show', $domba) }}" 
                                           class="btn btn-info" 
                                           title="Detail"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top">
                                            <i class="bi bi-eye d-none d-md-inline"></i>
                                            <span class="d-inline d-md-none">Detail</span>
                                        </a>
                                        <a href="{{ route('domba.edit', $domba) }}" 
                                           class="btn btn-warning" 
                                           title="Edit"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top">
                                            <i class="bi bi-pencil d-none d-md-inline"></i>
                                            <span class="d-inline d-md-none">Edit</span>
                                        </a>
                                        <a href="{{ route('rekam-bobot.create', $domba) }}" 
                                           class="btn btn-success" 
                                           title="Tambah Bobot"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top">
                                            <i class="bi bi-plus-circle d-none d-md-inline"></i>
                                            <span class="d-inline d-md-none">Bobot</span>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger" 
                                                title="Hapus"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                onclick="confirmDelete({{ $domba->id }}, '{{ $domba->nama_domba }}')">
                                            <i class="bi bi-trash d-none d-md-inline"></i>
                                            <span class="d-inline d-md-none">Hapus</span>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $domba->id }}" 
                                          action="{{ route('domba.destroy', $domba) }}" 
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
                @if($dombas->hasPages())
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                    <div class="text-muted text-center text-md-start">
                        Menampilkan {{ $dombas->firstItem() }} - {{ $dombas->lastItem() }} dari {{ $dombas->total() }}
                    </div>
                    <nav class="w-100 w-md-auto">
                        {{ $dombas->links('pagination::bootstrap-5') }}
                    </nav>
                </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h4 class="mt-4">Belum ada data domba</h4>
                    <p class="text-muted">Tambahkan domba pertama Anda untuk memulai</p>
                    <a href="{{ route('domba.create') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Domba Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(id, nama) {
    if (confirm(`Apakah Anda yakin ingin menghapus domba "${nama}"?`)) {
        document.getElementById(`delete-form-${id}`).submit();
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#dombaTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }
    
    // Filter by gender
    const filterGender = document.getElementById('filterGender');
    if (filterGender) {
        filterGender.addEventListener('change', function() {
            const filter = this.value;
            const rows = document.querySelectorAll('#dombaTable tbody tr');
            
            rows.forEach(row => {
                const genderCell = row.querySelector('td:nth-child(2) .badge, td:nth-child(3)');
                const gender = genderCell ? genderCell.textContent.toLowerCase() : '';
                
                if (!filter || gender.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Filter by status
    const filterStatus = document.getElementById('filterStatus');
    if (filterStatus) {
        filterStatus.addEventListener('change', function() {
            const filter = this.value;
            const rows = document.querySelectorAll('#dombaTable tbody tr');
            
            rows.forEach(row => {
                const statusCell = row.querySelector('td:nth-child(4)');
                const hasData = statusCell.textContent.includes('kg');
                
                if (!filter || 
                    (filter === 'with_data' && hasData) || 
                    (filter === 'without_data' && !hasData)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>
@endpush

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

/* Responsive table adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
        border: 0;
    }
    
    .table-responsive table {
        margin-bottom: 0;
    }
    
    .btn-group {
        flex-wrap: nowrap;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        min-width: 60px;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.25em 0.6em;
    }
}

/* Extra small devices */
@media (max-width: 576px) {
    .avatar-circle {
        width: 32px;
        height: 32px;
        font-size: 1rem;
    }
    
    .btn-group {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-group .btn {
        width: 100%;
        margin-bottom: 2px;
        justify-content: center;
    }
    
    h4 {
        font-size: 1.25rem;
    }
    
    h6 {
        font-size: 0.9rem;
    }
}
</style>
@endsection