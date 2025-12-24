<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Contact;

class LaporanController extends Controller
{
    // Index - Menampilkan semua anggota dengan role 'customer'
    public function laporan()
    {
        return view('admin.laporan.index');
    }

    public function laporanTglPinjam(Request $request)
    {
        $contacts = Contact::All();
        $tanggal = $request->tanggal_peminjaman;
        $peminjaman = Peminjaman::where('tanggal_peminjaman', $tanggal)->get();
        return view('admin.laporan.cetak', compact('peminjaman','contacts'));
    }

    public function laporanTglPengembalian(Request $request)
    {
        $contacts = Contact::All();
        $tanggal = $request->tanggal_pengembalian;
        $peminjaman = Peminjaman::where('tanggal_pengembalian', $tanggal)->get();
        return view('admin.laporan.cetak', compact('peminjaman','contacts'));
    }

    public function laporanNamaMember(Request $request)
    {
        $nama_member = $request->input('nama_member'); // Sesuai dengan nama input di form
        $contacts = Contact::All();
        
        // Query pencarian berdasarkan nama_member di tabel users
        $peminjaman = Peminjaman::whereHas('user', function ($query) use ($nama_member) {
            $query->where('name', 'like', '%' . $nama_member . '%');
        })->get();
    
        return view('admin.laporan.cetak', compact('peminjaman','contacts'));
    }    
}