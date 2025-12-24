@extends('app.navbar')

@section('content')
<section class="content">
    <div class="row">
        <div class="container">
            <br>
            <h3 class="text-center mb-4">Riwayat Peminjaman Buku</h3>
            <br>

            <!-- Total Buku -->
            <div class="alert alert-danger small">
                <strong style="font-weight: normal;">Total Buku yang Sedang Dipinjam:</strong> {{ $totalSedangDipinjam }} |
                <strong style="font-weight: normal;">Total Buku yang Sudah Dikembalikan:</strong> {{ $totalSudahKembali }}
            </div>

            <!-- Tabel Peminjaman -->
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-body table-responsive">
                        <table id="example2" class="table table-bordered table-striped" width="110%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Kode Member</th>
                                    <th>Nama Member</th>
                                    <th>Buku</th>
                                    <th>Tanggal Peminjaman</th>
                                    <th>Tanggal Pengembalian</th>
                                    <th>Status Buku</th>
                                    <th>Aktion</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman as $index)
                                    <tr>
                                        <td>{{ $index->user->kode_member }}</td>
                                        <td>{{ $index->user->name }}</td>
                                        <td>{{ $index->buku->judul_buku }}</td>
                                        <td>{{ $index->tanggal_peminjaman ? \Carbon\Carbon::parse($index->tanggal_peminjaman)->format('d-m-Y') : '-' }}</td>
                                        <td>{{ $index->tanggal_pengembalian ? \Carbon\Carbon::parse($index->tanggal_pengembalian)->format('d-m-Y') : '-' }}</td>
                                        <td>{{ $index->status_buku }}</td>
                                        <td>
                                            <a href="#" class="btn btn-warning btn-sm" style="color: white;" data-toggle="modal" data-target="#modalBalik{{ $index->id_peminjaman }}">
                                                Kembalikan
                                            </a>
                                        </td>
                                    </tr>
                                    <!-- Modal Pengembalian -->
                                    <div class="modal fade" id="modalBalik{{ $index->id_peminjaman }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Data Pengembalian Buku
                                                    </h4>
                                                </div>
                                                <form action="{{ route('pinjaman.update', $index->id_peminjaman) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        Apakah Anda yakin ingin mengubah status peminjaman ini menjadi <strong>Sudah Dikembalikan</strong>?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-info">Konfirmasi</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<br><br>
<!-- jQuery dan Bootstrap JS dimuat -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
@endsection
