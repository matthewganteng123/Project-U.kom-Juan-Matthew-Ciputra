<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use App\Models\Anggota;

class DashboardController extends Controller
{
    public function index()
{
    $totalBuku = \App\Models\Buku::count();
    $totalAnggota = \App\Models\User::count();
    
    // Tambahkan ini:
    try {
        $totalPeminjaman = \App\Models\Peminjaman::count();
    } catch (\Exception $e) {
        $totalPeminjaman = 0; // Jaga-jaga kalau tabel belum ada
    }

    return view('dashboard', compact('totalBuku', 'totalAnggota', 'totalPeminjaman'));
}
}
