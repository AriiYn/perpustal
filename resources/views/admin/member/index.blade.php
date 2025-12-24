<!-- resources/views/anggota/index.blade.php -->
@extends('app.sidebar')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1 style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
            Data Member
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
            <li class="active">Data Member</li>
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
                        <h3 class="box-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Data Member</h3>
                        <div class="form-group m-b-2 text-right" style="margin-top: -20px; margin-bottom: -5px;">
                            <button type="button" onclick="window.open('{{ route('member.print') }}', '_blank')" class="btn btn-primary">
                                <i class="fa fa-print"></i> All Member
                            </button>
                            <button type="button" onclick="tambahMember()" class="btn btn-info"><i class="fa fa-plus"></i> Tambah Member</button>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example2" class="table table-bordered table-striped" id="dataTable" width="115%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Member</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Tgl Bergabung</th>
                                    <th>Terakhir Login</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($member as $index)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $index->kode_member }}</td>
                                        <td>{{ $index->nik }}</td>
                                        <td>{{ $index->name }}</td>
                                        <td>{{ $index->username }}</td>
                                        <td>
                                            @if($index->created_at)
                                                {{ \Carbon\Carbon::parse($index->created_at)->format('d-m-Y') }}
                                            @else
                                                Belum Login
                                            @endif
                                        </td>
                                        <td>
                                            @if($index->terakhir_login)
                                                {{ \Carbon\Carbon::parse($index->terakhir_login)->format('d-m-Y ( H:i:s )') }}
                                            @else
                                                Belum Login
                                            @endif
                                        </td>
                                        <td>
                                            <!-- Show Button --> 
                                            <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalShow{{ $index->id }}">   <i class="fa fa-eye"></i></button>
                                            <!-- Edit Button --> 
                                            <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEdit{{ $index->id }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <!-- Delete Button -->
                                            <form action="{{ route('member.destroy', $index->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="modalEdit{{ $index->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Edit Member ( {{ $index->kode_member }} - {{ $index->name }} )
                                                    </h4>
                                                </div>
                                                <form action="{{ route('member.update', $index->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Kode Member <small style="color: red;">* Otomatis Terisi ( Tidak dapat diubah )</small></label>
                                                            <input type="text" class="form-control" name="kode_member" value="{{ $index->kode_member }}" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Nama Lengkap</label>
                                                            <input type="text" class="form-control" name="name" value="{{ $index->name }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Nama Pengguna</label>
                                                            <input type="text" class="form-control" name="username" value="{{ $index->username }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Kata Sandi</label>
                                                            <input type="password" class="form-control" name="password">
                                                            <small>Kosongkan jika tidak ingin mengubah kata sandi</small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Role</label>
                                                            <select class="form-control" name="role" required>
                                                                <option value="admin" {{ $index->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                                <option value="customer" {{ $index->role == 'customer' ? 'selected' : '' }}>Customer</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>NIK <small style="color: red;">* Wajib Diisi</small></label>
                                                            <input type="text" class="form-control" name="nik" value="{{ $index->nik }}" maxlength="16" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Alamat</label>
                                                            <input type="text" class="form-control" name="alamat" value="{{ $index->alamat }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>No. Telepon</label>
                                                            <input type="text" class="form-control" name="no_tlp" value="{{ $index->no_tlp }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Jenis Kelamin</label>
                                                            <select class="form-control" name="jenis_kelamin" required>
                                                                <option value="Laki-laki" {{ $index->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                                <option value="Perempuan" {{ $index->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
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
                                    <!-- Show Edit -->
                                    <div class="modal fade" id="modalShow{{ $index->id }}">
                                        <div class="modal-dialog">
                                            <div class="modal-content" style="border-radius: 5px;">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span></button>
                                                        <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                                                        Detaill Member ( {{ $index->kode_member }} - {{ $index->name }} )
                                                    </h4>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Kode Member     :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->kode_member }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>NIK :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->nik }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Nama Lengkap    :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->name }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Nama Pengguna   :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->username }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Kata Sandi  :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->password ? '********' : 'Tidak ada kata sandi' }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Role    :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->role }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Alamat  :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p >{{ $index->alamat }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>No. Telepon :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ $index->no_tlp }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Jenis Kelamin   :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p >{{ $index->jenis_kelamin }}</p>
                                                                </div>
                                                            </div>

                                                            <div class="row mb-3">
                                                                <div class="col-md-4">
                                                                    <strong>Tanggal Bergabung   :</strong>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <p>{{ \Carbon\Carbon::parse($index->created_at)->format('d-m-Y') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer d-flex justify-content-between">
                                                                <a href="{{ route('member.cetak', $index->id) }}" class="btn btn-outline-primary" target="_blank">
                                                                    <i class="fa fa-print"></i> Cetak Member
                                                                </a>
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                    <i class="fa fa-sign-in"></i> Tutup
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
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
<div class="modal fade" id="modalTambahMember">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 5px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">Tambah Member</h4>
            </div>
            <form action="{{ route('member.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode Anggota <small style="color: red;">* Otomatis Terisi</small></label>
                        <input type="text" class="form-control" name="kode_member" value="{{ $kodeAnggota }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>NIK <small style="color: red;">* Wajib diisi 16 Huruf</small></label>
                        <input type="text" class="form-control" placeholder="Masukan NIK" name="nik" maxlength="16" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap <small style="color: red;">* Wajib diisi</small></label>
                        <input type="text" class="form-control" placeholder="Masukan Nama Lengkap" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Pengguna <small style="color: red;">* Wajib diisi</small></label>
                        <input type="text" class="form-control" placeholder="Masukan Nama Pengguna" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Kata Sandi <small style="color: red;">* Wajib diisi</small></label>
                        <input type="password" class="form-control" placeholder="Masukan Kata Sandi" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon <small style="color: red;">* Wajib diisi</small></label>
                        <input type="text" class="form-control" placeholder="Masukan Nomor Telepon" name="no_tlp" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin <small style="color: red;">* Wajib diisi</small></label>
                        <select class="form-control" name="jenis_kelamin" required>
                            <option disabled selected>-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Alamat <small style="color: red;">* Wajib diisi</small></label>
                        <textarea class="form-control" style="resize: none; height: 70px;" name="alamat" required></textarea>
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
    function tambahMember() {
        $('#modalTambahMember').modal('show');
    }
</script>
@endsection
