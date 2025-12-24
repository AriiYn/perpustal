<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Buku;
use App\Models\Cart;
use App\Models\Contact;
use App\Models\Penerbit;
use App\Models\Kategori;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function admin()
    {
        $user = User::where('role', 'customer')->count();
        $buku = Buku::count();
        $penerbit = Penerbit::count();
        $peminjaman = Peminjaman::count();

        $contacts = Contact::all();

        return view('admin.dashboard', compact('user', 'buku', 'penerbit', 'peminjaman','contacts',));
    }

    public function customer()
    {
        // Mengambil semua buku dengan kategori yang sudah dimuat
        $books = Buku::with('kategori')->where('status', 'enable')->get();

        $contacts = Contact::all();
        $categories = Kategori::all(); // Ambil semua kategori
        $users = User::all();
        $peminjaman = Peminjaman::with(['user', 'buku'])->get();
        $carts = Cart::where('user_id', Auth::id())->count();
        $user = auth()->user(); // Mendapatkan user yang sedang login
        $cartItems = Cart::with('buku')->where('user_id', $user->id)->get(); // Buku di keranjang user
        
        return view('customer.dashboard', compact('books','contacts','categories','carts','users','peminjaman','user','cartItems'));
    }

    public function searchBooks(Request $request)
    {
        $query = Buku::query();

        // Filter berdasarkan judul buku
        if ($request->filled('judul_buku')) {
            $query->where('judul_buku', 'like', '%' . $request->judul_buku . '%');
        }

        // Filter berdasarkan kategori buku
        if ($request->filled('id_kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                // Menyebutkan tabel dengan jelas untuk menghindari ambiguitas
                $q->where('kategori.id_kategori', $request->id_kategori);
            });
        }

        // Filter berdasarkan penerbit
        if ($request->filled('id_penerbit')) {
            $query->whereHas('penerbit', function ($q) use ($request) {
                $q->where('nama_penerbit', 'like', '%' . $request->id_penerbit . '%');
            });
        }

        // Ambil data buku yang sudah difilter
        $books = $query->with('kategori')->where('status', 'enable')->get();
     
        $categories = Kategori::all(); // Ambil semua kategori
        $carts = Cart::where('user_id', Auth::id())->count();
        $user = auth()->user(); // Mendapatkan user yang sedang login
        $cartItems = Cart::with('buku')->where('user_id', $user->id)->get(); // Buku di keranjang user

        $contacts = Contact::all();

        return view('customer.dashboard', compact('books', 'contacts', 'categories','carts','user','cartItems'));
    }

    public function show($id)
    {
        $book = Buku::with(['kategori', 'penerbit'])->findOrFail($id);
        $carts = Cart::count();
        $contacts = Contact::all();
        $user = auth()->user(); // Mendapatkan user yang sedang login
        $cartItems = Cart::with('buku')->where('user_id', $user->id)->get(); // Buku di keranjang user

        return view('customer.show', compact('book','contacts','carts','user','cartItems'));
    }

    public function addToCart($bookId)
    {
        // Mendapatkan user yang sedang login
        $userId = auth()->id();

        // Cek apakah buku sudah ada dalam cart user
        $cartItem = Cart::where('user_id', $userId)
                        ->where('book_id', $bookId)
                        ->first();

        if ($cartItem) {
            // Jika buku sudah ada, tambahkan quantity 1
            $cartItem->quantity++;
            $cartItem->save();
        } else {
            // Jika buku belum ada, buat entri baru dengan quantity 1
            Cart::create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'quantity' => 1,
            ]);
        }

        return response()->json([
            'message' => 'Buku berhasil ditambahkan ke keranjang!'
        ]);
    }

    public function viewCart()
    {
        $user_id = auth()->user()->id;
    
        // Ambil data keranjang yang dimiliki oleh user
        $cart = Cart::where('user_id', $user_id)->with('buku')->get();
        return view('customer.cart_partial', compact('cart'));
    }    

    public function removeFromCart($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();
        
        return redirect()->route('customer.dashboard')->with('success', 'Buku berhasil dihapus dari keranjang.');
    }    

    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_peminjaman' => 'required|date',
            'books' => 'required|array',
        ]);

        // Iterasi semua buku di keranjang
        foreach ($request->books as $bookId => $details) {
            // Membuat peminjaman untuk setiap buku
            Peminjaman::create([
                'user_id' => $request->user_id,
                'id_buku' => $bookId,
                'tanggal_peminjaman' => $request->tanggal_peminjaman,
                'tanggal_pengembalian' => $request->tanggal_pengembalian,
                'status_buku' => 'Belum Dikembalikan',
            ]);

            // Hapus buku dari keranjang setelah dipinjam
            Cart::where('user_id', $request->user_id)->where('book_id', $bookId)->delete();
        }

        return redirect()->route('customer.dashboard')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

}
