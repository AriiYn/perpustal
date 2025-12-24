<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function buku()
    {
        $kategori = Kategori::all();
        $penerbit = Penerbit::all();

        $books = Buku::with(['kategori', 'penerbit'])->get();
        return view('admin.buku.index', compact('books','kategori', 'penerbit'));
    }

    public function viewPdf($id)
    {
        $book = Buku::findOrFail($id);

        if (!$book->file) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        // Dapatkan path file di storage
        $filePath = storage_path('app/public/' . $book->file);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File tidak ditemukan di server.');
        }

        // Menampilkan file PDF di browser
        return response()->file($filePath);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'id_kategori' => 'required|array', // array of category IDs
            'id_penerbit' => 'required|exists:penerbit,id_penerbit',
            'pengarang' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'img_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tgl_ditambahkan' => 'required|date',
            'file' => 'file|mimes:pdf|max:10240',
            'status' => 'required|string|max:255',
        ]);

        // Store book
        $book = new Buku();
        $book->judul_buku = $request->judul_buku;
        $book->id_penerbit = $request->id_penerbit;
        $book->pengarang = $request->pengarang;
        $book->tahun_terbit = $request->tahun_terbit;
        $book->tgl_ditambahkan = $request->tgl_ditambahkan;
        $book->status = $request->status;

        if ($request->hasFile('img_buku')) {
            $imagePath = $request->file('img_buku')->store('img_buku/', 'public');
            $book->img_buku = $imagePath;
        }

        if ($request->hasFile('file')) {
            $imagePath = $request->file('file')->store('file/', 'public');
            $book->file = $imagePath;
        }

        $book->save();

        // Attach categories (many-to-many)
        $book->kategori()->attach($request->id_kategori);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'id_kategori' => 'required|array', // array of category IDs
            'id_penerbit' => 'required|exists:penerbit,id_penerbit',
            'pengarang' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'img_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tgl_ditambahkan' => 'required|date',
            'file' => 'file|mimes:pdf|max:10240',
            'status' => 'required|string|max:255',
        ]);

        $book = Buku::findOrFail($id);
        $book->judul_buku = $request->judul_buku;
        $book->id_penerbit = $request->id_penerbit;
        $book->pengarang = $request->pengarang;
        $book->tahun_terbit = $request->tahun_terbit;
        $book->tgl_ditambahkan = $request->tgl_ditambahkan;
        $book->status = $request->status;

        if ($request->hasFile('img_buku')) {
            $imagePath = $request->file('img_buku')->store('img_buku/', 'public');
            $book->img_buku = $imagePath;
        }

        if ($request->hasFile('file')) {
            $imagePath = $request->file('file')->store('file/', 'public');
            $book->file = $imagePath;
        }

        $book->save();

        // Sync categories (many-to-many)
        $book->kategori()->sync($request->id_kategori);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->img_buku && Storage::exists('img_buku/' . $buku->img_buku)) {
            Storage::delete('img_buku/' . $buku->img_buku);
        }

        if ($buku->file && Storage::exists('file/' . $buku->file)) {
            Storage::delete('file/' . $buku->file);
        }

        $buku->kategori()->detach(); // detach all categories from this book
        $buku->delete();
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus');
    }
}
