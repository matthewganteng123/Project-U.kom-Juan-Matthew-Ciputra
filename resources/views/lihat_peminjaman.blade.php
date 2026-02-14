@extends('adminlte::page')

@section('title', 'Daftar Peminjaman')

@section('content_header')
    <h1>Data Peminjaman Buku</h1>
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

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">List Transaksi Peminjaman</h3>
            <div class="card-tools">
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Peminjaman
                </a>
            </div>
        </div>
        
        <div class="card-body p-0"> <table class="table table-hover table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 50px" class="text-center">No</th>
                        <th>Judul Buku</th>
                        <th class="text-center">Tanggal Pinjam</th>
                        <th class="text-center">Tanggal Kembali</th>
                        <th style="width: 150px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <span class="text-bold text-primary">{{ $item->judul_buku }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-warning">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('peminjaman.edit', $item->id_peminjaman) }}" 
                                       class="btn btn-warning btn-sm" title="Edit Data">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('peminjaman.destroy', $item->id_peminjaman) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-info-circle fa-2x mb-2"></i><br>
                                Data peminjaman belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer clearfix">
            
            {{-- $peminjaman->links() --}}
        </div>
    </div>
</div>
@stop

@section('css')
    <style>
        .table th { vertical-align: middle !important; }
        .table td { vertical-align: middle !important; }
    </style>
@stop