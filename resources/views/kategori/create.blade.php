<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
</head>
<body>

<h1>Tambah Kategori</h1>

<form action="{{ route('kategori.store') }}" method="POST">

    @csrf

    <label>Nama Kategori</label>
    <br>
    <input type="text" name="name">

    <br><br>

    <label>Deskripsi</label>
    <br>
    <textarea name="description" rows="5" cols="40"></textarea>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

<br>

<a href="{{ route('kategori.index') }}">
    Kembali
</a>

</body>
</html>