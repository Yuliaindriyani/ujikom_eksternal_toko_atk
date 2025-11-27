@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="row">

            <!-- Card Total User -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total User</h6>
                        <h4 class="mb-3">{{ $totalUser ?? 0 }}</h4>
                        <p class="mb-0 text-muted">Jumlah user / admin</p>
                    </div>
                </div>
            </div>

            <!-- Card Total Pelanggan -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Pelanggan</h6>
                        <h4 class="mb-3">{{ $totalPelanggan ?? 0 }}</h4>
                        <p class="mb-0 text-muted">Jumlah semua pelanggan</p>
                    </div>
                </div>
            </div>

            <!-- Card Total Produk -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Produk</h6>
                        <h4 class="mb-3">{{ $totalProduk ?? 0 }}</h4>
                        <p class="mb-0 text-muted">Jumlah semua produk yang tersedia</p>
                    </div>
                </div>
            </div>

            <!-- Card Total Penjualan -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Penjualan</h6>
                        <h4 class="mb-3">{{ $totalPenjualan ?? 0 }}</h4>
                        <p class="mb-0 text-muted">Jumlah transaksi penjualan</p>
                    </div>
                </div>
            </div>

            <!-- Recent Penjualan Table -->
            <div class="col-md-12">
                <h5 class="mb-3">Recent Penjualan</h5>
                <div class="card tbl-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0">
                                <thead>
                                    <tr>
                                        <th>No Nota</th>
                                        <th>Produk</th>
                                        <th>Pelanggan</th>
                                        <th>User</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPenjualan ?? [] as $p)
                                        <tr>
                                            <td>{{ $p->no_nota }}</td>
                                            <td>{{ $p->produk->nama_produk ?? '-' }}</td>
                                            <td>{{ $p->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                            <td>{{ $p->user->name ?? '-' }}</td>
                                            <td>{{ $p->jumlah }}</td>
                                            <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                            <td>
                                                @if($p->status == 'Lunas')
                                                    <span class="badge bg-success">Lunas</span>
                                                @else
                                                    <span class="badge bg-warning">Belum Lunas</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data penjualan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Penjualan Terakhir -->
            <div class="col-md-12">
                <h5 class="mb-3">Detail Penjualan Terakhir</h5>
                <div class="card tbl-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0">
                                <thead>
                                    <tr>
                                        <th>No Nota</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($totalDetailPenjualan ?? [] as $dp)
                                        <tr>
                                            <td>{{ $dp->penjualan->no_nota ?? '-' }}</td>
                                            <td>{{ $dp->produk->nama_produk ?? '-' }}</td>
                                            <td>{{ $dp->jumlah }}</td>
                                            <td>Rp {{ number_format($dp->harga, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($dp->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada detail penjualan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tambahkan diagram atau chart jika sudah ada data JS -->
            <div class="col-md-12">
                <h5 class="mb-3">Pendapatan Hari Ini</h5>
                <div class="card">
                    <div class="card-body">
                        <h6>Total Pendapatan: Rp {{ number_format($totalPendapatanHariIni ?? 0, 0, ',', '.') }}</h6>
                        <div id="income-overview-chart"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
