<head>Form Lokasi</head>
<table border="1">
<thead>
    <tr>
        <th>No</th>
        <th>Nama Lokasi</th>
        <th>Ruangan</th>
        <th>Keterangan</th>
     
        <th><a href="{{route('lokasi.create')}}">Tambah Lokasi</a></th>
</tr>
</thead>
<tbody>
    @foreach ($lokasi as $l)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>{{$l->nama_lokasi}}</td>
        <td>{{$l->keterangan}}</td>
        <td>{{$l->ruangan}}</td>
        <td>
            <form action="{{route('lokasi.destroy',$l->lokasi_id)}}" method="post">
                @csrf
                @method('Delete')
                <a href="{{route('lokasi.edit',$l->lokasi_id)}}">Edit</a>
                <button type= "submit">Hapus</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
