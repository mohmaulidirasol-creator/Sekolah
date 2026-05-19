@extends('layouts.app')
@section('title', 'Nilai Siswa')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold">Data Nilai Siswa</h4>
    <a href="{{ route('nilai-siswas.create') }}" class="btn btn-primary">+ Tambah Nilai</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-primary">
            <tr><th>#</th><th>Siswa</th><th>Mata Pelajaran</th><th>Guru</th><th>Nilai</th><th>Semester</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($nilais as $i => $n)
            <tr>
                <td>{{ $nilais->firstItem() + $i }}</td>
                <td>{{ $n->siswa->nama_siswa }}</td>
                <td>{{ $n->mata_pelajaran }}</td>
                <td>{{ $n->guru->nama_guru }}</td>
                <td>
                    <span class="badge {{ $n->nilai >= 75 ? 'bg-success' : 'bg-danger' }}">
                        {{ $n->nilai }}
                    </span>
                </td>
                <td>Sem {{ $n->semester }} / {{ $n->tahun_ajaran }}</td>
                <td>
                    <a href="{{ route('nilai-siswas.edit', $n) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('nilai-siswas.destroy', $n) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus nilai ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center py-3">Belum ada data nilai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $nilais->links() }}</div>
@endsection