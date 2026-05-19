@extends('layouts.app')
@section('title', 'Guru')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Guru</h4>
    <a href="{{ route('gurus.create') }}" class="btn btn-primary">+ Tambah Guru</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr><th>#</th><th>NIP</th><th>Nama Guru</th><th>Mata Pelajaran</th><th>No. HP</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($gurus as $i => $g)
            <tr>
                <td>{{ $gurus->firstItem() + $i }}</td>
                <td>{{ $g->nip }}</td>
                <td>{{ $g->nama_guru }}</td>
                <td>{{ $g->mata_pelajaran }}</td>
                <td>{{ $g->no_hp ?? '-' }}</td>
                <td>
                    <a href="{{ route('gurus.edit', $g) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('gurus.destroy', $g) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus guru ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-3">Belum ada data guru.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $gurus->links() }}</div>
@endsection