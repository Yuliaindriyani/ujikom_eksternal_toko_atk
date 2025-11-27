@extends('layouts.master')
@section('title', 'Edit Produk')
@section('content')

<div class="content-wrapper">

    <!-- Header -->
    <div class="page-header mb-2 mt-n3">
        <h3 class="page-title text-purple">Edit Produk</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Form Edit Produk -->
    <div class="row mt-0">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <h4 class="card-title mb-0">Form Edit Produk</h4>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Photo -->
                        <div class="form-group mb-3">
                            <label for="photo" class="fw-bold">Photo Produk</label>
                            @if($produk->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('image/' . $produk->photo) }}" alt="photo" class="img-thumbnail" width="150">
                                </div>
                            @endif
                            <input type="file" class="form-control border-purple" name="photo" id="photo">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                            @error('photo')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Nama Produk -->
                        <div class="form-group mb-3">
                            <label for="nama_produk" class="fw-bold">Nama Produk</label>
                            <input type="text" class="form-control border-purple" name="nama_produk" id="nama_produk"
                                   value="{{ old('nama_produk', $produk->nama_produk) }}" placeholder="Masukkan nama produk" required>
                            @error('nama_produk')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="form-group mb-3">
                            <label for="stok" class="fw-bold">Stok</label>
                            <input type="number" class="form-control border-purple" name="stok" id="stok"
                                   value="{{ old('stok', $produk->stok) }}" placeholder="Masukkan jumlah stok" required>
                            @error('stok')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div class="form-group mb-4">
                            <label for="harga" class="fw-bold">Harga</label>
                            <input type="number" class="form-control border-purple" name="harga" id="harga"
                                   value="{{ old('harga', $produk->harga) }}" placeholder="Masukkan harga produk" required>
                            @error('harga')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gradient-success btn-sm">
                                <i class="fa fas-solid fa-save"></i> Update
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
