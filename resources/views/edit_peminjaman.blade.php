@extends('adminlte::page')

@section('title', 'Edit Peminjaman')

@section('content_header')
    <h1>Edit Transaksi Peminjaman</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-ban"></i> Ups! Terjadi kesalahan:</h5>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-hand-holding mr-1"></i> 
                        Update Data Pinjam: <strong>{{ $peminjaman->judul_buku }}</strong>
                    </h3>
                </div>

                <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="form-group">
                            <label for="judul_buku">Judul Buku</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                </div>
                                <input type="text" name="judul_buku" id="judul_buku" class="form-control" 
                                       value="{{ old('judul_buku', $peminjaman->judul_buku) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        </div>
                                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" 
                                               value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_kembali">Tanggal Kembali</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                        </div>
                                        <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control" 
                                               value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light">
                        <button type="submit" class="btn btn-warning px-4 text-white">
                            <i class="fas fa-save mr-1"></i> Update Transaksi
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-default float-right px-4">
                            <i class="fas fa-undo mr-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop