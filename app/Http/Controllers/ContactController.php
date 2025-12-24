<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Menampilkan semua data contact
    public function contact()
    {
        $contacts = Contact::all();
        return view('admin.contact.index', compact('contacts'));
    }

    // Menyimpan data contact baru
    public function store(Request $request)
    {
        // Cek apakah sudah ada data di tabel contact
        if (Contact::exists()) {
            return redirect()->back()->with('error', 'Data Contact sudah ada, Anda tidak dapat menambahkan lebih dari satu.');
        }
        
        $request->validate([
            'nama_perpus' => 'required|string|max:255',
            'alamat_perpus' => 'required|string|max:255',
            'email_perpus' => 'required|email|max:255',
            'no_tlp' => 'required|string|max:255',
        ]);

        Contact::create($request->all());

        return redirect()->route('admin.contact')->with('success', 'Contact created successfully.');
    }

    // Memperbarui data contact
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_perpus' => 'required|string|max:255',
            'alamat_perpus' => 'required|string|max:255',
            'email_perpus' => 'required|email|max:255',
            'no_tlp' => 'required|string|max:255',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update($request->all());

        return redirect()->route('admin.contact')->with('success', 'Contact updated successfully.');
    }

    // Menghapus data contact
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contact')->with('success', 'Contact deleted successfully.');
    }
}
