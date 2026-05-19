@extends('layouts.app')
@section('title', 'Edit Jurusan')
@section('content')
<h4 class="fw-bold mb-4">Edit Jurusan</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('jurusans.update', $jurusan) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Jurusan</label>
            <input type="text" name="nama_jurusan"
                   class="form-control @error('nama_jurusan') is-invalid @enderror"
                   value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required>
            @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Kode Jurusan</label>
            <input type="text" name="kode_jurusan"
                   class="form-control @error('kode_jurusan') is-invalid @enderror"
                   value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}" required>
            @error('kode_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
        </div>
        <a href="{{ route('jurusans.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection