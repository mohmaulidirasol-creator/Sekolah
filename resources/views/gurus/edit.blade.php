@extends('layouts.app')
@section('title', 'Edit Guru')
@section('content')
<h4 class="fw-bold mb-4">Edit Guru</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('gurus.update', $guru) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text" name="nama_guru" class="form-control"
                   value="{{ old('nama_guru', $guru->nama_guru) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control"
                   value="{{ old('nip', $guru->nip) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" class="form-control"
                   value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="{{ old('no_hp', $guru->no_hp) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $guru->alamat) }}</textarea>
        </div>
        <a href="{{ route('gurus.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection