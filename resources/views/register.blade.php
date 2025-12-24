<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('assets/dist/img/logo_app.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Register</title>
</head>
<body id="bg-login">
    <div class="form-login">
        <h2>Daftar Perpus</h2>
        <form method="post" action="{{ route('register') }}">
            @csrf
            <div>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama Lengkap" required>
                @error('name')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control" placeholder="Username" required>
                @error('username')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                @error('password')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>

            <div>
                <input type="text" id="nik" name="nik" value="{{ old('nik') }}" class="form-control" placeholder="NIK" required>
                @error('nik')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <textarea id="alamat" name="alamat" class="form-control" placeholder="Alamat" required>{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <input type="text" id="no_tlp" name="no_tlp" value="{{ old('no_tlp') }}" class="form-control" placeholder="No Telepon" required>
                @error('no_tlp')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                    <option value="">Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Daftar</button>
            <p>Atau</p>
            <a href="{{ route('login') }}" class="login-button">Sudah Mempunyai Akun? Login</a>
        </form>
    </div>
</body>
</html>
