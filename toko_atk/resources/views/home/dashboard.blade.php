@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')

<div class="main-panel">
    <!-- Header Dashboard -->
    <div class="page-header mb-4">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-purple text-white me-2 d-flex align-items-center justify-content-center" style="width:45px; height:45px; border-radius:8px;">
                <i class="mdi mdi-view-dashboard-outline"></i>
            </span> Dashboard Penjualan
        </h3>
        <nav aria-label="breadcrumb">
            <ul class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    Overview <i class="mdi mdi-chart-areaspline text-purple"></i>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3">
        <!-- Total Penjualan Hari Ini -->
        <div class="col-lg-3 col-md-6">
            <div class="card text-white position-relative" style="background: linear-gradient(135deg,#6a11cb,#2575fc); overflow: hidden;">
                <div class="card-body">
                    <h6 class="fw-bold">Total Penjualan Hari Ini</h6>
                    <h3 class="mb-2">Rp {{ number_format($totalPenjualanHariIni ?? 0,0,',','.') }}</h3>
                    <p class="mb-0">Jumlah transaksi: {{ $jumlahTransaksiHariIni ?? 0 }}</p>
                    <div style="position:absolute;top:-20px;right:-20px;font-size:5rem;color:rgba(255,255,255,0.1)">
                        <i class="mdi mdi-cart-outline"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produk Terjual Hari Ini -->
        <div class="col-lg-3 col-md-6">
            <div class="card text-white position-relative" style="background: linear-gradient(135deg,#8e2de2,#4a00e0); overflow: hidden;">
                <div class="card-body">
                    <h6 class="fw-bold">Produk Terjual Hari Ini</h6>
                    <h3 class="mb-2">{{ $produkTerjualHariIni ?? 0 }}</h3>
                    <p class="mb-0">Total item terjual</p>
                    <div style="position:absolute;top:-20px;right:-20px;font-size:5rem;color:rgba(255,255,255,0.1)">
                        <i class="mdi mdi-package-variant"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendapatan Total -->
        <div class="col-lg-3 col-md-6">
            <div class="card text-white position-relative" style="background: linear-gradient(135deg,#6a11cb,#9b59b6); overflow: hidden;">
                <div class="card-body">
                    <h6 class="fw-bold">Pendapatan Total</h6>
                    <h3 class="mb-2">Rp {{ number_format($pendapatanTotal ?? 0,0,',','.') }}</h3>
                    <p class="mb-0">Dari seluruh transaksi</p>
                    <div style="position:absolute;top:-20px;right:-20px;font-size:5rem;color:rgba(255,255,255,0.1)">
                        <i class="mdi mdi-cash"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="col-lg-3 col-md-6">
            <div class="card text-white position-relative" style="background: linear-gradient(135deg,#9b59b6,#8e44ad); overflow: hidden;">
                <div class="card-body">
                    <h6 class="fw-bold">Total Produk</h6>
                    <h3 class="mb-2">{{ $totalProduk ?? 0 }}</h3>
                    <p class="mb-0">Produk yang tersedia</p>
                    <div style="position:absolute;top:-20px;right:-20px;font-size:5rem;color:rgba(255,255,255,0.1)">
                        <i class="mdi mdi-package-variant-closed"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Penjualan -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-purple fw-bold">History Penjualan Terbaru</h5>
                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-striped">
                            <thead class="bg-gradient-purple text-white">
                                <tr>
                                    <th>No Nota</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Total (Rp)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($historyPenjualan as $penjualan)
                                <tr>
                                    <td>{{ $penjualan->no_nota }}</td>
                                    <td>{{ \Carbon\Carbon::parse($penjualan->tgl)->format('d M Y') }}</td>
                                    <td>{{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                    <td>{{ $penjualan->produk->nama_produk ?? '-' }}</td>
                                    <td>{{ $penjualan->jumlah }}</td>
                                    <td>Rp {{ number_format(($penjualan->total ?? $penjualan->harga * $penjualan->jumlah),0,',','.') }}</td>
                                    <td>
                                        @if($penjualan->status == 'lunas')
                                            <span class="badge bg-success text-white">LUNAS</span>
                                        @else
                                            <span class="badge bg-warning text-dark">BELUM LUNAS</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada penjualan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-gradient-purple btn-sm mt-3"><i class="mdi mdi-eye"></i> Lihat Semua Penjualan</a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
