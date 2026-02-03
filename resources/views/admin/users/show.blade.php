@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    <div class="d-flex align-items-center gap-2">
                        @if($user->isAdmin())
                            <span class="badge bg-primary">Admin</span>
                        @else
                            <span class="badge bg-info">Peternak</span>
                        @endif
                        
                        @if($user->isActive())
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-warning">Non Aktif</span>
                        @endif
                    </div>
                </div>
                <div class="btn-group">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- User Information -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i>Informasi User
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">ID User:</div>
                        <div class="col-md-8">{{ $user->id }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Nama Lengkap:</div>
                        <div class="col-md-8">{{ $user->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Email:</div>
                        <div class="col-md-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Role:</div>
                        <div class="col-md-8">
                            @if($user->isAdmin())
                                <span class="badge bg-primary">Administrator</span>
                            @else
                                <span class="badge bg-info">Peternak</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Status:</div>
                        <div class="col-md-8">
                            @if($user->isActive())
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-warning">Non Aktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Telepon:</div>
                        <div class="col-md-8">{{ $user->phone ?: '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-medium">Alamat:</div>
                        <div class="col-md-8">{{ $user->address ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Account Information -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>Informasi Akun
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-5 fw-medium">Tanggal Daftar:</div>
                        <div class="col-md-7">{{ $user->created_at->format('d F Y H:i') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-5 fw-medium">Terakhir Login:</div>
                        <div class="col-md-7">
                            @if($user->last_login_at)
                                {{ \Carbon\Carbon::parse($user->last_login_at)->format('d F Y H:i') }}
                            @else
                                <span class="text-muted">Belum pernah login</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-5 fw-medium">Email Terverifikasi:</div>
                        <div class="col-md-7">
                            @if($user->email_verified_at)
                                <span class="badge bg-success">Ya</span>
                                ({{ $user->email_verified_at->format('d/m/Y') }})
                            @else
                                <span class="badge bg-warning">Belum</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-5 fw-medium">Terakhir Update:</div>
                        <div class="col-md-7">{{ $user->updated_at->format('d F Y H:i') }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning w-100">
                                <i class="bi bi-pencil me-2"></i>Edit User
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="mailto:{{ $user->email }}" class="btn btn-info w-100">
                                <i class="bi bi-envelope me-2"></i>Kirim Email
                            </a>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('admin.users.update-password', $user) }}" method="POST" 
                                  onsubmit="return confirm('Reset password user ini?')">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="password" value="password123">
                                <input type="hidden" name="password_confirmation" value="password123">
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-key me-2"></i>Reset Password
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                  onsubmit="return confirm('Hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-trash me-2"></i>Hapus User
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection