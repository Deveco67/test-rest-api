<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();

        return response()->json($produk);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $produk = Produk::Create([
            'nama_produk' => $request->nama_produk,
            'harga' =>$request->harga,
            'stock' =>$request->stock,
        ]);

        return response ()->json([
            'message' => 'Data Produk berhasil disimpan',
            'data'=>$produk
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $produk = Produk::find($id);

    if ($produk) {
        return response()->json($produk);
    }

    return response()->json(['message' => 'Barang tidak ditemukan'], 404);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $produk = Produk::find($id);

    if ($produk) {
        $produk->update([
            'nama_produk' => $request->nama_produk ?? $produk->nama_produk,
            'harga'       => $request->harga ?? $produk->harga,
            'stock'       => $request->stock ?? $produk->stock,
        ]);

        return response()->json(['message' => 'Data berhasil diupdate!', 'data' => $produk]);
    }

    return response()->json(['message' => 'Barang gagal diupdate'], 404);
}

 public function destroy($id)
{
    $produk = Produk::find($id);

    if ($produk) {
        $produk->delete();
        return response()->json(['message' => 'Barang sudah dihapus!']);
    }

    return response()->json(['message' => 'Barang tidak ditemukan'], 404);
}
}