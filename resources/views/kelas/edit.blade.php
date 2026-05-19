@extends('layouts.app')
@section('title', 'Edit Kelas')
@section('content')
<h4 class="fw-bold mb-4">Edit Kelas</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('kelas.update', $kela) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="jurusan_id" class="form-select" required>
                @foreach($jurusans as $j)
                    <option value="{{ $j->id }}"
                        {{ old('jurusan_id', $kela->jurusan_id) == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control"
                   value="{{ old('nama_kelas', $kela->nama_kelas) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tingkat</label>
            <select name="tingkat" class="form-select" required>
                @foreach(['X','XI','XII'] as $t)
                    <option value="{{ $t }}"
                        {{ old('tingkat', $kela->tingkat) == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control"
                   value="{{ old('kapasitas', $kela->kapasitas) }}" min="1" max="50" required>
        </div>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection