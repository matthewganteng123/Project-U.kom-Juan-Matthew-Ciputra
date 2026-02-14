<?php

namespace App\Http\Controllers;
use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anggota = Anggota::all();
        return view('lihat_anggota', compact('anggota'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambah_anggota');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama' => 'required',
        'email' => 'required',
        'password' => 'required',
        'no_telp' => 'required',
        'alamat' => 'required',
        'status_aktif' => 'required'
    ]);

    Anggota::create($request->only([
    'nama',
    'email',
    'password',
    'no_telp',
    'alamat',
    'status_aktif'
]));


    return redirect()->route('anggota.index')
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
        $anggota = Anggota::findOrFail($id);
        return view('edit_anggota', compact('anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'password' => 'required',
            
        ]);

        $anggota = Anggota::findOrFail($id);
        $anggota->update($request->only([
            'nama',
            'email',
            'password',
            
        ]));

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diupdate');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = anggota::findOrFail($id);
        $buku->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggotarhasil dihapus');
    }
}
