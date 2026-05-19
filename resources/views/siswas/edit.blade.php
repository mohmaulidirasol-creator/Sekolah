@extends('layouts.app')
@section('title', 'Edit Siswa')
@section('content')
<h4 class="fw-bold mb-4">Edit Siswa</h4>
<div class="card border-0 shadow-sm p-4" style="max-width:540px">
    <form action="{{ route('siswas.update', $siswa) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="kelas_id" class="form-select" required>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}"
                        {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }} ({{ $k->jurusan->nama_jurusan }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama_siswa" class="form-control"
                   value="{{ old('nama_siswa', $siswa->nama_siswa) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control"
                   value="{{ old('nis', $siswa->nis) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select" required>
                <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control"
                   value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $siswa->alamat) }}</textarea>
        </div>
        <a href="{{ route('siswas.index') }}" class="btn btn-secondary">Batal</a>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection