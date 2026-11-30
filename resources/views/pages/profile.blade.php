<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
</head>
<body>

<nav>
        <a href="/home">Beranda</a> |
        <a href="/about">About</a> |
        <a href="/profile">Profile</a>
    </nav>


    <h1>Profil Mahasiswa</h1>

    <p>Nama: {{$nama}} </p>
    <p>NIM:  {{$nim}}</p>
    <p>Kelas:  {{$kelas}}</p>
    <p>status: {{$status}}</p>

    @if ($status === 'aktif')
    <p>Mahasiswa aktif</p>
    @else
    <p>Mahaasiswa tidak aktif</p>
    @endif

</body>
</html>
