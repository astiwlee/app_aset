@extends('template.layout')

@section('title', 'Tambah Asset')

@section('content')

<div class="row">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Tambah Asset</h3>
            </div>

            <form action="{{ route('assets.store') }}" method="POST">

                @csrf

                <div class="card-body">

                    {{-- Error Validation --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    {{-- Code --}}
                    <div class="form-group">
                        <label for="code">Code</label>

                        <input
                            type="text"
                            id="code"
                            name="code"
                            class="form-control"
                            value="{{ old('code') }}"
                            placeholder="Masukkan code asset"
                        >
                    </div>


                    {{-- Name --}}
                    <div class="form-group">
                        <label for="name">Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama asset"
                        >
                    </div>


                    {{-- Quantity --}}
                    <div class="form-group">
                        <label for="quantity">Quantity</label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            class="form-control"
                            value="{{ old('quantity') }}"
                            placeholder="Masukkan jumlah asset"
                        >
                    </div>


                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status">Status</label>

                        <select
                            name="status"
                            id="status"
                            class="form-control"
                        >

                            <option value="Good"
                                {{ old('status') == 'Good' ? 'selected' : '' }}>
                                Good
                            </option>

                            <option value="Damaged"
                                {{ old('status') == 'Damaged' ? 'selected' : '' }}>
                                Damaged
                            </option>

                            <option value="Lost"
                                {{ old('status') == 'Lost' ? 'selected' : '' }}>
                                Lost
                            </option>

                        </select>
                    </div>

                </div>


                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>

                    <a href="{{ route('assets.index') }}"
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