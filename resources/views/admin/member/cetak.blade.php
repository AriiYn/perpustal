<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <title>Cetak Kartu Member</title>
</head>
<body onload="window.print()">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 5px;">
            <div class="modal-header">
                <h4 class="modal-title" style="font-family: 'Quicksand', sans-serif; font-weight: bold;">
                    Detaill Member ( {{ $member->kode_member }} - {{ $member->name }} ) 
                    @foreach($contacts as $kontak)
                        <div  style="float: right;">
                            <img src="{{ asset('assets/dist/img/logo_app.png') }} " height="25px" width="25px" alt="">
                            {{ $kontak->nama_perpus }}
                        </div> 
                    @endforeach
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
                                <p>{{ $member->kode_member }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>NIK :</strong>
                            </div>
                            <div class="col-md-8">
                                <p>{{ $member->nik }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Nama Lengkap    :</strong>
                            </div>
                            <div class="col-md-8">
                                <p>{{ $member->name }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Username    :</strong>
                            </div>
                            <div class="col-md-8">
                                <p>{{ $member->username }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Alamat  :</strong>
                            </div>
                            <div class="col-md-8">
                                <p >{{ $member->alamat }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>No. Telepon :</strong>
                            </div>
                            <div class="col-md-8">
                                <p>{{ $member->no_tlp }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Jenis Kelamin   :</strong>
                            </div>
                            <div class="col-md-8">
                                <p >{{ $member->jenis_kelamin }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Tanggal Bergabung   :</strong>
                            </div>
                            <div class="col-md-8">
                                <p >{{ \Carbon\Carbon::parse($member->created_at)->format('d-m-Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
