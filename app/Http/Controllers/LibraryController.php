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

class LibraryController extends Controller
{
    public function library()
    {
        $user = auth()->user(); // Get the logged-in user

        // Get all borrowed books that are not returned (status 'Belum Dikembalikan')
        $borrowedBooks = Peminjaman::with(['buku', 'user'])
            ->where('user_id', $user->id) // Filter by logged-in user
            ->where('status_buku', 'Belum Dikembalikan') // Only books that are not returned
            ->get()
            ->pluck('buku'); // Get the related books

        // Get all other necessary data
        $contacts = Contact::all();
        $categories = Kategori::all();
        $carts = Cart::where('user_id', Auth::id())->count();
        $cartItems = Cart::with('buku')->where('user_id', $user->id)->get(); // Books in the cart
        $user = auth()->user(); // Mendapatkan user yang sedang login
        $peminjaman = Peminjaman::with(['user', 'buku'])->get();

        return view('customer.library.index', compact('borrowedBooks', 'contacts', 'categories', 'carts', 'cartItems', 'user', 'peminjaman'));
    }

    public function detail($id)
    {
        $book = Buku::with(['kategori', 'penerbit'])->findOrFail($id);
        $carts = Cart::count();
        $contacts = Contact::all();
        $user = auth()->user(); // Mendapatkan user yang sedang login
        $cartItems = Cart::with('buku')->where('user_id', $user->id)->get(); // Buku di keranjang user

        return view('customer.library.show', compact('book','contacts','carts','user','cartItems'));
    }

    public function viewPdf($id)
    {
        $book = Buku::findOrFail($id);

        // Check if the book has a PDF file stored
        if (file_exists(storage_path('app/public/' . $book->pdf_buku))) {
            return response()->file(storage_path('app/public/' . $book->pdf_buku));
        } else {
            return redirect()->route('customer.dashboard')->with('error', 'PDF file not found.');
        }
    }

}
