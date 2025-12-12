<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class ProdukController extends Controller
{
    public function index()
    {
        $produks = DB::table('produk')->get();
        return view('produk.index', compact('produks'));
    }

    public function search(Request $request)
    {
        $keyword = $request->keyword ?? '';
        $id_kategori = $request->id_kategori;
        
        $produk = DB::table('produk')
            ->where('produk.nama', 'LIKE', '%'.$keyword.'%')
            ->leftJoin('kategori', 'produk.id_kategori', '=', 'kategori.id');

        if ($id_kategori) {
            $produk = $produk->where('id_kategori', $id_kategori);
        }
        
        $produks = $produk->get();
        
        return view('produk.index', compact('produks'));
    }

    public function show($id)
    {
        $produk = DB::table('produk')
            ->select('id', 'nama', 'harga_jual', 'harga_beli')  // Fixed typo: hrga_beli
            ->where('id', $id)
            ->first();
        
        return view('produk.show', compact('produk'));
    }

    public function store(Request $request)
    {
        DB::table('produk')->insert([
            'nama' => 'Indomie Rebus',
            'id_kategori' => 1,
            'qty' => 0,
            'harga_beli' => 2200,
            'harga_jual' => 2700,
        ]);
        
        return redirect()->route('produk.index');
    }

    public function update(Request $request, $id)
    {
        DB::table('produk')->where('id', $id)->update([
            'id_kategori' => 2  
        ]);
        
        return redirect()->route('produk.index');
    }

    public function create()
    {
        $katagoris = [];
        return view('produk.create', compact('katagoris'));

    }

}