<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Asset</title>
</head>
<body>

    <h1>Tambah Asset</h1>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('assets.store') }}" method="POST">

        @csrf

        <div>
            <label>Code</label>
            <br>
            <input type="text" name="code" value="{{ old('code') }}">
        </div>

        <br>

        <div>
            <label>Name</label>
            <br>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <br>

        <div>
            <label>Quantity</label>
            <br>
            <input type="number" name="quantity" value="{{ old('quantity') }}">
        </div>

        <br>

        <div>
            <label>Status</label>
            <br>

            <select name="status">
                <option value="Good">Good</option>
                <option value="Damaged">Damaged</option>
                <option value="Lost">Lost</option>
            </select>
        </div>

        <br>

        <button type="submit">Simpan</button>

        <a href="{{ route('assets.index') }}">
            Batal
        </a>

    </form>

</body>
</html>