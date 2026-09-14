@extends('template.layout')

@section('title', 'Kategori')

@section('content')

<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    Data Kategori
                </h3>

                <div class="card-tools">

                    <a href="{{ route('kategori.create') }}"
                       class="btn btn-primary btn-sm">

                        <i class="fas fa-plus"></i>
                        Tambah Kategori

                    </a>

                </div>

            </div>


            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th width="180px">Aksi</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($categories as $category)

                        <tr>

                            <td>
                                {{ $category->categories_id }}
                            </td>

                            <td>
                                {{ $category->name }}
                            </td>

                            <td>
                                {{ $category->description }}
                            </td>

                            <td>

                                {{-- Edit --}}
                                <a href="{{ route('kategori.edit', $category->categories_id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>


                                {{-- Delete --}}
                                <form
                                    action="{{ route('kategori.destroy', $category->categories_id) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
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