@extends('adminlte::page')

@section('title', 'Edit Buku')

@section('content_header')
    <h1>Edit Data Buku</h1>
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

            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Ubah Informasi Buku: <strong>{{ $buku->judul_buku }}</strong></h3>
                </div>

                <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST">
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
                                       value="{{ old('judul_buku', $buku->judul_buku) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="penulis">Penulis</label>
                                    <input type="text" name="penulis" id="penulis" class="form-control" 
                                           value="{{ old('penulis', $buku->penulis) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="penerbit">Penerbit</label>
                                    <input type="text" name="penerbit" id="penerbit" class="form-control" 
                                           value="{{ old('penerbit', $buku->penerbit) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun">Tahun Terbit</label>
                                    <input type="number" name="tahun" id="tahun" class="form-control" 
                                           value="{{ old('tahun', $buku->tahun) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stok_buku">Stok Buku</label>
                                    <div class="input-group">
                                        <input type="number" name="stok_buku" id="stok_buku" class="form-control" 
                                               value="{{ old('stok_buku', $buku->stok_buku) }}" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Pcs</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light">
                        <button type="submit" class="btn btn-warning px-4 text-white">
                            <i class="fas fa-sync-alt mr-1"></i> Update Data
                        </button>
                        <a href="{{ route('buku.index') }}" class="btn btn-default float-right px-4">
                            <i class="fas fa-undo mr-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop