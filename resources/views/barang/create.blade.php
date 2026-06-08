@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h3 class="mb-0">Tambah Data Barang</h3>
    </div>

<div class="card-body">

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>

              @foreach($kategori as $key => $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>Stok Minimum</label>
            <input type="number" name="stok_minimum" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</div>

@endsection
