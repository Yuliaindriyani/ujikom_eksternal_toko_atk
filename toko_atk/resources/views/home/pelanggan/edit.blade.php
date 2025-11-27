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

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Form Edit Pelanggan</h4>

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

                    <button type="submit" class="btn btn-success btn-sm">Update</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-warning btn-sm">Kembali</a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
