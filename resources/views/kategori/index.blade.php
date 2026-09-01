<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    @foreach ($categories as $category)
        <tr>
            <td>{{ $category->categories_id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description }}</td>

            <td>
                <a href="{{ route('kategori.edit', $category->categories_id) }}">
                    Edit
                </a>

                <form
                    action="{{ route('kategori.destroy', $category->categories_id) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>