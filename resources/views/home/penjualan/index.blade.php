@extends('layouts.master')
@section('content')

   <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-package-variant menu-icon"></i>
            </span> Penjualan
        </h3>
    </div>

<div class="content-wrapper">

    <!-- HEADER -->
    <div class="content-header mb-4">
        <div class="container-fluid">
            <h2 class="mb-2">Data Penjualan</h2>
            <a href="{{ route('penjualan.create') }}" class="btn btn-gradient-primary btn-sm mb-3"><i class="fa fas-solid fa-plus"></i>  Tambah Penjualan</a>
        </div>
    </div>

    <!-- CONTENT -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center">
                                <thead class="text-center text-white" style="background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);">
                                    <tr>
                                        <th>Id</th>
                                        <th>No Nota</th>
                                        <th>Pelanggan</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga (Rp)</th>
                                        <th>Diskon (%)</th>
                                        <th>Bayar (Rp)</th>
                                        <th>Kembalian (Rp)</th>
                                        <th>Status</th>
                                        <th>Kasir</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($penjualan as $p)
                                        <tr>
                                            <td>{{ $p->id }}</td>
                                            <td>{{ $p->no_nota }}</td>
                                            <td>{{ $p->pelanggan ? $p->pelanggan->nama_pelanggan : 'Umum' }}</td>
                                            <td>{{ $p->produk ? $p->produk->nama_produk : '-' }}</td>
                                            <td>{{ $p->jumlah }}</td>
                                            <td>{{ number_format($p->harga, 0, ',', '.') }}</td>
                                            <td>{{ $p->diskon }}%</td>
                                            <td>{{ number_format($p->bayar, 0, ',', '.') }}</td>
                                            <td>{{ number_format($p->kembalian, 0, ',', '.') }}</td>
                                            <td>
                                                @if($p->status == 'Lunas')
                                                    <span class="badge badge-success">Lunas</span>
                                                @else
                                                    <span class="badge badge-danger">Belum Lunas</span>
                                                @endif
                                            </td>
                                            <td>{{ $p->kasir ? $p->kasir->name : '-' }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('penjualan.edit', $p->id) }}" class="btn btn-warning btn-sm"><i class="fa fas-solid fa-edit"></i> Edit</a>

                                                <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa fas-solid fa-trash"></i> Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center">Data penjualan kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

@endsection
