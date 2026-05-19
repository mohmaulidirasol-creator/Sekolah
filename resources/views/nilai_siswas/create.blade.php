@extends('layouts.app')
@section('title', 'Tambah Nilai')
@section('content')
<h4 class="fw-bold mb-4">Tambah Nilai Siswa</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('nilai-siswas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Siswa</label>
            <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $s)
                    <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_siswa }} ({{ $s->nis }})
                    </option>
                @endforeach
            </select>
            @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Guru</label>
            <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                <option value="">-- Pilih Guru --</option>
                @foreach($gurus as $g)
                    <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>
                        {{ $g->nama_guru }} — {{ $g->mata_pelajaran }}
                    </option>
                @endforeach
            </select>
            @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran"
                   class="form-control @error('mata_pelajaran') is-invalid @enderror"
                   value="{{ old('mata_pelajaran') }}" required>
            @error('mata_pelajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Nilai (0 - 100)</label>
            <input type="number" name="nilai"
                   class="form-control @error('nilai') is-invalid @enderror"
                   value="{{ old('nilai') }}" min="0" max="100" step="0.01" required>
            @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Semester</label>
            <select name="semester" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
                <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tahun Ajaran</label>
            <input type="number" name="tahun_ajaran" class="form-control"
                   value="{{ old('tahun_ajaran', date('Y')) }}" min="2000" max="2099" required>
        </div>
        <a href="{{ route('nilai-siswas.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection