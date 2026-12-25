@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3 fw-bold">Edit Data Barang</h4>
                
                <form action="/barang/{{ $barang->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Stok (Pcs)</label>
                        <input type="number" name="stok" class="form-control" value="{{ $barang->stok }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Stok Berat / Neto (Kg)</label>
                        <input type="number" step="0.01" name="stok_saat_ini" class="form-control" value="{{ $barang->stok_saat_ini }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Modal (Rp)</label>
                        <input type="number" name="harga_modal" class="form-control" value="{{ $barang->harga_modal }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" class="form-control" value="{{ $barang->harga_jual }}" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary fw-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection