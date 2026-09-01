<h3> Form edit lokasi</h3>
<form action="{{route('lokasi.update',$lokasi->lokasi_id)}}" method="post">
    @csrf
    @method('PUT')
    <label> Nama Lokasi</label>
    <input type="text" name="nama_lokasi" value="{{$lokasi->nama_lokasi}}">
    <br>
    <label>Ruangan</label>
    <input type="text" name="ruangan" value="{{$lokasi->ruangan}}">
    <br>
    <label>keterangan</label>
    <textarea name="keterangan">{{$lokasi->keterangan}}</textarea>
    <br>
   
    <button type="submit">simpan</button>