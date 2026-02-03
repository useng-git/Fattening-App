@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="fade-in">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Manajemen User</h4>
                    <p class="text-muted mb-0">Kelola user dan akses sistem</p>
                </div>
                <div>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah User
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-2 col-6">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total User</h6>
                    <h3 class="mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h6>Aktif</h6>
                    <h3 class="mb-0">{{ $stats['active'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h6>Non Aktif</h6>
                    <h3 class="mb-0">{{ $stats['inactive'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h6>Admin</h6>
                    <h3 class="mb-0">{{ $stats['admin'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h6>Peternak</h6>
                    <h3 class="mb-0">{{ $stats['peternak'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <input type="text" class="form-control" name="search" 
                               placeholder="Cari nama, email, atau telepon..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <select class="form-select" name="role">
                            <option value="">Semua Role</option>
                            <option value="admin" {{ $role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="peternak" {{ $role == 'peternak' ? 'selected' : '' }}>Peternak</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <select class="form-select" name="status">
                            <option value="">Semua Status</option>
                            <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Non Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-1">{{ $user->name }}</h6>
                                            <small class="text-muted">Bergabung: {{ $user->created_at->format('d/m/Y') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->isAdmin())
                                        <span class="badge bg-primary">Admin</span>
                                    @else
                                        <span class="badge bg-info">Peternak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->isActive())
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-warning">Non Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $user->email }}</small>
                                </td>
                                <td>
                                    {{ $user->phone ?: '-' }}
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.users.show', $user) }}" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                title="Hapus"
                                                onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $user->id }}" 
                                          action="{{ route('admin.users.destroy', $user) }}" 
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
                @if($users->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }}
                    </div>
                    <nav>
                        {{ $users->appends(request()->query())->links() }}
                    </nav>
                </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h4 class="mt-4">Belum ada user</h4>
                    <p class="text-muted">Tambahkan user pertama Anda</p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i>Tambah User Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Deleted Users Link -->
    @if(\App\Models\User::onlyTrashed()->count() > 0)
    <div class="text-center mt-4">
        <a href="{{ route('admin.users.trashed') }}" class="text-decoration-none">
            <i class="bi bi-trash me-2"></i>
            Lihat {{ \App\Models\User::onlyTrashed()->count() }} user yang dihapus
        </a>
    </div>
    @endif
</div>

@push('scripts')
<script>
function confirmDelete(id, name) {
    if (confirm(`Apakah Anda yakin ingin menghapus user "${name}"?`)) {
        document.getElementById(`delete-form-${id}`).submit();
    }
}
</script>
@endpush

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
</style>
@endsection