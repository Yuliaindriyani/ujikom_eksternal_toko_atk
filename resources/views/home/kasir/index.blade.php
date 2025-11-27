@extends('layouts.master')
@section('title', 'Data Kasir')
@section('content')

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Kasir
        </h3>
    </div>

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header mb-4">
        <div class="container-fluid">
            <h2 class="mb-2">Data Kasir</h2>
            <a href="{{ route('kasir.create') }}" class="btn btn-gradient-primary btn-sm mb-3">
                <i class="fa fas-solid fa-plus"></i>  Tambah Kasir
            </a>
        </div>
    </div>

    <!-- Table -->
    <section class="content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped align-middle text-center">
                                <thead class="text-white" style="background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);">
                                    <tr>
                                        <th>Id</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kasir as $k)
                                        <tr>
                                            <td>{{ $k->id }}</td>
                                            <td class="text-start">{{ $k->name }}</td>
                                            <td>{{ $k->email }}</td>
                                            <td>
                                                <a href="{{ route('kasir.edit', $k->id) }}" class="btn btn-warning btn-sm me-1">
                                                    <i class="fa fas-solid fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('kasir.destroy', $k->id) }}" method="POST" style="display:inline-block;"
                                                    onsubmit="return confirm('Yakin ingin menghapus kasir ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm">
                                                        <i class="fa fas-solid fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Tidak ada data kasir.</td>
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
