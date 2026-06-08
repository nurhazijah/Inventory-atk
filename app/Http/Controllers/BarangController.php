<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Barang;
<<<<<<< HEAD
use App\Kategori;
=======
>>>>>>> 423d314134825ba20a4cefc2cfb93b764e4bff8e

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
<<<<<<< HEAD
        return view('barang.index', compact('barang'));
   
       
=======

        return view('barang.index', compact('barang'));
>>>>>>> 423d314134825ba20a4cefc2cfb93b764e4bff8e
    }

    public function create()
    {
        $kategori = Kategori::all();

    return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
{
    $lastBarang = Barang::latest('id')->first();

    if ($lastBarang) {
        $lastNumber = (int) substr($lastBarang->kode_barang, 3);
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }

    $kodeBarang = 'BRG' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    
    Barang::create([
    'kode_barang'   => $kodeBarang,
    'kategori_id'   => $request->kategori_id,
    'nama_barang'   => $request->nama_barang,
    'satuan'        => $request->satuan,
    'stok'          => $request->stok,
    'stok_minimum'  => $request->stok_minimum,
]);

    return redirect('/barang');
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'satuan'      => $request->satuan,
            'stok'       => $request->stok,
            'stok_minimum' => $request->stok_minimum,
        ]);

        return redirect('/barang');

    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect('/barang');
    }
}