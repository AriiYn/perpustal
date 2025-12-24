<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LibraryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    //Route untuk Member
    Route::post('member', [MemberController::class, 'store'])->name('member.store');
    Route::put('member/{id}', [MemberController::class, 'update'])->name('member.update');
    Route::delete('member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');
    Route::get('member', [MemberController::class, 'member'])->name('admin.member');
    Route::get('/member/cetak/{id}', [MemberController::class, 'cetakMember'])->name('member.cetak');
    Route::get('/member/cetak', [MemberController::class, 'printMember'])->name('member.print');
    
    //Route untuk Penerbit
    Route::post('penerbit', [PenerbitController::class, 'store'])->name('penerbit.store');
    Route::put('penerbit/{id}', [PenerbitController::class, 'update'])->name('penerbit.update');
    Route::delete('penerbit/{id}', [PenerbitController::class, 'destroy'])->name('penerbit.destroy');
    Route::get('penerbit', [PenerbitController::class, 'penerbit'])->name('admin.penerbit');

    //Route untuk Administrator
    Route::post('admin', [AdminController::class, 'store'])->name('admin.store');
    Route::put('admin/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('admin/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::get('admin', [AdminController::class, 'administrator'])->name('admin.administrator');

    //Route untuk Kategori
    Route::post('kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::get('kategori', [KategoriController::class, 'kategori'])->name('admin.kategori');

    //Route untuk Buku
    Route::post('buku', [BukuController::class, 'store'])->name('buku.store');
    Route::put('buku/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
    Route::get('buku', [BukuController::class, 'buku'])->name('admin.buku');

    Route::get('/buku/view-pdf/{id}', [BukuController::class, 'viewPdf'])->name('buku.viewPdf');

    //Route untuk Contact
    Route::post('contact', [ContactController::class, 'store'])->name('contact.store');
    Route::put('contact/{id}', [ContactController::class, 'update'])->name('contact.update');
    Route::delete('contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');
    Route::get('contact', [ContactController::class, 'contact'])->name('admin.contact');

    //Route untuk Contact
    Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::put('peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::put('pengembalian/{id}', [PeminjamanController::class, 'pengembalian'])->name('pengembalian.update');
    Route::delete('peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    Route::get('peminjaman', [PeminjamanController::class, 'peminjaman'])->name('admin.peminjaman');

    Route::get('laporan', [LaporanController::class, 'laporan'])->name('admin.laporan');

    Route::post('/laporan/tgl_pinjam', [LaporanController::class, 'laporanTglPinjam'])->name('laporan.tgl_pinjam');
    Route::post('/laporan/tgl_pengembalian', [LaporanController::class, 'laporanTglPengembalian'])->name('laporan.tgl_pengembalian');
    Route::post('/laporan/nama_anggota', [LaporanController::class, 'laporanNamaMember'])->name('laporan.nama_member');  

    Route::get('/LogActivity', [HistoryController::class , 'showActivityLogs'])->name('admin.history');

});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('customer/dashboard', [DashboardController::class, 'customer'])->name('customer.dashboard');

    Route::get('/dashboard/books/search', [DashboardController::class, 'searchBooks'])->name('dashboard.books.search');
    Route::get('/show/{id}', [DashboardController::class, 'show'])->name('customer.show');

    Route::get('/detail/{id}', [LibraryController::class, 'detail'])->name('pinjam.customer.show');
    Route::post('/buku/{id}/view-pdf', [LibraryController::class, 'viewPdf'])->name('file.buku.viewPdf');

    Route::post('/cart/{id_buku}', [DashboardController::class, 'addToCart'])->name('dashboard.cart.add');
    Route::delete('/cart/{id}', [DashboardController::class, 'removeFromCart'])->name('dashboard.cart.remove');
    Route::get('/cart/view', [DashboardController::class, 'viewCart'])->name('dashboard.cart.view');
    Route::get('/cart/count', [DashboardController::class, 'cartCount'])->name('dashboard.cart.count');

    Route::post('/pinjaman/store', [DashboardController::class, 'store'])->name('pinjaman.store');

    Route::put('pinjaman/{id}', [PinjamanController::class, 'pengembalian'])->name('pinjaman.update');
    Route::get('History/pinjaman', [PinjamanController::class, 'pinjaman'])->name('customer.pinjaman');

    Route::get('Library/Buku', [LibraryController::class, 'library'])->name('customer.library');
});

