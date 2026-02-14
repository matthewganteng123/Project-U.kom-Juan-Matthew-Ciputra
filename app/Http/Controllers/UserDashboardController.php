<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        // Hitung buku yang sedang dipinjam oleh user ini berdasarkan email
        $totalPinjam = Peminjaman::where('email', $user->email)->count();

        // Ambil 3 buku terbaru sebagai rekomendasi buat user
        $bukuTerbaru = Buku::latest()->take(3)->get();

        return view('userdashboard', compact('totalPinjam', 'bukuTerbaru'));
    }
}