@extends('layouts.app')
@section('title', 'Detail Siswa')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Detail Siswa</h4>
    <a href="{{ route('siswas.index') }}" class="btn btn-secondary">Kembali</a>
</div>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th width="160">Nama Siswa</th><td>{{ $siswa->nama_siswa }}</td></tr>
            <tr><th>NIS</th><td>{{ $siswa->nis }}</td></tr>
            <tr><th>Kelas</th><td>{{ $siswa->kelas->nama_kelas }}</td></tr>
            <tr><th>Jurusan</th><td>{{ $siswa->kelas->jurusan->nama_jurusan }}</td></tr>
            <tr><th>Jenis Kelamin</th><td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><th>Tanggal Lahir</th><td>{{ $siswa->tanggal_lahir ?? '-' }}</td></tr>
            <tr><th>Alamat</th><td>{{ $siswa->alamat ?? '-' }}</td></tr>
        </table>
    </div>
</div>

<h5 class="fw-bold mb-3">Riwayat Nilai</h5>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr><th>Mata Pelajaran</th><th>Guru</th><th>Nilai</th><th>Semester</th><th>Tahun</th></tr>
        </thead>
        <tbody>
        @forelse($siswa->nilaiSiswa as $nilai)
            <tr>
                <td>{{ $nilai->mata_pelajaran }}</td>
                <td>{{ $nilai->guru->nama_guru }}</td>
                <td>
                    <span class="badge {{ $nilai->nilai >= 75 ? 'bg-success' : 'bg-danger' }}">
                        {{ $nilai->nilai }}
                    </span>
                </td>
                <td>Semester {{ $nilai->semester }}</td>
                <td>{{ $nilai->tahun_ajaran }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Belum ada nilai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection