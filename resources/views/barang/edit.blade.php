@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">Edit Data Barang</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Kode Barang</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $barang->kode_barang }}"
                           readonly>
                </div>

                <div class="form-group mb-3">
                    <label>Nama Barang</label>
                    <input type="text"
                           name="nama_barang"
                           class="form-control"
                           value="{{ $barang->nama_barang }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Satuan</label>
                    <input type="text"
                           name="satuan"
                           class="form-control"
                           value="{{ $barang->satuan }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Stok</label>
                    <input type="number"
                           name="stok"
                           class="form-control"
                           value="{{ $barang->stok }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Stok Minimum</label>
                    <input type="number"
                           name="stok_minimum"
                           class="form-control"
                           value="{{ $barang->stok_minimum }}"
                           required>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('barang.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection