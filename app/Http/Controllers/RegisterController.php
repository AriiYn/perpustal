<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    // Menampilkan form registrasi
    public function showRegistrationForm()
    {
        return view('register');
    }

    // Memproses registrasi
    public function register(Request $request)
    {
        // Validasi inputan dari user
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'nik' => 'required|unique:users',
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
        ]);

        // Redirect ke halaman login atau dashboard setelah registrasi
        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }
}
