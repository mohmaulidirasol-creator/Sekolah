<?php
namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('kelas.jurusan')->latest()->paginate(10);
        return view('siswas.index', compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::with('jurusan')->get();
        return view('siswas.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'nama_siswa'    => 'required|string|max:100',
            'nis'           => 'required|string|max:20|unique:siswas,nis',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswas.index')
            ->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('kelas.jurusan', 'nilaiSiswa.guru');
        return view('siswas.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::with('jurusan')->get();
        return view('siswas.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'nama_siswa'    => 'required|string|max:100',
            'nis'           => 'required|string|max:20|unique:siswas,nis,' . $siswa->id,
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat'        => 'nullable|string',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswas.index')
            ->with('success', 'Siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswas.index')
            ->with('success', 'Siswa berhasil dihapus!');
    }
}