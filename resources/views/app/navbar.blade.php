<!-- resources/views/bookstore.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpust</title>
    <link rel="icon" href="{{ asset('assets/dist/img/logo_app.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/AdminLTE.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/Ionicons/css/ionicons.min.css') }}">
</head>
<style>
    /* public/css/style.css */
    .hero-section {
        background-position: center;
        background-repeat: no-repeat;
        color: #fff;
    }

    .search-section input,
    .search-section select,
    .search-section button {
        border-radius: 0;
    }

    .popular-books .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }

    .popular-books .card:hover {
        transform: translateY(-5px);
    }

    .container h4{
        text-align: center;
    }

    .navbar {
        display: flex;
        justify-content: center;
        margin-bottom: -40px;
        align-items: center;
        background-color: #d3d3d3; /* Warna abu-abu */
        height: 50px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Efek bayangan */
    }

    .nav-link {
        text-decoration: none;
        color: black;
        margin: 0 20px;
        font-size: 16px;
        transition: color 0.3s ease;
    }

    .nav-link:hover {
        color: #007bff; /* Warna biru saat hover */
    }

    .badge {
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 8px;
        font-family: Arial, sans-serif;
        text-transform: uppercase;
        color: #fff;
    }

    .badge.active {
        background-color: #28a745; /* Warna hijau */
    }

    .badge.history {
        background-color: #6c757d; /* Warna abu-abu */
    }
    
    /* Add hover effect for the card to make it interactive */
    .card:hover {
        transform: translateY(-5px); /* Adds a lifting effect */
        transition: transform 0.3s ease;
    }

    /* Add shadow effect to the card on hover */
    .card:hover .card-body {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    /* Card Title Styling */
    .card-title {
        font-size: 1rem;
        font-weight: bold;
    }

    /* Membuat gambar lebih besar */
    .book-img {
        width: 100%; /* Lebar gambar menyesuaikan card */
        max-height: 1300px; /* Mengatur tinggi gambar buku */
        object-fit: cover; /* Menjaga proporsi gambar tetap baik */
    }

    /* Membuat ukuran card lebih besar */
    .card {
        height: 400px; /* Menyesuaikan tinggi card */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Badge kategori lebih besar */
    .badge {
        display: inline-block;
        font-size: 1rem;
        padding: 0.4em 1em;
        border-radius: 1.25rem;
        word-wrap: break-word; 
        overflow-wrap: break-word; 
        white-space: normal; 
        max-width: 100%; 
        margin-bottom: 10px; /* Memberikan jarak antara kategori dan judul */
    }

    /* Menjaga jarak antar elemen dalam card */
    .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.5em;
    }

    /* Adjust card text for consistency */
    .card-body .card-title {
        font-size: 1rem;
        font-weight: bold;
        color: #333; /* Darker color for better readability */
        margin-top: 1rem;
    }
</style>
<body style="font-family: 'Quicksand', sans-serif;">
    <!-- Popular Books Section -->
    <div class="popular-books py-5">
        <div class="container">
            <h2 class="text-center mb-4">Welcome To Perpustakaan</h2>
            <h4>{{ auth()->user()->name }}</h4>
        </div>
        <br>
        <div class="navbar d-flex justify-content-between align-items-center">
            <!-- Tanggal di pojok kiri -->
            <a class="nav-link" id="current-date">
                <script type='text/javascript'>
                    var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    var myDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum&#39;at', 'Sabtu'];
                    var date = new Date();
                    var day = date.getDate();
                    var month = date.getMonth();
                    var thisDay = date.getDay(),
                        thisDay = myDays[thisDay];
                    var yy = date.getYear();
                    var year = (yy < 1000) ? yy + 1900 : yy;
                    document.write(thisDay + ', ' + day + ' ' + months[month] + ' ' + year);
                </script>
            </a>

            <!-- Link di tengah -->
            <div class="nav-center d-flex gap-3">
                <a href="{{ route('customer.dashboard') }}" class="nav-link">Buku</a>
                <a href="{{ route('customer.pinjaman') }}" class="nav-link">Pinjaman</a>
                <a href="{{ route('customer.library') }}" class="nav-link">Library</a>
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log Out</a>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>
            </div>

            <!-- Keranjang di pojok kanan -->
            <button type="button" class="nav-link" id="cart-button" data-bs-toggle="modal" data-bs-target="#cartModal">
                Lihat Keranjang
                <span id="cart-count" style="color: red;">
                    {{ $carts }}
                </span>
            </button>
        </div>
    </div>

    <!-- Modal Keranjang -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Keranjang Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Konten Keranjang -->
                    <div id="cart-content">
                        <p class="text-center">Memuat keranjang...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- Tombol Pinjam Buku -->
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahPeminjaman">
                        Pinjam Buku
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Peminjaman -->
    <div class="modal fade" id="modalTambahPeminjaman" tabindex="-1" aria-labelledby="modalTambahPeminjamanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahPeminjamanLabel">Tambah Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('pinjaman.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="peminjam">Nama Peminjam</label>
                            <input type="text" class="form-control" id="peminjam" name="nama_peminjam" value="{{ $user->name }}" readonly>
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                        </div>
                        <!-- Daftar Buku -->
                        <div class="form-group">
                                <label>Daftar Buku yang Dipinjam</label>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Judul Buku</th>
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="books[{{ $item->buku->id_buku }}][id]" value="{{ $item->buku->id_buku }}">
                                                    {{ $item->buku->judul_buku }}
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" name="books[{{ $item->buku->id_buku }}][quantity]" value="{{ $item->quantity }}" readonly>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        <div class="form-group">
                            <label for="tanggalPengembalian">Tanggal Pengembalian</label>
                            <input type="date" class="form-control" id="tanggalPeminjaman" name="tanggal_peminjaman" value="{{ date('Y-m-d') }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_pengembalian">Tanggal Peminjaman</label>
                            <input type="date" class="form-control" name="tanggal_pengembalian" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="container">
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    </div>
    @endif

    @yield('content')

    <footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <!-- Footer Left -->
            <div class="col-md-4 mb-4">
                <h3>About Us</h3>
                <p>Discover a wide range of books at our store. We offer a variety of genres to suit every reader's taste. Your next great read is just a click away.</p>
            </div>

            <!-- Footer Right (Contact Information) -->
            <div class="col-md-4 mb-4">
                <h3>Contact Us</h3>
                <ul class="list-unstyled">
                @foreach($contacts as $kontak)
                    <li><strong>Phone:</strong> {{ $kontak->no_tlp }}</li>
                    <li><strong>Email:</strong> {{ $kontak->email_perpus }}</li>
                    <li><strong>Address:</strong>   {{ $kontak->alamat_perpus }}</li>
                @endforeach
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="text-center mt-4">
            <p>&copy; 2024 {{ $kontak->nama_perpus }}. All rights reserved.</p>
        </div>
    </div>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tambah ke Keranjang dengan AJAX
        const forms = document.querySelectorAll('.add-to-cart-form');
        forms.forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const url = this.action;
                const data = new FormData(this);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: data
                })
                .then(response => response.json()) // Parse response sebagai JSON
                .then(result => {
                    // Menampilkan pesan di dalam alert
                    const alertElement = document.getElementById('cartAlert');
                    const messageElement = document.getElementById('cartMessage');
                    
                    messageElement.textContent = result.message; // Set pesan dari server
                    alertElement.classList.add('alert-success'); // Menambahkan kelas success
                    alertElement.style.display = 'block'; // Menampilkan alert

                    // Auto-refresh halaman atau redirect setelah 1 detik
                    setTimeout(function() {
                        window.location.href = '{{ route("customer.dashboard") }}'; // Redirect ke halaman dashboard
                    }, 1000); // Delay selama 1 detik untuk memberi waktu melihat alert
                })
                .catch(error => {
                    // Menangani error jika ada masalah
                    console.error('Error:', error);

                    const alertElement = document.getElementById('cartAlert');
                    const messageElement = document.getElementById('cartMessage');

                    messageElement.textContent = "Terjadi kesalahan saat menambahkan buku ke keranjang.";
                    alertElement.classList.add('alert-danger'); // Menambahkan kelas error
                    alertElement.style.display = 'block'; // Menampilkan alert
                });
            });
        });

        // Fungsi untuk Memuat Keranjang
        function loadCart() {
            fetch('{{ route("dashboard.cart.view") }}')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('cart-content').innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        }

        // Ketika Modal Dibuka, Muat Keranjang
        const cartModal = document.getElementById('cartModal');
        cartModal.addEventListener('show.bs.modal', loadCart);
    });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Saat modal tambah peminjaman dibuka, sembunyikan modal keranjang
            var modalTambahPeminjaman = document.getElementById('modalTambahPeminjaman');
            modalTambahPeminjaman.addEventListener('show.bs.modal', function () {
                var cartModal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
                if (cartModal) {
                    cartModal.hide();
                }
            });

            // Ketika modal tambah peminjaman ditutup, buka kembali modal keranjang
            modalTambahPeminjaman.addEventListener('hidden.bs.modal', function () {
                var cartModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('cartModal'));
                cartModal.show();
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example1').DataTable();
            $('#example2').DataTable();
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            var url = window.location.href.substr(window.location.href.lastIndexOf("/") + 1);
            $('.treeview-menu li').removeClass('active');
            $('[href$="' + url + '"]').parent().addClass("active");
            $('.treeview').removeClass('menu-open active');
            $('[href$="' + url + '"]').closest('li.treeview').addClass("menu-open active");
        });
    </script>
    <script src="{ asset('assets/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script>
        $(function() {
            //Date picker
            $('#datepicker').datepicker({
                autoclose: true
            })
            $('#datepicker1').datepicker({
                autoclose: true
            })
        })
    </script>
</body>
</html>
