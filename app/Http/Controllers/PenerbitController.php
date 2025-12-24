<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    // Menampilkan daftar penerbit
    public function penerbit()
    {
        // Ambil kode penerbit terakhir dari database
        $latestUser = Penerbit::select('kode_penerbit')->orderBy('kode_penerbit', 'desc')->first();

        if ($latestUser) {
            $kodeTerakhir = $latestUser->kode_penerbit;
            $urutan = (int) substr($kodeTerakhir, 2, 3); // Mengambil 3 digit terakhir
        } else {
            $urutan = 0; // Jika tidak ada data sebelumnya, mulai dari 0
        }

        // Increment nomor urut
        $urutan++;
        $huruf = "P";
        $kodePenerbit = $huruf . sprintf("%03s", $urutan);

        $penerbits = Penerbit::all();
        return view('admin.penerbit.index', compact('penerbits','kodePenerbit'));
    }

    // Menyimpan data penerbit baru
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'nama_penerbit' => 'required',
            'verif_penerbit' => 'required|boolean',
        ]);

        // Menghitung kode_penerbit otomatis dengan format APxxx
        $lastUser = Penerbit::latest('id_penerbit')->first(); // Mendapatkan user terakhir
        $newCode = 'P' . str_pad(($lastUser ? (intval(substr($lastUser->kode_penerbit, 2)) + 1) : 1), 3, '0', STR_PAD_LEFT);

        // Menyimpan data penerbit ke database
        Penerbit::create([
            'kode_penerbit' => $newCode,  // Kode member otomatis
            'nama_penerbit' => $request->nama_penerbit,
            'verif_penerbit' => $request->verif_penerbit,
        ]);

        return redirect()->route('admin.penerbit')->with('success', 'Penerbit berhasil ditambahkan');
    }

    // Memperbarui data penerbit
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_penerbit' => 'required|unique:penerbit,kode_penerbit,' . $id . ',id_penerbit',
            'nama_penerbit' => 'required',
            'verif_penerbit' => 'required|boolean',
        ]);

        $penerbit = Penerbit::findOrFail($id);
        $penerbit->update($request->all());

        return redirect()->route('admin.penerbit')->with('success', 'Penerbit berhasil diperbarui');
    }

    // Menghapus penerbit
    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        $penerbit->delete();

        return redirect()->route('admin.penerbit')->with('success', 'Penerbit berhasil dihapus');
    }
}

