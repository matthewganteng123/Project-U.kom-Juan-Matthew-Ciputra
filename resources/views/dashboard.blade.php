@extends('adminlte::page')

@section('title', 'Dashboard Perpustakaan')

@section('content_header')
    <h1>Dashboard Utama</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalBuku }}</h3>
                    <p>Total Buku</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
                <a href="{{ route('buku.index') }}" class="small-box-footer">
                    Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalAnggota }}</h3>
                    <p>Total Anggota</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('anggota.index') }}" class="small-box-footer">
                    Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3 class="text-white">{{ $totalPeminjaman }}</h3>
                    <p class="text-white">Total Peminjaman</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hand-holding"></i>
                </div>
                <a href="{{ route('peminjaman.index') }}" class="small-box-footer text-white">
                    Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>0</h3>
                    <p>Denda Belum Bayar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Informasi Sesi</h3>
                </div>
                <div class="card-body">
                    <p>Halo <strong>{{ Auth::user()->name }}</strong>, Anda login sebagai Admin.</p>
                    <p>Selamat datang di sistem manajemen <strong>Perpustakaan Sekolah Berbasis Digital</strong>. Silakan gunakan menu di samping atau pintasan di atas untuk mengelola data.</p>
                </div>
                <div class="card-footer text-muted text-sm">
                    Login terakhir: {{ now()->format('d M Y, H:i') }}
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    <style>
        /* CSS tambahan agar teks putih di kotak kuning lebih jelas */
        .text-white {
            color: #ffffff !important;
        }
    </style>
@stop

@section('js')
    <script>
        console.log('Dashboard Perpustakaan Berhasil Dimuat!');
    </script>
@stop