@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Data Barang</h3>

            <a href="{{ route('barang.create') }}" class="btn btn-danger">
                Tambah Data
            </a>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($barang as $key => $b)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $b->kode_barang }}</td>
                        <td>{{ $b->nama_barang }}</td>
                        <td>{{ $b->satuan }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>{{ $b->stok_minimum }}</td>
                        <td>
                            <a href="{{ route('barang.edit',$b->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('barang.destroy',$b->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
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
@endsection