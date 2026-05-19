@extends('layouts.app')
@section('title', 'Edit Nilai')
@section('content')
<h4 class="fw-bold mb-4">Edit Nilai Siswa</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('nilai-siswas.update', $nilaiSiswa) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Siswa</label>
            <select name="siswa_id" class="form-select" required>
                @foreach($siswas as $s)
                    <option value="{{ $s->id }}"
                        {{ old('siswa_id', $nilaiSiswa->siswa_id) == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_siswa }} ({{ $s->nis }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Guru</label>
            <select name="guru_id" class="form-select" required>
                @foreach($gurus as $g)
                    <option value="{{ $g->id }}"
                        {{ old('guru_id', $nilaiSiswa->guru_id) == $g->id ? 'selected' : '' }}>
                        {{ $g->nama_guru }} — {{ $g->mata_pelajaran }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Mata Pelajaran</label>
            <input type="text" name="mata_pelajaran" class="form-control"
                   value="{{ old('mata_pelajaran', $nilaiSiswa->mata_pelajaran) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nilai (0 - 100)</label>
            <input type="number" name="nilai" class="form-control"
                   value="{{ old('nilai', $nilaiSiswa->nilai) }}" min="0" max="100" step="0.01" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Semester</label>
            <select name="semester" class="form-select" required>
                <option value="1" {{ old('semester', $nilaiSiswa->semester) == '1' ? 'selected' : '' }}>Semester 1</option>
                <option value="2" {{ old('semester', $nilaiSiswa->semester) == '2' ? 'selected' : '' }}>Semester 2</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tahun Ajaran</label>
            <input type="number" name="tahun_ajaran" class="form-control"
                   value="{{ old('tahun_ajaran', $nilaiSiswa->tahun_ajaran) }}" required>
        </div>
        <a href="{{ route('nilai-siswas.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection