@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">Edit Kategori</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Nama Kategori</label>
                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           value="{{ $kategori->nama_kategori }}"
                           required>
 </div>
                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('kategori.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
@endsection