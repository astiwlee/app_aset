<table border="1">
    <tr>
        <th>no</th>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th>
            <!-- Tombol Tambah ada di Header Tabel -->
            <a href="{{ route('kategori.create') }}">
                <button type="button">+ Tambah Kategori</button>
            </a>
        </th>
    </tr>

    @foreach ($categories as $category)
        <tr>
            <td>{{ $category->categories_id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description }}</td>

            <td>
                <!-- Tombol Edit -->
                <a href="{{ route('kategori.edit', $category->categories_id) }}">
                    <button type="button">Edit</button>
                </a>

                <!-- Tombol Delete -->
                <form
                    action="{{ route('kategori.destroy', $category->categories_id) }}"
                    method="POST"
                    style="display:inline;"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>