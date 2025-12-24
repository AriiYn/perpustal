@extends('app.navbar')

@section('content')
<section class="content">
    <div class="row">
        <div class="container">
            <!-- Borrowed Books Section -->
            <div class="borrowed-books py-5">
                <div class="container">
                    <h2 class="text-center mb-4">Buku yang Dipinjam</h2>
                    <div class="row g-4">
                        @if($borrowedBooks->isNotEmpty())
                            @foreach ($borrowedBooks as $book)
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                    <a href="{{ route('pinjam.customer.show', $book->id_buku) }}" class="text-decoration-none">
                                        <div class="card shadow-sm border-light rounded">
                                            <img src="{{ asset('storage/' . $book->img_buku) }}" class="card-img-top img-fluid book-img" alt="{{ $book->judul_buku }}">
                                            <div class="card-body">
                                                <span style="font-size: 14px;">{{ $book->kategori->pluck('nama_kategori')->join(', ') }}</span>
                                                <p class="card-title">{{ $book->judul_buku }}</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <p class="text-center">Anda belum meminjam buku.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<br><br>
@endsection
