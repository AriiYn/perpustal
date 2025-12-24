<style>
    .container {
    max-width: 800px;
    }

    .btn-light {
        background-color: #f8f9fa;
        color: #333;
        border: 1px solid #ddd;
    }

    .btn-light:hover {
        background-color: #e2e6ea;
    }

    img {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px;
    }

</style>
@extends('app.navbar')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <!-- Tempat untuk menampilkan alert -->
    <div id="cartAlert" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none;">
        <span id="cartMessage"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="d-flex justify-content-center align-items-center">
        <div class="row justify-content-center">
            <div class="col-md-15">
                <div class="d-flex align-items-start">
                    <!-- Gambar Buku -->
                    <div class="me-5">
                        <img src="{{ asset('storage/' . $book->img_buku) }}" class="img-fluid rounded" style="width: 380px; height: 500px; object-fit: cover;" alt="{{ $book->judul_buku }}">
                    </div>
                    <div class="card shadow-sm border-0 rounded p-4 bg-light">
                        <!-- Judul Buku -->
                        <h5>{{ $book->judul_buku }}</h5>
                        
                        <!-- Informasi Kategori -->
                        <p class="mb-2">
                            <strong class="text-secondary">Kategori:</strong> 
                            <span class="text-dark">
                                @foreach ($book->kategori as $kategori)
                                    <span>{{ $kategori->nama_kategori }}</span>
                                @endforeach
                            </span>
                        </p>
                        
                        <!-- Informasi Detail -->
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item bg-light">
                                <strong class="text-secondary">Penerbit:</strong> 
                                <span class="text-dark">{{ $book->penerbit->nama_penerbit }}</span>
                            </li>
                            <li class="list-group-item bg-light">
                                <strong class="text-secondary">Pengarang:</strong> 
                                <span class="text-dark">{{ $book->pengarang }}</span>
                            </li>
                            <li class="list-group-item bg-light">
                                <strong class="text-secondary">Tahun Terbit:</strong> 
                                <span class="text-dark">{{ $book->tahun_terbit }}</span>
                            </li>
                        </ul>

                        <!-- Tombol Pinjam Buku -->
                        <form action="{{ route('dashboard.cart.add', $book->id_buku) }}" method="POST" class="add-to-cart-form">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary w-100 py-2">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
</script>