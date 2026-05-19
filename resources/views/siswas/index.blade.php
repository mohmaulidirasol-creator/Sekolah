@extends('layouts.app')
@section('title', 'Siswa')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Siswa</h4>
    <a href="{{ route('siswas.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr><th>#</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>JK</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($siswas as $i => $s)
            <tr>
                <td>{{ $siswas->firstItem() + $i }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama_siswa }}</td>
                <td>{{ $s->kelas->nama_kelas }} — {{ $s->kelas->jurusan->nama_jurusan }}</td>
                <td>{{ $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>
                    <a href="{{ route('siswas.show', $s) }}" class="btn btn-sm btn-info text-white">Detail</a>
                    <a href="{{ route('siswas.edit', $s) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('siswas.destroy', $s) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus siswa ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-3">Belum ada data siswa.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $siswas->links() }}</div>
@endsection