@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">Tambah Kategori</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                   <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control">
                </div>
         <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    @endsection  