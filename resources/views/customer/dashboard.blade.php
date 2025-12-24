@extends('app.navbar')

@section('content')
    <!-- Search Section -->
    <div class="search-section py-4 bg-light">
        <div class="container">
            <form class="row g-3" method="GET" action="{{ route('dashboard.books.search') }}">
                <div class="col-md-3">
                    <input type="text" name="judul_buku" class="form-control" placeholder="Judul Buku" value="{{ request('judul_buku') }}">
                </div>
                <div class="col-md-3">
                    <select name="id_kategori" class="form-select">
                        <option value="">Kategori Buku</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_kategori }}" 
                                {{ request('id_kategori') == $category->id_kategori ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="id_penerbit" class="form-control" placeholder="Penerbit Buku" value="{{ request('id_penerbit') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark w-100">Cari Buku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Popular Books Section -->
    <div class="popular-books py-5">
        <div class="container">
            <h2 class="text-center mb-4">All Books</h2>
            <br>
            <div class="row g-4">
                @if($books->isNotEmpty())
                    @foreach ($books as $book)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                            <a href="{{ route('customer.show', $book->id_buku) }}" class="text-decoration-none">
                                <div class="card shadow-sm border-light rounded">
                                    <!-- Gambar Buku Lebih Besar -->
                                    <img src="{{ asset('storage/' . $book->img_buku) }}" class="card-img-top img-fluid book-img" alt="{{ $book->judul_buku }}">
                                    <div class="card-body">
                                        <!-- Kategori Buku -->
                                        <span style="font-size: 14px;">{{ $book->kategori->pluck('nama_kategori')->join(', ') }}</span>
                                        <p class="card-title">{{ $book->judul_buku }}</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p class="text-center">Tidak ada buku yang ditemukan berdasarkan pencarian Anda.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
<script>
    // Cek apakah URL memiliki query string
    if (window.location.search) {
        // Hapus query string dari URL tanpa reload halaman
        const newURL = window.location.origin + window.location.pathname;
        window.history.replaceState({}, document.title, newURL);
    }
</script>