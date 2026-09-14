@extends('template.layout')

@section('title', 'Tambah Lokasi')

@section('content')

<div class="row">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Lokasi</h3>
            </div>

            <form action="{{ route('lokasi.store') }}" method="POST">

                @csrf

                <div class="card-body">

                    {{-- Nama Lokasi --}}
                    <div class="form-group">

                        <label for="nama_lokasi">
                            Nama Lokasi
                        </label>

                        <input
                            type="text"
                            id="nama_lokasi"
                            name="nama_lokasi"
                            class="form-control"
                            value="{{ old('nama_lokasi') }}"
                            placeholder="Masukkan nama lokasi"
                        >

                    </div>


                    {{-- Ruangan --}}
                    <div class="form-group">

                        <label for="ruangan">
                            Ruangan
                        </label>

                        <input
                            type="text"
                            id="ruangan"
                            name="ruangan"
                            class="form-control"
                            value="{{ old('ruangan') }}"
                            placeholder="Masukkan nama ruangan"
                        >

                    </div>


                    {{-- Keterangan --}}
                    <div class="form-group">

                        <label for="keterangan">
                            Keterangan
                        </label>

                        <textarea
                            id="keterangan"
                            name="keterangan"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan keterangan"
                        >{{ old('keterangan') }}</textarea>

                    </div>

                </div>


                <div class="card-footer">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Simpan

                    </button>

                    <a href="{{ route('lokasi.index') }}"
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