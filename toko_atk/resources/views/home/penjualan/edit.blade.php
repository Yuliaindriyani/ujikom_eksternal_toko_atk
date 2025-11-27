@extends('layouts.master')
@section('title', isset($penjualan->id) ? 'Edit Penjualan' : 'Tambah Penjualan')

@section('content')
<div class="content-wrapper">

    <!-- Header -->
    <div class="page-header mb-2 mt-n3">
        <h3 class="page-title text-purple fw-bold">
            {{ isset($penjualan->id) ? 'Edit Penjualan' : 'Tambah Penjualan' }}
        </h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ isset($penjualan->id) ? 'Edit' : 'Tambah' }}
                </li>
            </ol>
        </nav>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-purple text-white">
                    <h4 class="card-title mb-0">Form Penjualan</h4>
                </div>
                <div class="card-body p-4">

                    {{-- Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-purple">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form action="{{ isset($penjualan->id) ? route('penjualan.update', $penjualan->id) : route('penjualan.store') }}" method="POST">
                        @csrf
                        @if(isset($penjualan->id))
                            @method('PUT')
                        @endif

                        <!-- No Nota -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">No Nota</label>
                            <input type="text" class="form-control border-purple" value="{{ $penjualan->no_nota ?? $autoNota }}" readonly>
                            <input type="hidden" name="no_nota" value="{{ $penjualan->no_nota ?? $autoNota }}">
                        </div>

                        <!-- Tanggal -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Tanggal</label>
                            <input type="date"
                                   name="tgl"
                                   class="form-control border-purple"
                                   value="{{ old('tgl', isset($penjualan) ? $penjualan->tgl->format('Y-m-d') : date('Y-m-d')) }}"
                                   required>
                        </div>

                        <!-- Pelanggan -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Pelanggan</label>
                            <select name="id_pelanggan" class="form-control border-purple">
                                <option value="">-- Umum --</option>
                                @foreach ($pelanggan as $p)
                                    <option value="{{ $p->id }}"
                                        {{ (int)old('id_pelanggan', $penjualan->id_pelanggan ?? 0) === $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_pelanggan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Produk -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Produk</label>
                            <select name="id_produk" id="id_produk" class="form-control border-purple" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $p)
                                    <option
                                        value="{{ $p->id }}"
                                        data-harga="{{ $p->harga }}"
                                        {{ (int)old('id_produk', $penjualan->id_produk ?? 0) === $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Harga -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Harga (Rp)</label>
                            <input type="number" id="harga" class="form-control border-purple" value="0" readonly>
                        </div>

                        <!-- Jumlah -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" min="1"
                                   value="{{ old('jumlah', $penjualan->jumlah ?? 1) }}"
                                   class="form-control border-purple" required>
                        </div>

                        <!-- Diskon -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Diskon (%)</label>
                            <input type="number" name="diskon" id="diskon" min="0" max="99"
                                   value="{{ old('diskon', $penjualan->diskon ?? 0) }}"
                                   class="form-control border-purple">
                        </div>

                        <!-- Total -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Total (Rp)</label>
                            <input type="number" id="total" class="form-control border-purple" value="0" readonly>
                        </div>

                        <!-- Bayar -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Bayar (Rp)</label>
                            <input type="number" name="bayar" id="bayar" min="0"
                                   value="{{ old('bayar', $penjualan->bayar ?? 0) }}"
                                   class="form-control border-purple" required>
                        </div>

                        <!-- Kembalian -->
                        <div class="form-group mb-3">
                            <label class="fw-bold">Kembalian (Rp)</label>
                            <input type="number" id="kembalian" class="form-control border-purple" value="0" readonly>
                        </div>

                        <!-- Kasir -->
                        <div class="form-group mb-4">
                            <label class="fw-bold">Kasir</label>
                            <select name="id_kasir" class="form-control border-purple" required>
                                <option value="">-- Pilih Kasir --</option>
                                @foreach ($kasir as $k)
                                    <option value="{{ $k->id }}"
                                        {{ (int)old('id_kasir', $penjualan->id_kasir ?? 0) === $k->id ? 'selected' : '' }}>
                                        {{ $k->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gradient-success btn-sm">
                                <i class="fas fa-save"></i> {{ isset($penjualan->id) ? 'Update' : 'Simpan' }}
                            </button>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-gradient-purple btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

{{-- SCRIPT JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function hitungTotal() {
        let harga = parseFloat($('#harga').val()) || 0;
        let jumlah = parseInt($('#jumlah').val()) || 0;
        let diskon = parseFloat($('#diskon').val()) || 0;

        if (diskon > 99) diskon = 99;

        let subtotal = harga * jumlah;
        let total = subtotal - (subtotal * (diskon / 100));

        $('#total').val(total);
        hitungKembalian();
    }

    function hitungKembalian() {
        let bayar = parseFloat($('#bayar').val()) || 0;
        let total = parseFloat($('#total').val()) || 0;

        $('#kembalian').val(bayar >= total ? bayar - total : 0);
    }

    $(document).ready(function () {

        // Jika mode edit, set harga sesuai produk yang sudah dipilih
        let selectedHarga = $('#id_produk').find(':selected').data('harga');
        if (selectedHarga !== undefined) {
            $('#harga').val(selectedHarga);
            hitungTotal();
        }

        // Saat produk diubah
        $('#id_produk').on('change', function () {
            let harga = $(this).find(':selected').data('harga') || 0;
            $('#harga').val(harga);
            hitungTotal();
        });

        // Perubahan jumlah / diskon
        $('#jumlah, #diskon').on('input', hitungTotal);

        // Perubahan bayar
        $('#bayar').on('input', hitungKembalian);
    });
</script>

@endsection
