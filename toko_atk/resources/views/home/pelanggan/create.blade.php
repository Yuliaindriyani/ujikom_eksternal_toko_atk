@extends('layouts.master')
@section('title', 'Tambah Pelanggan')

@section('content')

<div class="page-header mb-2">
    <h3 class="page-title text-purple">Tambah Pelanggan</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-gradient-primary text-white">
                <h4 class="card-title mb-0">Form Tambah Pelanggan</h4>
            </div>
            <div class="card-body">

                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf

                    <!-- Nama Pelanggan -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">Nama Pelanggan</label>
                        <input type="text" class="form-control border-purple" name="nama_pelanggan"
                               value="{{ old('nama_pelanggan') }}" placeholder="Masukkan nama pelanggan" required>
                    </div>

                    <!-- No Telepon -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">No Telepon</label>
                        <input type="text" class="form-control border-purple" name="no_telp"
                               value="{{ old('no_telp') }}" placeholder="Masukkan nomor telepon" required>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group mb-4">
                        <label class="fw-bold">Alamat</label>
                        <textarea class="form-control border-purple" name="alamat" rows="2"
                                  placeholder="Masukkan alamat" required>{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gradient-success btn-sm">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-gradient-warning btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
