<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Barang;
use App\Kategori;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
   
       
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kategori = Kategori::all();

    return view('barang.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect('/barang');
    }
}
