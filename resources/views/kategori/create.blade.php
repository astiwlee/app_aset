@extends('template.layout')

@section('title', 'Tambah Kategori')

@section('content')

<div class="row">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Kategori Baru</h3>
            </div>

            <form action="{{ route('kategori.store') }}" method="POST">

                @csrf

                <div class="card-body">

                    {{-- Nama Kategori --}}
                    <div class="form-group">

                        <label for="name">
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama kategori"
                            required
                        >

                    </div>


                    {{-- Deskripsi --}}
                    <div class="form-group">

                        <label for="description">
                            Deskripsi
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan deskripsi"
                        >{{ old('description') }}</textarea>

                    </div>

                </div>


                <div class="card-footer">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Simpan

                    </button>

                    <a href="{{ route('kategori.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i>
                        Batal

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection