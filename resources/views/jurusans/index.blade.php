@extends('layouts.app')
@section('title', 'Jurusan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Jurusan</h4>
    <a href="{{ route('jurusans.create') }}" class="btn btn-primary">+ Tambah Jurusan</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr><th>#</th><th>Kode</th><th>Nama Jurusan</th><th>Deskripsi</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($jurusans as $i => $j)
            <tr>
                <td>{{ $jurusans->firstItem() + $i }}</td>
                <td><span class="badge bg-primary">{{ $j->kode_jurusan }}</span></td>
                <td>{{ $j->nama_jurusan }}</td>
                <td>{{ Str::limit($j->deskripsi, 50) ?? '-' }}</td>
                <td>
                    <a href="{{ route('jurusans.edit', $j) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('jurusans.destroy', $j) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus jurusan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-3">Belum ada data jurusan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $jurusans->links() }}</div>
@endsection