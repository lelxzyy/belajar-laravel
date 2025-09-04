<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SiswaController extends Controller
{
    // Tampilkan semua siswa
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswas.index', compact('siswas'));
    }

    // Form tambah siswa
    public function create()
    {
        return view('siswas.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:50|unique:siswas,nis',
            'gender' => 'required',
            'email' => 'nullable|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // upload foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/siswas'), $filename);
            $data['foto'] = 'uploads/siswas/' . $filename;
        }

        Siswa::create($data);

        return redirect()->route('siswas.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    // Tampilkan detail siswa
    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswas.show', compact('siswa'));
    }

    // Form edit siswa
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswas.edit', compact('siswa'));
    }

    // Update data siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:50|unique:siswas,nis,' . $siswa->id,
            'gender' => 'required',
            'email' => 'nullable|email',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // jika ada foto baru, hapus foto lama
        if ($request->hasFile('foto')) {
            if ($siswa->foto && File::exists(public_path($siswa->foto))) {
                File::delete(public_path($siswa->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/siswas'), $filename);
            $data['foto'] = 'uploads/siswas/' . $filename;
        }

        $siswa->update($data);

        return redirect()->route('siswas.index')->with('success', 'Siswa berhasil diupdate');
    }

    // Hapus siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        if ($siswa->foto && File::exists(public_path($siswa->foto))) {
            File::delete(public_path($siswa->foto));
        }

        $siswa->delete();

        return redirect()->route('siswas.index')->with('success', 'Siswa berhasil dihapus');
    }
}
