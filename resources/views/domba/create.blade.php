@extends('layouts.app')

@section('title', 'Tambah Domba Baru')

@section('content')
<div class="fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle text-primary me-2"></i>
                        Data Domba Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('domba.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_domba" class="form-label">
                                    <i class="bi bi-tag me-1"></i> ID-Domba <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nama_domba') is-invalid @enderror" 
                                       id="nama_domba" name="nama_domba" 
                                       value="{{ old('nama_domba') }}" required 
                                       placeholder="Contoh: 26001/G001">
                                @error('nama_domba')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label">
                                    <i class="bi bi-gender-ambiguous me-1"></i> Jenis Kelamin <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                        id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="jantan" {{ old('jenis_kelamin') == 'jantan' ? 'selected' : '' }}>
                                        Jantan
                                    </option>
                                    <option value="betina" {{ old('jenis_kelamin') == 'betina' ? 'selected' : '' }}>
                                        Betina
                                    </option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_lahir" class="form-label">
                                    <i class="bi bi-calendar me-1"></i> Tanggal Lahir
                                </label>
                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                       id="tanggal_lahir" name="tanggal_lahir" 
                                       value="{{ old('tanggal_lahir') }}">
                                @error('tanggal_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="induk" class="form-label">
                                    <i class="bi bi-mother me-1"></i> Indukan
                                </label>
                                <input type="text" class="form-control @error('induk') is-invalid @enderror" 
                                       id="induk" name="induk" 
                                       value="{{ old('induk') }}" placeholder="id/jenis indukan">
                                @error('induk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-4">
                                <label for="catatan" class="form-label">
                                    <i class="bi bi-card-text me-1"></i> Catatan
                                </label>
                                <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                          id="catatan" name="catatan" rows="4" 
                                          placeholder="Catatan tambahan tentang domba ini">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('domba.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Simpan Domba
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Quick Tips -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="mb-3">
                        <i class="bi bi-lightbulb text-warning me-2"></i>Tips Penambahan Domba
                    </h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0">
                            <small class="text-muted">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Beri ID/Nomor yang berurutan dan konsisten
                            </small>
                        </li>
                        <li class="list-group-item px-0">
                            <small class="text-muted">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Catat tanggal lahir untuk tracking pertumbuhan yang akurat
                            </small>
                        </li>
                        <li class="list-group-item px-0">
                            <small class="text-muted">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Isi informasi induk untuk tracking keturunan
                            </small>
                        </li>
                        <li class="list-group-item px-0">
                            <small class="text-muted">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                Tambahkan catatan khusus jika domba memiliki kondisi tertentu
                            </small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-label {
    font-weight: 500;
    color: #495057;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    padding: 10px 15px;
}

.form-control:focus, .form-select:focus {
    border-color: #4361ee;
    box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
}

.list-group-item {
    border: none;
    padding: 8px 0;
}
</style>
@endsection