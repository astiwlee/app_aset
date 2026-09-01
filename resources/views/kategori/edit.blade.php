<h2>Edit Kategori</h2>

<form action="{{ route('kategori.update', $category->categories_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Nama Kategori:</label><br>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
    </div>
    <br>
    <div>
        <label for="description">Deskripsi:</label><br>
        <textarea id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
    </div>
    <br>
    <button type="submit">Update</button>
    <a href="{{ route('kategori.index') }}">Batal</a>
</form>