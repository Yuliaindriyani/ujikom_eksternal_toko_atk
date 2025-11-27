@extends('layouts.master')
@section('title', 'Edit Kasir')

@section('content')

<div class="page-header mb-2">
    <h3 class="page-title text-purple">Edit Kasir</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('kasir.index') }}">Kasir</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
            <div class="card-header bg-gradient-purple text-white">
                <h4 class="card-title mb-0">Form Edit Kasir</h4>
            </div>
            <div class="card-body">

                <form action="{{ route('kasir.update', $kasir->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Kasir -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">Nama Kasir</label>
                        <input type="text" class="form-control border-purple @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name', $kasir->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group mb-3">
                        <label class="fw-bold">Email</label>
                        <input type="email" class="form-control border-purple @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email', $kasir->email) }}" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password (opsional) -->
                    <div class="form-group mb-4">
                        <label class="fw-bold">Password (opsional)</label>
                        <input type="password" class="form-control border-purple @error('password') is-invalid @enderror"
                               name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gradient-success btn-sm">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('kasir.index') }}" class="btn btn-gradient-purple btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
