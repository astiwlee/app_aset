<h1>Data Asset</h1>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Aksi</th>
            <th>Tambah Asset</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($assets as $asset)
        <tr>
            <td>{{ $asset->aset_id }}</td>
            <td>{{ $asset->code }}</td>
            <td>{{ $asset->name }}</td>
            <td>{{ $asset->quantity }}</td>
            <td>{{ $asset->status }}</td>

            <td>
                <a href="{{ route('assets.show', $asset->aset_id) }}">Detail</a>
                <a href="{{ route('assets.edit', $asset->aset_id) }}">Edit</a>

                <form action="{{ route('assets.destroy', $asset->aset_id) }}" 
                      method="POST" 
                      style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>

            <td>
                <a href="{{ route('assets.create') }}">Tambah Asset</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>