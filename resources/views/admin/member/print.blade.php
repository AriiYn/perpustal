<!DOCTYPE html>
<html>
<head>
    <title>Data Member</title>
    <link rel="stylesheet" href="{{ asset('assets/dist/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
</head>
<body onload="window.print()" style="font-family: Quicksand, sans-serif;">
    <h3 class="text-center">.:: Data Member ::.</h3><br>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Member</th>
                <th>NIK</th>
                <th>Nama Lengkap</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Bergabung</th>
            </tr>
        </thead>
        <tbody>
            @foreach($member as $index)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $index->kode_member }}</td>
                    <td>{{ $index->nik }}</td>
                    <td>{{ $index->name }}</td>
                    <td>{{ $index->alamat }}</td>
                    <td>{{ $index->no_tlp }}</td>
                    <td>{{ $index->jenis_kelamin }}</td>
                    <td>
                        @if($index->created_at)
                            {{ \Carbon\Carbon::parse($index->created_at)->format('d-m-Y') }}
                        @else
                            Belum Daftar
                        @endif
                    </td>
            @endforeach
        </tbody>
    </table>
</body>
</html>
