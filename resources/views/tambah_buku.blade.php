@extends('adminlte::page')

@section('title', 'Tambah Buku')

@section('content_header')
    <h1>Input Buku Baru</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-ban"></i> Ups! Ada kesalahan:</h5>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Form Data Katalog</h3>
                </div>

                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="judul_buku">Judul Buku</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                </div>
                                <input type="text" name="judul_buku" id="judul_buku" class="form-control" 
                                       placeholder="Masukkan judul buku" value="{{ old('judul_buku') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="penulis">Penulis</label>
                                    <input type="text" name="penulis" id="penulis" class="form-control" 
                                           placeholder="Nama penulis" value="{{ old('penulis') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="penerbit">Penerbit</label>
                                    <input type="text" name="penerbit" id="penerbit" class="form-control" 
                                           placeholder="Nama penerbit" value="{{ old('penerbit') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun">Tahun Terbit</label>
                                    <input type="number" name="tahun" id="tahun" class="form-control" 
                                           placeholder="Contoh: 2024" value="{{ old('tahun') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stok_buku">Stok Buku</label>
                                    <div class="input-group">
                                        <input type="number" name="stok_buku" id="stok_buku" class="form-control" 
                                               placeholder="Jumlah stok" value="{{ old('stok_buku') }}" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Pcs</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Koleksi
                        </button>
                        <a href="{{ route('buku.index') }}" class="btn btn-default float-right px-4">
                            <i class="fas fa-undo mr-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop