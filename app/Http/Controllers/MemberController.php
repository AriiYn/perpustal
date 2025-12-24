<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    // Index - Menampilkan semua anggota dengan role 'customer'
    public function member()
    {
        // Ambil kode anggota terakhir dari database
        $latestUser = User::select('kode_member')->orderBy('kode_member', 'desc')->first();

        if ($latestUser) {
            $kodeTerakhir = $latestUser->kode_member;
            $urutan = (int) substr($kodeTerakhir, 2, 3); // Mengambil 3 digit terakhir
        } else {
            $urutan = 0; // Jika tidak ada data sebelumnya, mulai dari 0
        }

        // Increment nomor urut
        $urutan++;
        $huruf = "AP";
        $kodeAnggota = $huruf . sprintf("%03s", $urutan);

        $member = User::where('role', 'customer')->get();
        return view('admin.member.index', compact('member','kodeAnggota'));
    }

    // Store - Simpan member baru
    public function store(Request $request)
    {
        // Validasi inputan dari user
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string',
            'nik' => 'required|min:16|unique:users',
            'alamat' => 'required',
            'no_tlp' => 'required',
            'jenis_kelamin' => 'required',
        ]);

        // Menghitung kode_member otomatis dengan format APxxx
        $lastUser = User::latest('id')->first(); // Mendapatkan user terakhir
        $newCode = 'AP' . str_pad(($lastUser ? (intval(substr($lastUser->kode_member, 2)) + 1) : 1), 3, '0', STR_PAD_LEFT);

        // Membuat pengguna baru dengan role "customer"
        User::create([
            'kode_member' => $newCode,  // Kode member otomatis
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'customer', // Set otomatis sebagai customer
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'no_tlp' => $request->no_tlp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'terakhir_login' => null, // Set terakhir_login ke null untuk customer
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('admin.member')->with('success', 'Data member berhasil dibuat.');
    }

    // Update - Simpan perubahan data member
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_member' => 'required',
            'name' => 'required',
            'username' => 'required',
            'role' => 'required',
            'nik' => 'required',
            'alamat' => 'required',
            'no_tlp' => 'required',
            'jenis_kelamin' => 'required'
        ]);

        $user = User::findOrFail($id);

        // Jika password diisi, update password dengan hash baru
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->update($request->only([
            'kode_member',
            'name',
            'username',
            'role',
            'nik',
            'alamat',
            'no_tlp',
            'jenis_kelamin'
        ]));

        return redirect()->route('admin.member')->with('success', 'Data berhasil diperbarui');
    }  

    // Destroy - Hapus member
    public function destroy($id)
    {
        $member = User::where('role', 'customer')->findOrFail($id);
        $member->delete();

        return redirect()->route('admin.member')->with('success', 'Member berhasil dihapus.');
    }

    public function cetakMember($id)
    {
        // Ambil data member berdasarkan ID
        $member = User::findOrFail($id);
        $contacts = Contact::All();

        // Tampilkan view untuk halaman cetak
        return view('admin.member.cetak', compact('member','contacts'));
    }

    public function printMember()
    {
        // Ambil data member berdasarkan ID
        $member = User::where('role', 'customer')->get();
        $contacts = Contact::All();

        // Tampilkan view untuk halaman cetak
        return view('admin.member.print', compact('member','contacts'));
    }
}
