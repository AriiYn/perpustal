@extends('app.sidebar')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Data Laporan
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
            <li class="active">Data Laporan</li>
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
        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tgl-peminjaman" data-toggle="tab">Tanggal Peminjaman</a></li>
                <li><a href="#tgl-pengembalian" data-toggle="tab">Tanggal Pengembalian</a></li>
                <li><a href="#nama-member" data-toggle="tab">Nama Member</a></li>
            </ul>
            <div class="tab-content">
                <!-- Filter by Loan Date -->
                <div class="tab-pane active" id="tgl-peminjaman">
                    <form action="{{ route('laporan.tgl_pinjam') }}" method="POST" target="_blank">
                        @csrf
                        <div class="form-group">
                            <label>Tanggal Peminjaman</label>
                            <input type="text" class="form-control" name="tanggal_peminjaman" placeholder="Masukan Tanggal Peminjaman" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block">Tampilkan Data</button>
                        </div>
                    </form>
                </div>

                <!-- Filter by Return Date -->
                <div class="tab-pane" id="tgl-pengembalian">
                    <form action="{{ route('laporan.tgl_pengembalian') }}" method="POST" target="_blank">
                        @csrf
                        <div class="form-group">
                            <label>Tanggal Pengembalian</label>
                            <input type="text" class="form-control" name="tanggal_pengembalian" placeholder="Masukan Tanggal Pengembalian" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block">Tampilkan Data</button>
                        </div>
                    </form>
                </div>

                <!-- Filter by Member Name -->
                <div class="tab-pane" id="nama-member">
                    <form action="{{ route('laporan.nama_member') }}" method="POST" target="_blank">
                        @csrf
                        <div class="form-group">
                            <label>Nama Member</label>
                            <input type="text" class="form-control" name="nama_member" placeholder="Masukan Nama Member" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block">Tampilkan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection