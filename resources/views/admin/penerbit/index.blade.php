@extends('app.sidebar')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Data Penerbit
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
            <li class="active">Data Penerbit</li>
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
                            style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Data Penerbit</h3>
                        <div class="form-group m-b-2 text-right" style="margin-top: -20px; margin-bottom: -5px;">
                            <button type="button" onclick="tambahPenerbit()" class="btn btn-info"><i class="fa fa-plus"></i> Tambah Penerbit</button>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example2" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Penerbit</th>
                                    <th>Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penerbits as $index)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $index->kode_penerbit }}</td>
                                    <td>{{ $index->nama_penerbit }}</td>
                                    <td>
                                        @if($index->verif_penerbit == 1)
                                        <span class='btn-primary btn-sm' style='font-weight: bold; display: block; margin: 0 auto; text-align: center;'>Penerbit Terverifikasi</span>
                                        @else
                                        <span class='btn-danger btn-sm' style='font-weight: bold; display: block; margin: 0 auto; text-align: center;'>Penerbit Belum Terverifikasi</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit{{ $index->id_penerbit }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('penerbit.destroy', $index->id_penerbit) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit{{ $index->id_penerbit }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Edit Penerbit ( {{ $index->kode_penerbit }} - {{ $index->nama_penerbit }} )
                                                    </h4>
                                                </div>
                                                <form action="{{ route('penerbit.update', $index->id_penerbit) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Kode Member <small style="color: red;">* Otomatis Terisi ( Tidak dapat diubah )</small></label>
                                                            <input type="text" class="form-control" name="kode_penerbit" value="{{ $index->kode_penerbit }}" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Nama Penerbit</label>
                                                            <input type="text" class="form-control" name="nama_penerbit" value="{{ $index->nama_penerbit }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Verifikasi Penerbit <small style="color: red;">* Wajib diisi</small></label>
                                                            <select class="form-control" name="verif_penerbit" required>
                                                                <option value="1" {{ $index->verif_penerbit == 1 ? 'selected' : '' }}>Terverifikasi</option>
                                                                <option value="0" {{ $index->verif_penerbit == 0 ? 'selected' : '' }}>Belum Terverifikasi</option>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<div class="modal fade" id="modalTambahPenerbit">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 5px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Tambah Penerbit</h4>
            </div>
            <form action="{{ route('penerbit.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Penerbit <small style="color: red;">* Otomatis Terisi</small></label>
                        <input type="text" class="form-control" name="kode_penerbit" value="{{ $kodePenerbit }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Nama Penerbit <small style="color: red;">* Wajib diisi</small></label>
                        <input type="text" class="form-control" placeholder="Masukan Nama Penerbit" name="nama_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label>Verifikasi Penerbit <small style="color: red;">* Wajib diisi</small></label>
                        <select class="form-control" name="verif_penerbit" required>
                            <option disabled selected>-- Pilih Verifikasi --</option>
                            <option value="1">Terverifikasi</option>
                            <option value="0">Belum Terverifikasi</option>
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
    function tambahPenerbit() {
        $('#modalTambahPenerbit').modal('show');
    }
</script>
@endsection