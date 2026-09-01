<h2>Tambah Kategori Baru</h2>

<form action="{{ route('kategori.store') }}" method="POST">
    @csrf
    
    <div>
        <label for="name">Nama Kategori:</label><br>
        <input type="text" id="name" name="name" required placeholder="Masukkan nama kategori">
    </div>
    <br>
    <div>
        <label for="description">Deskripsi:</label><br>
        <textarea id="description" name="description" rows="4" placeholder="Masukkan deskripsi"></textarea>
    </div>
    <br>
    <button type="submit">Simpan</button>
    <a href="{{ route('kategori.index') }}">Batal</a>
</form>