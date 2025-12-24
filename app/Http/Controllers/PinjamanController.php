<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use App\Models\Cart;
use App\Models\Contact;

class PinjamanController extends Controller
{
    public function pinjaman()
    {
        // Mendapatkan pengguna yang sedang login
        $user = auth()->user(); 

        // Buku di keranjang user
        $cartItems = Cart::with('buku')->where('user_id', $user->id)->get();

        // Ambil data peminjaman berdasarkan pengguna yang sedang login
        $peminjaman = Peminjaman::where('user_id', $user->id)
            ->with(['user', 'buku']) // Pastikan relasi user dan buku di-load
            ->get();

        // Hitung total buku yang sedang dipinjam berdasarkan status_buku 'Sedang Dipinjam'
        $totalSedangDipinjam = $peminjaman->where('status_buku', 'Belum Dikembalikan')->count();

        // Hitung total buku yang sudah dikembalikan berdasarkan status_buku 'Sudah Dikembalikan'
        $totalSudahKembali = $peminjaman->where('status_buku', 'Sudah Dikembalikan')->count();

        // Data tambahan lainnya
        $users = User::where('role', 'customer')->get();
        $bukus = Buku::all();
        $carts = Cart::where('user_id', Auth::id())->count();
        $contacts = Contact::all();

        return view('customer.pinjaman.index', compact('peminjaman', 'users', 'bukus', 'carts', 'user', 'cartItems', 'contacts', 'totalSedangDipinjam', 'totalSudahKembali'));
    }

    public function pengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status_buku = 'Sudah Dikembalikan';
        $peminjaman->tanggal_pengembalian = now(); // Tambahkan tanggal pengembalian
        $peminjaman->save();

        return redirect()->back()->with('success', 'Status peminjaman berhasil diperbarui.');
    }
}
