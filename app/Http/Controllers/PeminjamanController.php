<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function peminjaman()
    {
        $users = User::where('role', 'customer')->get();
        $bukus = Buku::all();

        $peminjaman = Peminjaman::with(['user', 'buku'])->get();
        return view('admin.peminjaman.index', compact('peminjaman', 'users', 'bukus'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
            'id_buku' => 'required|exists:buku,id_buku',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date',
        ]);

        // Membuat status Buku baru dengan role "Belum Dikembalikan"
        Peminjaman::create([
            'user_id' => $request->user_id,
            'id_buku' => $request->id_buku,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status_buku' => 'Belum Dikembalikan', // Set otomatis sebagai customer
        ]);

        return redirect()->route('admin.peminjaman')->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        // Memastikan objek peminjaman ditemukan
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'id_buku' => 'required|exists:buku,id_buku',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date',
            'status_buku' => 'nullable|string',
        ]);

        $peminjaman->update($request->all());

        return redirect()->route('admin.peminjaman')->with('success', 'Data peminjaman berhasil diupdate.');
    }

    public function pengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status_buku = 'Sudah Dikembalikan';
        $peminjaman->save();

        return redirect()->back()->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
