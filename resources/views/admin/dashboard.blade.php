@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="fade-in">
    <!-- Welcome -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">Admin Dashboard</h4>
                    <p class="text-muted mb-0">
                        Selamat datang di panel administrator. Kelola sistem dan user dengan mudah.
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="badge bg-primary p-3">
                        <i class="bi bi-shield-lock fs-4"></i>
                        <div class="mt-2">Admin Mode</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <!-- User Stats -->
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total User</h6>
                            <h2 class="mb-0">{{ $userStats['total'] }}</h2>
                            <small>{{ $userStats['new_today'] }} baru hari ini</small>
                        </div>
                        <div>
                            <i class="bi bi-people fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">User Aktif</h6>
                            <h2 class="mb-0">{{ $userStats['active'] }}</h2>
                            <small>{{ $userStats['inactive'] }} non aktif</small>
                        </div>
                        <div>
                            <i class="bi bi-check-circle fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Domba</h6>
                            <h2 class="mb-0">{{ $dombaStats['total'] }}</h2>
                            <small>{{ $dombaStats['new_today'] }} baru hari ini</small>
                        </div>
                        <div>
                            <i class="bi bi-people fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Data Pengukuran</h6>
                            <h2 class="mb-0">{{ $rekamStats['total'] }}</h2>
                            <small>{{ number_format($rekamStats['average_weight'], 1) }} kg rata-rata</small>
                        </div>
                        <div>
                            <i class="bi bi-clipboard-data fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detailed Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart me-2"></i>Statistik User
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <div class="display-6 text-primary">{{ $userStats['admin'] }}</div>
                                <small class="text-muted">Admin</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <div class="display-6 text-info">{{ $userStats['peternak'] }}</div>
                                <small class="text-muted">Peternak</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="display-6 text-success">{{ $userStats['new_this_month'] }}</div>
                                <small class="text-muted">Baru Bulan Ini</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="display-6 text-warning">{{ $userStats['inactive'] }}</div>
                                <small class="text-muted">Non Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart me-2"></i>Statistik Domba
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <div class="display-6 text-primary">{{ $dombaStats['jantan'] }}</div>
                                <small class="text-muted">Jantan</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <div class="display-6 text-danger">{{ $dombaStats['betina'] }}</div>
                                <small class="text-muted">Betina</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="display-6 text-success">{{ $dombaStats['new_this_month'] }}</div>
                                <small class="text-muted">Baru Bulan Ini</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="display-6 text-warning">{{ $dombaStats['without_data'] }}</div>
                                <small class="text-muted">Belum Diukur</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions & Recent Users -->
    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Aksi Cepat Admin</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('admin.users.index') }}" 
                               class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-people fs-2 mb-2"></i>
                                <span>Manajemen User</span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.users.create') }}" 
                               class="btn btn-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-person-plus fs-2 mb-2"></i>
                                <span>Tambah User</span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('domba.index') }}" 
                               class="btn btn-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-list-ul fs-2 mb-2"></i>
                                <span>Kelola Domba</span>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('domba.laporan') }}" 
                               class="btn btn-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="bi bi-clipboard-data fs-2 mb-2"></i>
                                <span>Laporan Sistem</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Users -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">User Terbaru</h5>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($recentUsers->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentUsers as $user)
                            <a href="{{ route('admin.users.show', $user) }}" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $user->name }}</h6>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                                <div>
                                    @if($user->isAdmin())
                                        <span class="badge bg-primary">Admin</span>
                                    @else
                                        <span class="badge bg-info">Peternak</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-people display-6 text-muted"></i>
                            <p class="text-muted mt-2">Belum ada user</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- System Information -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-info-circle me-2"></i>Informasi Sistem
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="text-center">
                        <div class="display-6 text-primary">{{ $systemInfo['app_version'] }}</div>
                        <small class="text-muted">Versi Aplikasi</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="text-center">
                        <div class="display-6 text-info">{{ $systemInfo['laravel_version'] }}</div>
                        <small class="text-muted">Laravel Version</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="text-center">
                        <div class="display-6 text-success">{{ $systemInfo['php_version'] }}</div>
                        <small class="text-muted">PHP Version</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="text-center">
                        <div class="display-6 text-warning">
                            {{ $recentActivities['new_users_today'] + $recentActivities['new_domba_today'] + $recentActivities['new_rekam_today'] }}
                        </div>
                        <small class="text-muted">Aktivitas Hari Ini</small>
                    </div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar-check text-primary me-2"></i>
                        <div>
                            <small class="text-muted">Waktu Server</small>
                            <div>{{ $systemInfo['server_time'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-database text-success me-2"></i>
                        <div>
                            <small class="text-muted">Total Data</small>
                            <div>{{ $systemInfo['total_records'] }} records</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-shield-check text-warning me-2"></i>
                        <div>
                            <small class="text-muted">Status Sistem</small>
                            <div><span class="badge bg-success">Normal</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4361ee, #3a0ca3);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.list-group-item {
    border-color: #eef2f7;
    padding: 12px 0;
}

.list-group-item:first-child {
    padding-top: 0;
}

.list-group-item:last-child {
    padding-bottom: 0;
    border-bottom: none;
}
</style>
@endsection