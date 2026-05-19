<?php
namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::latest()->paginate(10);
        return view('gurus.index', compact('gurus'));
    }

    public function create()
    {
        return view('gurus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_guru'      => 'required|string|max:100',
            'nip'            => 'required|string|max:30|unique:gurus,nip',
            'mata_pelajaran' => 'required|string|max:100',
            'no_hp'          => 'nullable|string|max:20',
            'alamat'         => 'nullable|string',
        ]);

        Guru::create($request->all());

        return redirect()->route('gurus.index')
            ->with('success', 'Guru berhasil ditambahkan!');
    }

    public function edit(Guru $guru)
    {
        return view('gurus.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama_guru'      => 'required|string|max:100',
            'nip'            => 'required|string|max:30|unique:gurus,nip,' . $guru->id,
            'mata_pelajaran' => 'required|string|max:100',
            'no_hp'          => 'nullable|string|max:20',
            'alamat'         => 'nullable|string',
        ]);

        $guru->update($request->all());

        return redirect()->route('gurus.index')
            ->with('success', 'Guru berhasil diperbarui!');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        return redirect()->route('gurus.index')
            ->with('success', 'Guru berhasil dihapus!');
    }
}