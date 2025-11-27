@extends('layouts.master')
@section('title', 'Tambah Kasir')

@section('content')

<div class="page-header mb-2">
    <h3 class="page-title text-purple">Tambah Kasir</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('kasir.index') }}">Kasir</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah</li>
        </ol>
    </nav>
</div>

<!-- Tampilkan error validasi -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-gradient-primary text-white">
                <h4 class="card-title mb-0">Form Tambah Kasir</h4>
            </div>
            <div class="card-body">

                <form action="{{ route('kasir.store') }}" method="POST">
                    @csrf

                    <!-- Nama Kasir -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">Nama Kasir</label>
                        <input type="text" class="form-control border-purple @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name') }}" placeholder="Masukkan nama kasir" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">Email</label>
                        <input type="email" class="form-control border-purple @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">Password</label>
                        <input type="password" class="form-control border-purple @error('password') is-invalid @enderror"
                               name="password" placeholder="Masukkan password" required>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group mb-4">
                        <label class="fw-bold">Konfirmasi Password</label>
                        <input type="password" class="form-control border-purple"
                               name="password_confirmation" placeholder="Masukkan kembali password" required>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gradient-success btn-sm">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('kasir.index') }}" class="btn btn-gradient-warning btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
