@extends('layouts.master')
@section('title', 'Tambah Produk')
@section('content')

<div class="content-wrapper">

    <!-- Header -->
    <div class="page-header mb-2 mt-0">
        <h3 class="page-title text-purple">Tambah Produk</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah</li>
            </ol>
        </nav>
    </div>

    <!-- Form Tambah Produk -->
    <div class="row mt-0">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <h4 class="card-title mb-0">Form Tambah Produk</h4>
                </div>
                <div class="card-body p-3">

                    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Photo -->
                        <div class="form-group mb-3">
                            <label for="photo" class="fw-bold">Photo Produk</label>
                            <input type="file" class="form-control border-purple" name="photo" id="photo" required>
                            @error('photo')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Nama Produk -->
                        <div class="form-group mb-3">
                            <label for="nama_produk" class="fw-bold">Nama Produk</label>
                            <input type="text" class="form-control border-purple" name="nama_produk" id="nama_produk"
                                   value="{{ old('nama_produk') }}" placeholder="Masukkan nama produk" required>
                            @error('nama_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="form-group mb-3">
                            <label for="stok" class="fw-bold">Stok</label>
                            <input type="number" class="form-control border-purple" name="stok" id="stok"
                                   value="{{ old('stok') }}" placeholder="Masukkan jumlah stok" required>
                            @error('stok')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div class="form-group mb-4">
                            <label for="harga" class="fw-bold">Harga</label>
                            <input type="number" class="form-control border-purple" name="harga" id="harga"
                                   value="{{ old('harga') }}" placeholder="Masukkan harga produk" required>
                            @error('harga')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gradient-success btn-sm">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('produk.index') }}" class="btn btn-gradient-warning btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
