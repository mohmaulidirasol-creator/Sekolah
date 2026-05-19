@extends('layouts.app')
@section('title', 'Kelas')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Kelas</h4>
    <a href="{{ route('kelas.create') }}" class="btn btn-primary">+ Tambah Kelas</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr><th>#</th><th>Nama Kelas</th><th>Tingkat</th><th>Jurusan</th><th>Kapasitas</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($kelas as $i => $k)
            <tr>
                <td>{{ $kelas->firstItem() + $i }}</td>
                <td>{{ $k->nama_kelas }}</td>
                <td><span class="badge bg-info text-dark">{{ $k->tingkat }}</span></td>
                <td>{{ $k->jurusan->nama_jurusan }}</td>
                <td>{{ $k->kapasitas }} siswa</td>
                <td>
                    <a href="{{ route('kelas.edit', $k) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('kelas.destroy', $k) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus kelas ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-3">Belum ada data kelas.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $kelas->links() }}</div>
@endsection