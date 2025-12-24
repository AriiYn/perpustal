@extends('app.sidebar')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <!-- Alert Berhasil -->
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"
                            style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Data Peminjaman</h3>
                        <div class="form-group m-b-2 text-right" style="margin-top: -20px; margin-bottom: -5px;">
                            <button type="button" onclick="tambahPeminjaman()" class="btn btn-info"><i class="fa fa-plus"></i> Tambah Peminjaman</button>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example2" class="table table-bordered table-striped" id="dataTable" width="190%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kode Member</th>
                                <th>Nama Member</th>
                                <th>Buku</th>
                                <th>Tanggal Peminjaman</th>
                                <th>Tanggal Pengembalian</th>
                                <th>Status Buku</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjaman as $index)
                                <tr>
                                    <td>{{ $index->user->kode_member }}</td>
                                    <td>{{ $index->user->name }}</td>
                                    <td>{{ $index->buku->judul_buku }}</td>
                                    <td>{{ $index->tanggal_peminjaman ? \Carbon\Carbon::parse($index->tanggal_peminjaman)->format('d-m-Y') : '' }}</td>
                                    <td>{{ $index->tanggal_pengembalian ? \Carbon\Carbon::parse($index->tanggal_pengembalian)->format('d-m-Y') : '' }}</td>
                                    <td>{{ $index->status_buku }}</td>
                                    <td>
                                        <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalBalik{{ $index->id_peminjaman }}">
                                            <i class="fa fa-book"></i>
                                        </a>
                                        <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit{{ $index->id_peminjaman }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('peminjaman.destroy', $index->id_peminjaman) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit{{ $index->id_peminjaman }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Edit Peminjaman
                                                    </h4>
                                                </div>
                                                <form action="{{ route('peminjaman.update', $index->id_peminjaman) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    
                                                    <div class="modal-body">
                                                        <label>Nama Peminjam</label>
                                                        <select class="form-control" name="user_id" required>
                                                            <option value="">Pilih Peminjam</option>
                                                            @foreach($users as $user)
                                                                <option value="{{ $user->id }}" {{ $index->user_id == $user->id ? 'selected' : '' }}>
                                                                    {{ $user->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="modal-body">
                                                        <label>Judul Buku</label>
                                                        <select class="form-control" name="id_buku" required>
                                                            <option value="">Pilih Buku</option>
                                                            @foreach($bukus as $item)
                                                                <option value="{{ $item->id_buku }}" {{ $index->id_buku == $item->id_buku ? 'selected' : '' }}>
                                                                    {{ $item->judul_buku }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="modal-body">
                                                        <label for="tanggal_peminjaman">Tanggal Peminjaman</label>
                                                        <input type="date" 
                                                            class="form-control" 
                                                            name="tanggal_peminjaman" 
                                                            value="{{ $index->tanggal_peminjaman ? \Carbon\Carbon::parse($index->tanggal_peminjaman)->format('Y-m-d') : '' }}" 
                                                            required>
                                                    </div>
                                                    <div class="modal-body">
                                                        <label for="tanggal_pengembalian">Tanggal Pengembalian</label>
                                                        <input type="date" 
                                                            class="form-control" 
                                                            name="tanggal_pengembalian" 
                                                            value="{{ $index->tanggal_pengembalian ? \Carbon\Carbon::parse($index->tanggal_pengembalian)->format('Y-m-d') : '' }}" 
                                                            required>
                                                    </div>

                                                    <div class="modal-body">
                                                        <label>Status Buku</label>
                                                        <select class="form-control" name="status_buku" required>
                                                            <option value="" {{ $index->status_buku == 'Pilih Kondisi Buku' ? 'selected' : '' }}>Pilih Status Buku</option>
                                                            <option value="Belum Dikembalikan" {{ $index->status_buku == 'Belum Dikembalikan' ? 'selected' : '' }}>Belum Dikembalikan</option>
                                                            <option value="Sudah Dikembalikan" {{ $index->status_buku == 'Sudah Dikembalikan' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                                                        </select>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal Pengembalian -->
                                <div class="modal fade" id="modalBalik{{ $index->id_peminjaman }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="border-radius: 5px;">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>
                                                    <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                    Data Pengembalian Buku
                                                </h4>
                                            </div>
                                            <form action="{{ route('pengembalian.update', $index->id_peminjaman) }}" method="POST">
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
    </section>
</div>
<div class="modal fade" id="modalTambahPeminjaman">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 5px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Tambah Peminjaman</h4>
            </div>
            <form action="{{ route('peminjaman.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Peminjam</label>
                        <select class="form-control" name="user_id" required>
                            <option value="">Pilih Peminjam</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Buku</label>
                        <select class="form-control" name="id_buku" required>
                            <option value="">Pilih Buku</option>
                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id_buku }}">{{ $buku->judul_buku }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Peminjaman</label>
                        <input type="date" class="form-control" name="tanggal_peminjaman" id="tgl_peminjaman" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pengembalian</label>
                        <input type="date" class="form-control" name="tanggal_pengembalian" id="tgl_pengembalian" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-block">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function tambahPeminjaman() {
        $('#modalTambahPeminjaman').modal('show');
    }
</script>
<script>
    // Set nilai default pada input tanggal dengan tanggal hari ini
    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date().toISOString().split('T')[0];
        document.getElementById('tgl_peminjaman').value = today;
    });
</script>
@endsection