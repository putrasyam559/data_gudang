@extends('layouts.app')

@section('content')
<div class="row g-2 mb-3">
    <div class="col-6">
        <div class="card bg-success text-white shadow-sm p-2 text-center">
            <small style="font-size: 0.75rem;">Barang Masuk</small>
            <h4 class="mb-0 fw-bold">{{ $transaksiMasuk }}</h4>
        </div>
    </div>
    <div class="col-6">
        <div class="card bg-danger text-white shadow-sm p-2 text-center">
            <small style="font-size: 0.75rem;">Barang Keluar</small>
            <h4 class="mb-0 fw-bold">{{ $transaksiKeluar }}</h4>
        </div>
    </div>
</div>

<div class="row g-2 mb-4">
    <div class="col-6">
        <div class="card bg-primary text-white shadow-sm p-2 text-center">
            <small style="font-size: 0.75rem;">Omzet Bulan Ini</small>
            <h6 class="mb-0 fw-bold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h6>
        </div>
    </div>
    <div class="col-6">
        <div class="card bg-warning text-dark shadow-sm p-2 text-center">
            <small style="font-size: 0.75rem;">Estimasi Keuntungan</small>
            <h6 class="mb-0 fw-bold">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</h6>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold">📊 Top 5 Barang Paling Laku Bulan Ini</h6>
    </div>
    <div class="card-body p-3">
        @if(count($chartData) > 0)
            <canvas id="topGoodsChart" style="max-height: 200px;"></canvas>
        @else
            <p class="text-center text-muted my-3" style="font-size: 0.85rem;">Belum ada data barang keluar bulan ini.</p>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-6 d-grid">
        <a href="/masuk" class="btn btn-success fw-bold shadow-sm">+ Barang Masuk</a>
    </div>
    <div class="col-6 d-grid">
        <a href="/keluar" class="btn btn-danger fw-bold shadow-sm">- Barang Keluar</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="/" method="GET" class="row g-2 align-items-center">
            <div class="col-7 col-sm-8">
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggalAktif }}">
            </div>
            <div class="col-5 col-sm-4 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Cari</button>
                @if($searchTanggal && $searchTanggal != date('Y-m-d'))
                    <a href="/" class="btn btn-outline-secondary">Hari Ini</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold">📜 Transaksi {{ $tanggalAktif == date('Y-m-d') ? 'Hari Ini (' . date('d/m/Y') . ')' : 'Tanggal ' . \Carbon\Carbon::parse($tanggalAktif)->format('d/m/Y') }}</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Jam</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr>
                        <td class="ps-3 align-middle">{{ $t->created_at->format('H:i') }}</td>
                        <!-- Nama barang aman di riwayat transaksi meskipun data barang di stok sudah dihapus -->
                        <td class="align-middle">{{ $t->nama_barang ?: (optional($t->barang)->nama_barang ?: '-') }}</td>
                        <td class="align-middle">
                            <span class="badge {{ $t->jenis_transaksi == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($t->jenis_transaksi) }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <strong>{{ $t->jumlah }}</strong>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold">📦 Total Stok & Daftar Harga</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama Barang</th>
                        <th>Stok Berat (Kg)</th>
                        <th>Jumlah Stok</th>
                        <th>Harga Modal</th>
                        <th>Harga Jual</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $barang)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $barang->nama_barang }}</td>
                        <td>
                            <span class="badge bg-success fs-6">
                                {{ number_format($barang->stok_saat_ini ?? $barang->stok, 2, ',', '.') }} Kg
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary fs-6">
                                {{ number_format($barang->stok ?? 0, 0, ',', '.') }} Pcs
                            </span>
                        </td>
                        <td>Rp {{ number_format($barang->harga_modal, 0, ',', '.') }}</td>
                        <td><strong>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</strong></td>
                        <td class="text-center">
                            <a href="/barang/{{ $barang->id }}/edit" class="btn btn-warning btn-sm fw-bold text-white mb-1">Edit</a>
                            <button type="button"
                                    class="btn btn-danger btn-sm fw-bold mb-1 btn-open-delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteAdminModal"
                                    data-url="/barang/{{ $barang->id }}"
                                    data-nama="{{ $barang->nama_barang }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-labelledby="deleteAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteAdminForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title fw-bold" id="deleteAdminModalLabel">Konfirmasi Login Admin untuk Hapus</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3" style="font-size: 0.9rem;">
                        Barang yang akan dihapus: <strong id="deleteBarangNama">-</strong>. Masukkan email &amp; password admin untuk melanjutkan:
                    </p>
                    <div class="mb-2">
                        <label class="form-label fw-bold" style="font-size: 0.85rem;">Email Admin</label>
                        <input type="email" name="email" class="form-control" placeholder="admin@azlan.com" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold" style="font-size: 0.85rem;">Password Admin</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-bold">Verifikasi &amp; Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.querySelectorAll('.btn-open-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = document.getElementById('deleteAdminForm');
            const namaEl = document.getElementById('deleteBarangNama');
            form.action = this.getAttribute('data-url');
            namaEl.textContent = this.getAttribute('data-nama');
        });
    });

    @if(count($chartData) > 0)
    const ctx = document.getElementById('topGoodsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Total Terjual/Keluar',
                data: {!! json_encode($chartData) !!},
                backgroundColor: 'rgba(220, 53, 69, 0.75)',
                borderColor: 'rgba(220, 53, 69, 1)',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            plugins: { legend: { display: false } }
        }
    });
    @endif
</script>
@endsection