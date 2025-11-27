@extends('layouts.master')
@section('title', 'Edit Pelanggan')

@section('content')

<div class="page-header">
    <h3 class="page-title">Edit Pelanggan</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

    <div class="row mt-0">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <h4 class="card-title mb-0">Form Edit Pelanggan</h4>
                </div>
                <div class="card-body p-4">

                <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" class="form-control" name="nama_pelanggan"
                            value="{{ $pelanggan->nama_pelanggan }}" required>
                    </div>

                    <div class="form-group">
                        <label>No Telepon</label>
                        <input type="text" class="form-control" name="no_telp"
                            value="{{ $pelanggan->no_telp }}" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea class="form-control" name="alamat" rows="2" required>{{ $pelanggan->alamat }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-gradient-success btn-sm"><i class="fa fas-solid fa-save"></i> Update </button>
                     <a href="{{ route('pelanggan.index') }}" class="btn btn-gradient-warning btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
