@extends('app.sidebar')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Data Buku
            <small>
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
                    //
                </script>
            </small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Data Buku</li>
        </ol>
    </section>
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
                            style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Data Buku</h3>
                        <div class="form-group m-b-2 text-right" style="margin-top: -20px; margin-bottom: -5px;">
                            <button type="button" onclick="tambahBuku()" class="btn btn-info"><i class="fa fa-plus"></i> Tambah Buku</button>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example2" class="table table-bordered table-striped" id="dataTable" width="130%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Penerbit</th>
                                    <th>Pengarang</th>
                                    <th>Tahun Terbit</th>
                                    <th>Tgl Ditambah</th>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($books as $index)
                                <tr>
                                    <td><img src="{{ asset('storage/' . $index->img_buku) }}" width="50"></td>
                                    <td>{{ $index->judul_buku }}</td>
                                    <td>{{ $index->kategori->pluck('nama_kategori')->join(', ') }}</td>
                                    <td>{{ $index->penerbit->nama_penerbit }}</td>
                                    <td>{{ $index->pengarang }}</td>
                                    <td>{{ $index->tahun_terbit }}</td>
                                    <td>{{ \Carbon\Carbon::parse($index->tgl_ditambahkan)->format('d-m-Y') }}</td>
                                    <td>
                                        @if($index->file)
                                            <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modalShow{{ $index->id_buku }}">Lihat File</a>
                                        @else
                                            <span class="text-muted">Tidak ada file</span>
                                        @endif
                                    </td>
                                    <td>{{ $index->status }}</td>
                                    <td>
                                        <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit{{ $index->id_buku }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('buku.destroy', $index->id_buku) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit{{ $index->id_buku }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Edit Buku
                                                    </h4>
                                                </div>
                                                <form action="{{ route('buku.update', $index->id_buku) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <!-- Judul Buku -->
                                                        <div class="form-group">
                                                            <label>Judul Buku</label>
                                                            <input type="text" class="form-control" name="judul_buku" value="{{ $index->judul_buku }}" required>
                                                        </div>

                                                        <!-- Kategori -->
                                                        <div class="form-group">
                                                            <label>Kategori</label>
                                                            <select class="form-control" name="id_kategori[]" multiple required>
                                                                @foreach($kategori as $item)
                                                                    <option value="{{ $item->id_kategori }}" {{ $index->kategori->contains($item->id_kategori) ? 'selected' : '' }}>
                                                                        {{ $item->nama_kategori }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <!-- Penerbit -->
                                                        <div class="form-group">
                                                            <label>Penerbit</label>
                                                            <select class="form-control" name="id_penerbit" required>
                                                                @foreach($penerbit as $buku)
                                                                    <option value="{{ $buku->id_penerbit }}" {{ $index->id_penerbit == $buku->id_penerbit ? 'selected' : '' }}>
                                                                        {{ $buku->nama_penerbit }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <!-- Pengarang -->
                                                        <div class="form-group">
                                                            <label>Pengarang</label>
                                                            <input type="text" class="form-control" name="pengarang" value="{{ $index->pengarang }}" required>
                                                        </div>

                                                        <!-- Tahun Terbit -->
                                                        <div class="form-group">
                                                            <label>Tahun Terbit</label>
                                                            <input type="number" class="form-control" name="tahun_terbit" min="1800" value="{{ $index->tahun_terbit }}" required>
                                                        </div>

                                                        <!-- Gambar Buku -->
                                                        <div class="form-group">
                                                            <label>Gambar Buku</label>
                                                            <input type="file" class="form-control" name="img_buku">
                                                            <small style="color: red;">*Kosongkan jika tidak ingin mengganti gambar</small>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>File Buku (PDF)</label>
                                                            <input type="file" class="form-control" name="file">
                                                            <small style="color: red;">*Kosongkan jika tidak ingin mengganti file</small>
                                                        </div>

                                                        <!-- Tahun Terbit -->
                                                        <div class="form-group">
                                                            <label>Tanggal Di Tambahkan</label>
                                                            <input type="date" class="form-control" name="tgl_ditambahkan" value="{{ $index->tgl_ditambahkan }}" required>
                                                        </div>

                                                        <div class="group">
                                                            <label for="status">Status Buku</label>
                                                            <select name="status" id="status" class="form-control">
                                                                <option value="enable" {{ $index->status == 'enable' ? 'selected' : '' }}>Enable</option>
                                                                <option value="disable" {{ $index->status == 'disable' ? 'selected' : '' }}>Disable</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal Pengembalian -->
                                    <div class="modal fade" id="modalShow{{ $index->id_buku }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Data File Buku
                                                    </h4>
                                                </div>
                                                <form action="{{ route('buku.viewPdf', $index->id_buku) }}" target="_blank">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        {{ asset('storage/' . $index->file) }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-info">Lihat</button>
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
<div class="modal fade" id="modalTambahBuku">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 5px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Tambah Kategori</h4>
            </div>
            <form action="{{ route('buku.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Gambar Buku</label>
                        <input type="file" class="form-control" name="img_buku" accept="image/*" required>
                    </div>

                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" class="form-control" placeholder="Masukan Judul Buku" name="judul_buku" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select class="form-control" name="id_kategori[]" multiple required>
                        <option value="">Pilih Kategori</option>
                            @foreach($kategori as $item)
                                <option value="{{ $item->id_kategori }}" {{ $index->kategori->contains($item->id_kategori) ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Penerbit</label>
                        <select class="form-control" name="id_penerbit" required>
                            <option value="">Pilih Penerbit</option>
                            @foreach($penerbit as $item)
                                <option value="{{ $item->id_penerbit }}">{{ $item->nama_penerbit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pengarang</label>
                        <input type="text" class="form-control" placeholder="Masukan Nama Pengarang" name="pengarang" required>
                    </div>

                    <div class="form-group">
                        <label>Tahun Terbit Buku</label>
                        <input type="number" class="form-control" placeholder="Masukan Tahun Terbit" min="1800" name="tahun_terbit" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Ditambahkan</label>
                        <input type="date" class="form-control" name="tgl_ditambahkan" id="tgl_ditambahkan" readonly>
                    </div>

                    <div class="form-group">
                        <label for="file" class="form-label">File Buku (PDF)</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".pdf">
                    </div>

                    <div class="form-group">
                    <label for="status">Status Buku</label>
                        <select name="status" class="form-control" id="status">
                            <option value="">--Pilih Status--</option>
                            <option value="enable">Enable</option>
                            <option value="disable">Disable</option>
                        </select>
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
    function tambahBuku() {
        $('#modalTambahBuku').modal('show');
    }
</script>
<script>
    // Set nilai default pada input tanggal dengan tanggal hari ini
    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date().toISOString().split('T')[0];
        document.getElementById('tgl_ditambahkan').value = today;
    });
</script>
@endsection