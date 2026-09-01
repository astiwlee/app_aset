<h3> Form Lokasi</h3>
<form action="{{route('lokasi.store')}}" method="post">
@csrf
<label> Nama Lokasi</label>
<input type="text" name="nama_lokasi">
<br>
<label>Ruangan</label>
<input type="text" name="ruangan">
<br>
<label>keterangan</label>
<textarea name="keterangan"></textarea>
<br>

<button type="submit">Simpan</button>
</form>