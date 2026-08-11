<form
    action="{{ route('kategori.update', $category->categories_id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <label>Nama Kategori</label>
    <br>

    <input
        type="text"
        name="name"
        value="{{ $category->name }}"
    >

    <br><br>

    <label>Deskripsi</label>
    <br>

    <textarea
        name="description"
        rows="5"
        cols="40"
    >{{ $category->description }}</textarea>

    <br><br>

    <button type="submit">
        Update
    </button>
</form>