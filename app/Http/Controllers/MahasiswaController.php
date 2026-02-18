<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Matakuliah; // Pastikan ini diimpor
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index() {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function store(Request $request) {
        $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'jurusan' => 'required',
        ]);

        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambah!');
    }

    public function edit(Mahasiswa $mahasiswa) {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa) {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,'.$mahasiswa->id,
            'nama' => 'required',
            'jurusan' => 'required',
        ]);

        $mahasiswa->update($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diubah!');
    }

    public function destroy(Mahasiswa $mahasiswa) {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!');
    }

    // --- Fungsi Baru yang Ditambahkan ---

    public function show(Mahasiswa $mahasiswa) {
        $matakuliah = Matakuliah::all(); // Untuk pilihan di dropdown
        // Mengambil data mahasiswa beserta matakuliah yang sudah diambil
        $mahasiswa->load('matakuliah'); 
        
        return view('mahasiswa.krs', compact('mahasiswa', 'matakuliah'));
    }

    public function hapusMK(Mahasiswa $mahasiswa, $matakuliah_id) {
    // detach() akan menghapus baris di tabel pivot mahasiswa_matakuliah
    $mahasiswa->matakuliah()->detach($matakuliah_id);
    return redirect()->back()->with('success', 'Matakuliah berhasil dibatalkan!');
}

    public function pilihMatakuliah(Request $request, Mahasiswa $mahasiswa) {
        $request->validate([
            'matakuliah_id' => 'required|exists:matakuliahs,id'
        ]);

        // Fungsi attach() menghubungkan id mahasiswa dengan id matakuliah di tabel pivot
        $mahasiswa->matakuliah()->attach($request->matakuliah_id);
        
        return redirect()->back()->with('success', 'Matakuliah berhasil diambil!');
    }
}