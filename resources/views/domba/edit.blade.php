@extends('layouts.app')

@section('title', 'Edit Data Domba')

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">Edit Data Domba</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('domba.update', $domba) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_domba" class="form-label">ID-Domba *</label>
                    <input type="text" class="form-control" id="nama_domba" name="nama_domba" 
                           value="{{ old('nama_domba', $domba->nama_domba) }}" required>
                    @error('nama_domba')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin *</label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="jantan" {{ old('jenis_kelamin', $domba->jenis_kelamin) == 'jantan' ? 'selected' : '' }}>Jantan</option>
                        <option value="betina" {{ old('jenis_kelamin', $domba->jenis_kelamin) == 'betina' ? 'selected' : '' }}>Betina</option>
                    </select>
                    @error('jenis_kelamin')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                           value="{{ old('tanggal_lahir', $domba->tanggal_lahir ? $domba->tanggal_lahir->format('Y-m-d') : '') }}">
                    @error('tanggal_lahir')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="induk" class="form-label">Indukan</label>
                    <input type="text" class="form-control" id="induk" name="induk" 
                           value="{{ old('induk', $domba->induk) }}">
                    @error('induk')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mb-3">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea class="form-control" id="catatan" name="catatan" 
                              rows="3">{{ old('catatan', $domba->catatan) }}</textarea>
                    @error('catatan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('domba.show', $domba) }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection