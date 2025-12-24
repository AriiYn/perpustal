@extends('app.sidebar')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Data Contact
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
            <li class="active">Data Contact</li>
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
        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"
                            style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Data Contact</h3>
                        <div class="form-group m-b-2 text-right" style="margin-top: -20px; margin-bottom: -5px;">
                            <button type="button" onclick="tambahContact()" class="btn btn-info"><i class="fa fa-plus"></i> Tambah Contact</button>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example2" class="table table-bordered table-striped" id="dataTable" width="110%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Perpus</th>
                                <th>Alamat Perpus</th>
                                <th>Email perpus</th>
                                <th>Phone Perpus</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contacts as $index)
                                <tr>
                                    <td>{{ $index->nama_perpus }}</td>
                                    <td>{{ $index->alamat_perpus }}</td>
                                    <td>{{ $index->email_perpus }}</td>
                                    <td>{{ $index->no_tlp }}</td>
                                    <td>
                                        <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit{{ $index->id_contact }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('contact.destroy', $index->id_contact) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit{{ $index->id_contact }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Edit Kategori
                                                    </h4>
                                                </div>
                                                <form action="{{ route('contact.update', $index->id_contact) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <label>Nama Perpus</label>
                                                        <input type="text" class="form-control" name="nama_perpus" value="{{ $index->nama_perpus }}" required>
                                                    </div>

                                                    <div class="modal-body">
                                                        <label>Alamat Perpus</label>
                                                        <input type="text" class="form-control" name="alamat_perpus" value="{{ $index->alamat_perpus }}" required>
                                                    </div>

                                                    <div class="modal-body">
                                                        <label>Email Perpus</label>
                                                        <input type="email" class="form-control" name="email_perpus" value="{{ $index->email_perpus }}" required>
                                                    </div>

                                                    <div class="modal-body">
                                                        <label>Phone Perpus</label>
                                                        <input type="text" class="form-control" name="no_tlp" value="{{ $index->no_tlp }}" required>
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
<div class="modal fade" id="modalTambahContact">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 5px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Tambah Kategori</h4>
            </div>
            <form action="{{ route('contact.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-body">
                    <label>Nama Perpus <small style="color: red;">* Wajib diisi</small></label>
                    <input type="text" class="form-control" placeholder="Masukan Nama Perpus" name="nama_perpus" required>
                </div>

                <div class="modal-body">
                    <label>Alamat Perpus <small style="color: red;">* Wajib diisi</small></label>
                    <input type="text" class="form-control" placeholder="Masukan Alamat Perpus" name="alamat_perpus" required>
                </div>

                <div class="modal-body">
                    <label>Email Perpus <small style="color: red;">* Wajib diisi</small></label>
                    <input type="email" class="form-control" placeholder="Masukan Email Perpus" name="email_perpus" required>
                </div>

                <div class="modal-body">
                    <label>Phone Number <small style="color: red;">* Wajib diisi</small></label>
                    <input type="text" class="form-control" placeholder="Masukan Phone Perpus" name="no_tlp" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-block">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function tambahContact() {
        $('#modalTambahContact').modal('show');
    }
</script>
@endsection