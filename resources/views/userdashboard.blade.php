@extends('adminlte::page')

@section('title', 'Dashboard Anggota')

@section('content_header')
    <h1>Dashboard Anggota</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline card-primary shadow">
                <div class="card-body">
                    <h4>Selamat Datang, <strong>{{ Auth::user()->name }}</strong>!</h4>
                    <p class="text-muted">Terima kasih telah menjadi anggota aktif perpustakaan kami. Di sini Anda bisa memantau status peminjaman buku Anda.</p>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4 border-right">
                            <div class="description-block">
                                <h5 class="description-header">{{ $bukuDipinjam }}</h5>
                                <span class="description-text text-info">BUKU DIPINJAM</span>
                            </div>
                        </div>
                        <div class="col-sm-4 border-right">
                            <div class="description-block">
                                <h5 class="description-header">Aktif</h5>
                                <span class="description-text text-success">STATUS ANGGOTA</span>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="description-block">
                                <h5 class="description-header">{{ date('d M Y') }}</h5>
                                <span class="description-text">HARI INI</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-purple shadow">
                <div class="inner">
                    <h3>Katalog</h3>
                    <p>Cari Buku Favoritmu</p>
                </div>
                <div class="icon">
                    <i class="fas fa-search"></i>
                </div>
                <a href="{{ route('buku.index') }}" class="small-box-footer">
                    Lihat Koleksi <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h3 class="card-title text-bold"><i class="fas fa-info-circle mr-1"></i> Informasi Peminjaman</h3>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Maksimal peminjaman adalah <strong>2 buku</strong> per orang.</li>
                        <li>Durasi peminjaman maksimal selama <strong>7 hari</strong>.</li>
                        <li>Keterlambatan pengembalian akan dikenakan denda sesuai ketentuan.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
    <style>
        .bg-purple { background-color: #6f42c1 !important; color: white !important; }
        .description-block { padding: 10px; }
        .description-header { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
    </style>
@stop