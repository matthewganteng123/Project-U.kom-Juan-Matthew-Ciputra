@extends('adminlte::page')

@section('title', 'Daftar Buku')

@section('content_header')
    <h1>Katalog Buku Perpustakaan</h1>
@stop

@section('content')
<div class="container-fluid">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="icon fas fa-check"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-primary shadow">
        <div class="card-header">
            <h3 class="card-title">Daftar Koleksi Buku</h3>
            <div class="card-tools">
                <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Buku Baru
                </a>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" style="width: 50px">No</th>
                            <th>Informasi Buku</th>
                            <th>Penerbit</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center" style="width: 150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $index => $item)
                            <tr>
                                <td class="text-center text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3">
                                            <i class="fas fa-book fa-2x text-secondary"></i>
                                        </div>
                                        <div>
                                            <span class="text-bold d-block">{{ $item->judul_buku }}</span>
                                            <small class="text-muted"><i class="fas fa-pen-nib fa-xs"></i> {{ $item->penulis }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->penerbit }}</td>
                                <td class="text-center">{{ $item->tahun }}</td>
                                <td class="text-center">
                                    @if($item->stok_buku <= 5)
                                        <span class="badge badge-danger">{{ $item->stok_buku }} (Hampir Habis)</span>
                                    @else
                                        <span class="badge badge-success">{{ $item->stok_buku }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('buku.edit', $item->id_buku) }}" 
                                           class="btn btn-warning btn-sm" title="Ubah Data">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('buku.destroy', $item->id_buku) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')" title="Hapus Data">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-book-open fa-3x mb-3"></i><br>
                                    Belum ada koleksi buku yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer clearfix">
            
        </div>
    </div>
</div>
@stop

@section('css')
    <style>
        .table td, .table th {
            vertical-align: middle !important;
        }
    </style>
@stop