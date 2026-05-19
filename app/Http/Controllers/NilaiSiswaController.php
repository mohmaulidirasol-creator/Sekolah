<?php
namespace App\Http\Controllers;

use App\Models\NilaiSiswa;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;

class NilaiSiswaController extends Controller
{
    public function index()
    {
        $nilais = NilaiSiswa::with('siswa', 'guru')->latest()->paginate(10);
        return view('nilai_siswas.index', compact('nilais'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $gurus  = Guru::all();
        return view('nilai_siswas.create', compact('siswas', 'gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'       => 'required|exists:siswas,id',
            'guru_id'        => 'required|exists:gurus,id',
            'mata_pelajaran' => 'required|string|max:100',
            'nilai'          => 'required|numeric|min:0|max:100',
            'semester'       => 'required|in:1,2',
            'tahun_ajaran'   => 'required|digits:4',
        ]);

        NilaiSiswa::create($request->all());

        return redirect()->route('nilai-siswas.index')
            ->with('success', 'Nilai berhasil ditambahkan!');
    }

    public function edit(NilaiSiswa $nilaiSiswa)
    {
        $siswas = Siswa::all();
        $gurus  = Guru::all();
        return view('nilai_siswas.edit', compact('nilaiSiswa', 'siswas', 'gurus'));
    }

    public function update(Request $request, NilaiSiswa $nilaiSiswa)
    {
        $request->validate([
            'siswa_id'       => 'required|exists:siswas,id',
            'guru_id'        => 'required|exists:gurus,id',
            'mata_pelajaran' => 'required|string|max:100',
            'nilai'          => 'required|numeric|min:0|max:100',
            'semester'       => 'required|in:1,2',
            'tahun_ajaran'   => 'required|digits:4',
        ]);

        $nilaiSiswa->update($request->all());

        return redirect()->route('nilai-siswas.index')
            ->with('success', 'Nilai berhasil diperbarui!');
    }

    public function destroy(NilaiSiswa $nilaiSiswa)
    {
        $nilaiSiswa->delete();
        return redirect()->route('nilai-siswas.index')
            ->with('success', 'Nilai berhasil dihapus!');
    }
}