<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk - Azlan Food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Form Barang Masuk</h5>
                    <a href="/" class="btn btn-light btn-sm fw-bold">Kembali</a>
                </div>
                
                <div class="card-body p-4">
                    <form action="/masuk" method="POST">
                        @csrf
                        
                        <!-- Nama Barang & Jumlah -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" list="listBarang" required placeholder="Ketik nama barang / pilih...">
                                <datalist id="listBarang">
                                    @if(isset($barangs))
                                        @foreach($barangs as $b)
                                            <option value="{{ $b->nama_barang }}">
                                        @endforeach
                                    @endif
                                </datalist>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jumlah (Qty/Dus)</label>
                                <input type="number" name="jumlah" class="form-control" required min="1" value="1" placeholder="Contoh: 1">
                            </div>
                        </div>

                        <!-- NETO / BERAT (KG) - INI YANG PALING PENTING -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-success">Berat / Neto (Kg) <small class="text-danger">*Wajib untuk stok berat</small></label>
                            <input type="number" step="0.01" name="neto" class="form-control" required placeholder="Contoh: 3.00 atau 20.50">
                        </div>

                        <!-- Harga Modal & Harga Jual -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga Modal Satuan (Rp)</label>
                                <input type="number" name="harga_modal" class="form-control" placeholder="Contoh: 35000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga Jual Satuan (Rp)</label>
                                <input type="number" name="harga_jual" class="form-control" placeholder="Contoh: 40000" required>
                            </div>
                        </div>
                        
                        <!-- Tanggal Masuk -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <input type="date" name="tanggal_transaksi" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Simpan Barang Masuk</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>