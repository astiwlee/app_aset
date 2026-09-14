@extends('template.layout')

@section('title', 'Data Lokasi')

@section('content')

<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Data Lokasi
                </h3>

                <div class="card-tools">

                    <a href="{{ route('lokasi.create') }}"
                       class="btn btn-primary btn-sm">

                        <i class="fas fa-plus"></i>
                        Tambah Lokasi

                    </a>

                </div>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi</th>
                            <th>Ruangan</th>
                            <th>Keterangan</th>
                            <th width="160px">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($lokasi as $l)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $l->nama_lokasi }}</td>

                            <td>{{ $l->ruangan }}</td>

                            <td>{{ $l->keterangan }}</td>

                            <td>

                                <a href="{{ route('lokasi.edit', $l->lokasi_id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <form
                                    action="{{ route('lokasi.destroy', $l->lokasi_id) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus lokasi ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">

                                        <i class="fas fa-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection