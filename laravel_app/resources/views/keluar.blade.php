<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar - Azlan Frozen Food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Form Transaksi Barang Keluar</h2>
        <a href="/" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm p-4">
        <form action="/keluar" method="POST" id="formKeluar">
            @csrf

            <!-- Informasi Pembeli, Tanggal, PPN & Jatuh Tempo -->
            <div class="row mb-4">
                <div class="col-md-3 mb-2">
                    <label class="form-label font-weight-bold">Nama Pembeli/Penerima</label>
                    <input type="text" id="nama_penerima" name="nama_penerima" class="form-control" placeholder="Contoh: Budi" required>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label font-weight-bold">Nomor WhatsApp</label>
                    <input type="text" id="no_wa" name="no_wa" class="form-control" placeholder="08xxxxxxxxx">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label font-weight-bold">Tanggal Transaksi</label>
                    <input type="date" name="tanggal_transaksi" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label font-weight-bold text-primary">Kenakan PPN (11%)?</label>
                    <select name="is_ppn" id="is_ppn" class="form-select">
                        <option value="0" selected>Tidak (Non-PPN)</option>
                        <option value="1">Ya (PPN 11%)</option>
                    </select>
                </div>
                <!-- Tambahan Kolom Jatuh Tempo Opsional -->
                <div class="col-md-3 mb-2">
                    <label class="form-label font-weight-bold">Jatuh Tempo (Opsional)</label>
                    <input type="date" name="jatuh_tempo" class="form-control">
                </div>
            </div>

            <hr>
            <h5 class="mb-3">Daftar Barang Belanjaan (Maksimal 10 Item)</h5>

            <div id="barang-container">
                <div class="row g-2 mb-3 barang-row align-items-end">
                    <div class="col-md-3 select-wrapper">
                        <label class="form-label small mb-1">Pilih Barang</label>
                        <!-- WAJIB PAKAI barang_id[] AGAR TERBACA SEBAGAI ARRAY DI CONTROLLER -->
                        <select name="barang_id[]" class="form-control barang-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}" data-harga="{{ $b->harga_jual }}">
                                    {{ $b->nama_barang }} (Stok: {{ number_format($b->stok_saat_ini ?? $b->stok, 2, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Harga Satuan -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1 text-danger fw-bold">Harga Satuan (Rp) *</label>
                        <input type="number" name="harga_satuan[]" class="form-control input-harga" placeholder="Wajib diisi" min="0" required>
                    </div>

                    <!-- Jumlah Pcs -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Jumlah (Pcs)</label>
                        <input type="number" name="jumlah[]" class="form-control input-jumlah" placeholder="1" value="1" min="1">
                    </div>

                    <!-- Neto / Berat dalam Kg -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Berat / Neto (Kg)</label>
                        <input type="number" step="0.01" name="neto[]" class="form-control input-berat" placeholder="Opsional">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small mb-1 text-muted">Kemasan</label>
                        <select name="kemasan[]" class="form-select kemasan-select">
                            <option value="">- Kosong -</option>
                            <option value="Karung">Karung</option>
                            <option value="Box">Box</option>
                            <option value="Pcs">Pcs</option>
                        </select>
                    </div>
                    <div class="col-md-1 text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-row-btn w-100">&times;</button>
                    </div>
                </div>
            </div>

            <button type="button" id="add-row-btn" class="btn btn-outline-primary btn-sm mb-4">+ Tambah Barang Lain</button>

            <!-- RINGKASAN NOTA (Hanya Subtotal, PPN, & Grand Total) -->
            <div class="card shadow-sm border-0 mb-4 bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold">Subtotal:</span>
                        <span id="subtotalText" class="fw-bold">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-0">
                        <span class="fw-bold">PPN (11%):</span>
                        <span id="ppnText" class="fw-bold">Rp 0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fs-5 fw-bold text-dark">Total Tagihan:</span>
                        <span id="grandTotalText" class="fs-5 fw-bold text-primary">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">Simpan & Cetak Nota</button>
            </div>
        </form>
    </div>
</div>

<!-- Load jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("barang-container");
    const addBtn = document.getElementById("add-row-btn");
    const maxRows = 10;

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
    }

    function hitungTotal() {
        let subtotal = 0;
        document.querySelectorAll('.barang-row').forEach(row => {
            let harga = parseFloat(row.querySelector('.input-harga').value) || 0;
            let jumlah = parseFloat(row.querySelector('.input-jumlah').value) || 0;
            let berat = parseFloat(row.querySelector('.input-berat').value) || 0;
            let kemasan = (row.querySelector('.kemasan-select').value || '').trim().toLowerCase();

            // Khusus 'karung' ambil dari Berat/Neto (Kg); selain itu ('box', 'pcs', kosong) ambil dari Jumlah (Pcs)
            let pengali = kemasan === 'karung'
                ? (berat > 0 ? berat : jumlah)
                : (jumlah > 0 ? jumlah : berat);

            subtotal += (harga * pengali);
        });

        let isPpn = document.getElementById('is_ppn').value;
        let ppn = isPpn === '1' ? subtotal * 0.11 : 0;
        let grandTotal = subtotal + ppn;

        document.getElementById('subtotalText').innerText = formatRupiah(subtotal);
        document.getElementById('ppnText').innerText = formatRupiah(ppn);
        document.getElementById('grandTotalText').innerText = formatRupiah(grandTotal);
    }

    function setupRowEvents(row) {
        const select = row.querySelector('.barang-select');
        const inputHarga = row.querySelector('.input-harga');
        const inputJumlah = row.querySelector('.input-jumlah');
        const inputBerat = row.querySelector('.input-berat');
        const selectKemasan = row.querySelector('.kemasan-select');

        select.addEventListener('change', function () {
            let selectedOption = this.options[this.selectedIndex];
            let hargaDefault = selectedOption.getAttribute('data-harga') || 0;
            inputHarga.value = hargaDefault;
            hitungTotal();
        });

        inputHarga.addEventListener('input', hitungTotal);
        inputJumlah.addEventListener('input', hitungTotal);
        inputBerat.addEventListener('input', hitungTotal);
        selectKemasan.addEventListener('change', hitungTotal);
    }

    // Terapkan ke baris pertama
    setupRowEvents(container.querySelector('.barang-row'));

    // Tambah baris baru
    addBtn.addEventListener("click", function () {
        if (container.getElementsByClassName("barang-row").length >= maxRows) { 
            alert("Maksimal 10 barang!"); 
            return; 
        }

        const firstRow = container.querySelector('.barang-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.barang-select').value = "";
        newRow.querySelector('.input-harga').value = "";
        newRow.querySelector('.input-jumlah').value = "1";
        newRow.querySelector('.input-berat').value = "";
        newRow.querySelector('.kemasan-select').value = "";

        setupRowEvents(newRow);
        container.appendChild(newRow);
        hitungTotal();
    });

    // Hapus baris
    container.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-row-btn")) {
            if (container.getElementsByClassName("barang-row").length > 1) { 
                e.target.closest(".barang-row").remove();
                hitungTotal();
            } else { 
                alert("Minimal harus ada 1 barang!"); 
            }
        }
    });

    document.getElementById('is_ppn').addEventListener('change', hitungTotal);
});

// Fitur cek nomor WhatsApp otomatis via jQuery AJAX
$(document).ready(function() {
    $('#no_wa').on('blur', function() {
        let noWa = $(this).val();

        if (noWa.length > 5) {
            $.ajax({
                url: "{{ url('/cek-pelanggan') }}",
                type: "GET",
                data: { no_wa: noWa },
                success: function(response) {
                    if (response.status === 'success') {
                        $('#nama_penerima').val(response.nama_penerima);
                        $('#nama_penerima').css('background-color', '#dcfce7');
                        setTimeout(() => {
                            $('#nama_penerima').css('background-color', '#fff');
                        }, 1000);
                    }
                }
            });
        }
    });
});
</script>
</body>
</html>