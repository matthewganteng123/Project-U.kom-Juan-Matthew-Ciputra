<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buku = Buku::all();
        return view('lihat_buku', compact('buku'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambah_buku');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'judul_buku' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun' => 'required|numeric',
        'stok_buku' => 'required|numeric'
    ]);

    Buku::create($request->only([
    'judul_buku',
    'penulis',
    'penerbit',
    'tahun',
    'stok_buku'
]));


    return redirect()->route('buku.index')
                 ->with('success', 'Data buku berhasil ditambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('edit_buku', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|numeric',
            'stok_buku' => 'required|numeric'
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->only([
            'judul_buku',
            'penulis',
            'penerbit',
            'tahun',
            'stok_buku'
        ]));

        return redirect()->route('buku.index')
                     ->with('success', 'Data buku berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus');
    }
}
