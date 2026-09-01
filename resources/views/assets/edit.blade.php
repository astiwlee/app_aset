<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Asset</title>
</head>
<body>

    <h1>Edit Asset</h1>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('assets.update', $asset->aset_id) }}" method="POST">

        @csrf
        @method('PUT')

        <div>
            <label>Code</label>
            <br>
            <input type="text"
                   name="code"
                   value="{{ old('code', $asset->code) }}">
        </div>

        <br>

        <div>
            <label>Name</label>
            <br>
            <input type="text"
                   name="name"
                   value="{{ old('name', $asset->name) }}">
        </div>

        <br>

        <div>
            <label>Quantity</label>
            <br>
            <input type="number"
                   name="quantity"
                   value="{{ old('quantity', $asset->quantity) }}">
        </div>

        <br>

        <div>
            <label>Status</label>
            <br>

            <select name="status">
                <option value="Good"
                    {{ $asset->status == 'Good' ? 'selected' : '' }}>
                    Good
                </option>

                <option value="Damaged"
                    {{ $asset->status == 'Damaged' ? 'selected' : '' }}>
                    Damaged
                </option>

                <option value="Lost"
                    {{ $asset->status == 'Lost' ? 'selected' : '' }}>
                    Lost
                </option>
            </select>
        </div>

        <br>

        <button type="submit">Update</button>

        <a href="{{ route('assets.index') }}">
            Batal
        </a>

    </form>

</body>
</html>