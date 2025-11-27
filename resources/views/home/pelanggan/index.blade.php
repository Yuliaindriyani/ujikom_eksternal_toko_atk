@extends('layouts.master')
@section('title', 'Data Pelanggan')
@section('content')

   <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home menu-icon"></i>
            </span> Pelanggan
        </h3>
    </div>

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header mb-4">
        <div class="container-fluid">
            <h2 class="mb-2">Data Pelanggan</h2>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-gradient-primary btn-sm mb-3"><i class="fa fas-solid fa-plus"></i>  Tambah Pelanggan</a>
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
                                        <th>Nama Pelanggan</th>
                                        <th>No Telepon</th>
                                        <th>Alamat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($pelanggan as $p)
                                    <tr class="text-center">
                                        <td>{{ $p->id }}</td>
                                        <td class="text-start">{{ $p->nama_pelanggan }}</td>
                                        <td>{{ $p->no_telp }}</td>
                                        <td class="text-start">{{ $p->alamat }}</td>
                                        <td>
                                            <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-warning btn-sm me-1"><i class="fa fas-solid fa-edit"></i> Edit</a>

                                            <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin ingin menghapus?')"><i class="fa fas-solid fa-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted"><strong>Belum ada data pelanggan</strong></td>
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
