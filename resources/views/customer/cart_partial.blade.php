@if ($cart->isNotEmpty())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Judul Buku</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cart as $item)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $item->buku->img_buku) }}" alt="{{ $item->buku->judul_buku }}" width="100">
                    </td>
                    <td>{{ $item->buku->judul_buku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>
                        <form action="{{ route('dashboard.cart.remove', $item->id) }}" method="POST" class="remove-from-cart-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p class="text-center">Keranjang Anda kosong.</p>
@endif
