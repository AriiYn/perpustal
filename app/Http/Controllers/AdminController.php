<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Index - Menampilkan semua anggota dengan role 'customer'
    public function administrator()
    {
        $admins = User::where('role', 'admin')->get();
        return view('admin.administrator.index', compact('admins'));
    }
  
    // Store - Simpan member baru
    public function store(Request $request)
    {
        // Validasi inputan dari user
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string',
        ]);

        // Membuat pengguna baru dengan role "customer"
        User::create([
            'kode_member' => null,
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'admin', // Set otomatis sebagai customer
            'nik' => null,
            'alamat' => null,
            'no_tlp' => null,
            'jenis_kelamin' => null,
            'terakhir_login' => null, // Set terakhir_login ke null untuk customer
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('admin.administrator')->with('success', 'Data member berhasil dibuat.');
    }

    // Update - Simpan perubahan data member
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required',
            'role' => 'required',
        ]);

        $administrator = User::findOrFail($id);

        // Jika password diisi, update password dengan hash baru
        if ($request->filled('password')) {
            $administrator->password = bcrypt($request->password);
        }

        $administrator->update($request->only([
            'name',
            'username',
            'role',
        ]));

        return redirect()->route('admin.administrator')->with('success', 'Data berhasil diperbarui');
    }  

    // Destroy - Hapus administrator
    public function destroy($id)
    {
        $administrator = User::where('role', 'admin')->findOrFail($id);
        $administrator->delete();

        return redirect()->route('admin.administrator')->with('success', 'Admin berhasil dihapus.');
    }
}
