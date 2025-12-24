<!DOCTYPE html>
<html>
<head>
    <title>Laporan Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('assets/dist/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
</head>
<body onload="window.print()" style="font-family: Quicksand, sans-serif;">
    <h3 class="text-center">.:: Laporan Perpustakaan ::.</h3>
    @foreach($contacts as $kontak)
        <p style='font-size: 12px;' class='text-center'>{{ $kontak->alamat_perpus }}
            <br> Email : {{ $kontak->email_perpus }} | Nomor Telpon : {{ $kontak->no_tlp }}
        </p>
    @endforeach
    <br>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Member</th>
                <th>Judul Buku</th>
                <th>Tanggal Peminjaman</th>
                <th>Tanggal Pengembalian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $data)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $data->user->name ?? '-' }}</td> <!-- Menampilkan nama member dari relasi user -->
                <td>{{ $data->buku->judul_buku ?? '-' }}</td> <!-- Menampilkan judul buku dari relasi buku -->
                <td>{{ \Carbon\Carbon::parse($data->tanggal_peminjaman)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($data->tanggal_pengembalian)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <p style='font-size: 12px;' class='text-center'>
        @if(request()->has('tanggal_peminjaman'))
            Laporan Perpustakaan Berdasarkan Tanggal Peminjaman ( {{ \Carbon\Carbon::parse(request('tanggal_peminjaman'))->format('d-m-Y') }} )
        @elseif(request()->has('tanggal_pengembalian'))
            Laporan Perpustakaan Berdasarkan Tanggal Pengembalian ( {{ \Carbon\Carbon::parse(request('tanggal_pengembalian'))->format('d-m-Y') }} )
        @elseif(request()->has('nama_member'))
            Laporan Perpustakaan Berdasarkan Nama Member ( {{ request('nama_member') }} )
        @else
            Laporan Perpustakaan
        @endif
    </p>
</body>
</html>
