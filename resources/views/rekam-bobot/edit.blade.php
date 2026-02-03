@extends('layouts.app')

@section('title', 'Edit Rekam Bobot')

@section('content')
<div class="card">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0">Edit Rekam Bobot - {{ $domba->nama_domba }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('rekam-bobot.update', [$domba, $rekamBobot]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="bobot" class="form-label">Bobot (kg) *</label>
                    <input type="number" step="0.01" class="form-control" id="bobot" name="bobot" 
                           value="{{ old('bobot', $rekamBobot->bobot) }}" required min="0" max="500">
                    @error('bobot')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_ukur" class="form-label">Tanggal Ukur *</label>
                    <input type="date" class="form-control" id="tanggal_ukur" name="tanggal_ukur" 
                           value="{{ old('tanggal_ukur', $rekamBobot->tanggal_ukur->format('Y-m-d')) }}" required>
                    @error('tanggal_ukur')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label for="kondisi_kesehatan" class="form-label">Kondisi Kesehatan</label>
                    <textarea class="form-control" id="kondisi_kesehatan" name="kondisi_kesehatan" 
                              rows="2">{{ old('kondisi_kesehatan', $rekamBobot->kondisi_kesehatan) }}</textarea>
                    @error('kondisi_kesehatan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label for="pemberian_pakan" class="form-label">Pemberian Pakan</label>
                    <input type="text" class="form-control" id="pemberian_pakan" name="pemberian_pakan" 
                           value="{{ old('pemberian_pakan', $rekamBobot->pemberian_pakan) }}">
                    @error('pemberian_pakan')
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