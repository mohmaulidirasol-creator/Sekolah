@extends('layouts.app')
@section('title', 'Tambah Kelas')
@section('content')
<h4 class="fw-bold mb-4">Tambah Kelas</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('kelas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="jurusan_id" class="form-select @error('jurusan_id') is-invalid @enderror" required>
                <option value="">-- Pilih Jurusan --</option>
                @foreach($jurusans as $j)
                    <option value="{{ $j->id }}" {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jurusan }}
                    </option>
                @endforeach
            </select>
            @error('jurusan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Kelas</label>
            <input type="text" name="nama_kelas"
                   class="form-control @error('nama_kelas') is-invalid @enderror"
                   value="{{ old('nama_kelas') }}" placeholder="cth: X RPL 1" required>
            @error('nama_kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Tingkat</label>
            <select name="tingkat" class="form-select @error('tingkat') is-invalid @enderror" required>
                <option value="">-- Pilih Tingkat --</option>
                @foreach(['X','XI','XII'] as $t)
                    <option value="{{ $t }}" {{ old('tingkat') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Kapasitas</label>
            <input type="number" name="kapasitas"
                   class="form-control" value="{{ old('kapasitas', 30) }}" min="1" max="50" required>
        </div>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection