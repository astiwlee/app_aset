@extends('template.layout')

@section('title', 'Data Asset')

@section('content')

<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Data Asset
                </h3>

                <div class="card-tools">

                    <a href="{{ route('assets.create') }}"
                       class="btn btn-primary btn-sm">

                        <i class="fas fa-plus"></i>
                        Tambah Asset

                    </a>

                </div>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th width="180px">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($assets as $asset)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $asset->code }}</td>

                            <td>{{ $asset->name }}</td>

                            <td>{{ $asset->quantity }}</td>

                            <td>

                                @if($asset->status == 'Good')

                                    <span class="badge badge-success">
                                        Good
                                    </span>

                                @elseif($asset->status == 'Damaged')

                                    <span class="badge badge-warning">
                                        Damaged
                                    </span>

                                @elseif($asset->status == 'Lost')

                                    <span class="badge badge-danger">
                                        Lost
                                    </span>

                                @else

                                    <span class="badge badge-secondary">
                                        {{ $asset->status }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('assets.edit', $asset->aset_id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>


                                <form
                                    action="{{ route('assets.destroy', $asset->aset_id) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus asset ini?')"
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