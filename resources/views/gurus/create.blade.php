@extends('layouts.app')
@section('title', 'Tambah Guru')
@section('content')
<h4 class="fw-bold mb-4">Tambah Guru</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('gurus.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text" name="nama_guru"
                   class="form-control @error('nama_guru') is-invalid @enderror"
                   value="{{ old('nama_guru') }}" required>
            @error('nama_guru')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip"
                   class="form-control @error('nip') is-invalid @enderror"
                   value="{{ old('nip') }}" required>
            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran"
                   class="form-control @error('mata_pelajaran') is-invalid @enderror"
                   value="{{ old('mata_pelajaran') }}" required>
            @error('mata_pelajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
        </div>
        <a href="{{ route('gurus.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection