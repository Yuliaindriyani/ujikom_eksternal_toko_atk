@extends('layouts.master')
@section('title', 'Data Produk')
@section('content')

   <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-package-variant-closed menu-icon"></i>
            </span> Produk
        </h3>
    </div>

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header mb-4">
        <div class="container-fluid">
            <h2 class="mb-2">Data Produk</h2>
            <a href="{{ route('produk.create') }}" class="btn btn-gradient-primary btn-sm mb-3"><i class="fa fas-solid fa-plus"></i>  Tambah Produk</a>
        </div>
    </div>

    <!-- Content -->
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
                            <table class="table table-bordered table-hover table-striped align-middle">
                                <thead class="text-center text-white" style="background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);">
                                    <tr>
                                        <th>Id</th>
                                        <th>Photo</th>
                                        <th>Nama Produk</th>
                                        <th>Stok</th>
                                        <th>Harga (Rp)</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($produk as $p)
                                        <tr class="text-center">
                                            <td>{{ $p->id }}</td>
                                            {{-- Photo produk --}}
                                            <td>
                                                @if($p->photo)
                                                    <img src="{{ asset('image/' . $p->photo) }}" width="70" height="70" style="object-fit: cover;" class="rounded">
                                                @else
                                                    <span class="text-muted">Tidak ada foto</span>
                                            @endif
                                            </td>
                                            <td class="text-start">{{ $p->nama_produk }}</td>
                                            <td>{{ $p->stok }}</td>
                                            <td>{{ number_format($p->harga, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm me-1"><i class="fa fas-solid fa-edit"></i> Edit</a>
                                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="fa fas-solid fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Tidak ada data produk.</td>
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
