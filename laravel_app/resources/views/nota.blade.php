<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi - {{ $transaksis->first()->kode_transaksi ?? 'INVOICE' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            color: #1e293b;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px 10px;
            -webkit-print-color-adjust: exact;
        }
        .nota-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            padding: 25px;
            border: 1px solid #cbd5e1;
        }
        .top-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #034ea2;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .brand-title h1 { margin: 0; font-size: 18px; font-weight: 800; letter-spacing: 0.5px; }
        .brand-title p { margin: 2px 0 0 0; font-size: 10px; color: #93c5fd; font-weight: 600; }
        .badge-cold {
            border: 1px solid #ffffff;
            border-radius: 6px;
            padding: 4px 10px;
            text-align: center;
            font-size: 9px;
            background: rgba(255,255,255,0.1);
        }
        .badge-cold strong { display: block; font-size: 10px; }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        .invoice-title {
            font-size: 26px;
            font-weight: 800;
            color: #034ea2;
            letter-spacing: 1px;
            margin: 0;
            border-bottom: 3px solid #034ea2;
            padding-bottom: 4px;
            display: inline-block;
        }
        .invoice-meta-box {
            border: 1px solid #94a3b8;
            border-radius: 6px;
            width: 250px;
            background: #f8fafc;
            overflow: hidden;
        }
        .meta-row { display: flex; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        .meta-row:last-child { border-bottom: none; }
        .meta-label { width: 100px; background: #e2e8f0; padding: 5px 8px; font-weight: 600; color: #475569; }
        .meta-val { padding: 5px 8px; font-weight: 700; color: #0f172a; }
        .parties-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .party-card { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 12px; }
        .party-card.customer { background: #f8fafc; border-color: #cbd5e1; }
        .party-title { font-size: 11px; font-weight: 700; color: #034ea2; text-transform: uppercase; margin-bottom: 6px; border-bottom: 1px solid #dbeafe; padding-bottom: 4px; }
        .party-name { font-weight: 700; font-size: 13px; color: #0f172a; margin-bottom: 3px; }
        .party-desc { font-size: 11px; color: #475569; line-height: 1.4; }
        .table-title { background: #034ea2; color: white; text-align: center; font-weight: 700; padding: 6px; font-size: 12px; border-radius: 4px 4px 0 0; text-transform: uppercase; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .items-table th { background-color: #1e3a8a; color: #ffffff; font-weight: 600; font-size: 11px; padding: 8px 6px; border: 1px solid #1e3a8a; text-align: center; }
        .items-table td { padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; }
        .items-table tr:nth-child(even) { background-color: #f8fafc; }
        .bottom-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 15px; margin-bottom: 15px; }
        .info-box { border: 1px solid #94a3b8; border-radius: 6px; padding: 10px 12px; background: #f8fafc; margin-bottom: 10px; }
        .info-box-title { font-weight: 700; font-size: 11px; color: #0f172a; margin-bottom: 6px; text-transform: uppercase; }
        .info-box ul { margin: 0; padding-left: 15px; color: #334155; font-size: 10.5px; line-height: 1.5; }
        .totals-table { width: 100%; border-collapse: collapse; border: 1px solid #034ea2; border-radius: 6px; overflow: hidden; }
        .totals-table td { padding: 6px 10px; font-size: 11px; }
        .totals-table td.label { background: #f1f5f9; color: #334155; font-weight: 600; }
        .totals-table td.val { text-align: right; font-weight: 700; color: #0f172a; }
        .totals-table tr.grand-total { background: #034ea2; color: white; }
        .totals-table tr.grand-total td { color: white; font-size: 13px; font-weight: 800; padding: 8px 10px; }
        .signature-section { text-align: center; margin-top: 15px; }
        .signature-space { height: 45px; }
        .signature-name { font-weight: 700; text-decoration: underline; color: #0f172a; }
        .footer-bar { text-align: center; background: #034ea2; color: white; padding: 6px; font-size: 10px; border-radius: 4px; margin-top: 15px; }
        .btn-container { text-align: center; margin-bottom: 15px; display: flex; justify-content: center; gap: 10px; }
        .btn-action { color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-print { background-color: #2563eb; }
        .btn-wa { background-color: #16a34a; }
        @media print {
            .btn-container { display: none !important; }
            body { background: #fff; padding: 0; }
            .nota-container { box-shadow: none; border: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>

    @php
        $firstItem = $transaksis->first();

        $subtotalAll = 0;
        $strBarangWA = "";

        foreach($transaksis as $index => $trx) {
            $hargaJual = $trx->harga_satuan > 0 ? (float) $trx->harga_satuan : (float) (optional($trx->barang)->harga_jual ?? 0);
            $qtyPcs = (float) ($trx->jumlah ?? 0);
            $netoKg = (float) ($trx->neto ?? 0);
            $jenisKemasan = strtolower(trim((string) ($trx->kemasan ?? '')));

            if ($jenisKemasan === 'karung') {
                $pengali = $netoKg > 0 ? $netoKg : ($qtyPcs > 0 ? $qtyPcs : 1);
                $labelQtyWA = number_format($pengali, 2, ',', '.') . " Kg";
            } else {
                $pengali = $qtyPcs > 0 ? $qtyPcs : ($netoKg > 0 ? $netoKg : 1);
                $satuanLabel = $jenisKemasan === 'box' ? 'Box' : 'Pcs';
                $labelQtyWA = number_format($pengali, 0, ',', '.') . " " . $satuanLabel;
            }

            $sub = $pengali * $hargaJual;
            $diskonNominal = $sub * (((float) ($trx->diskon ?? 0)) / 100);
            $totalBarisTrx = $sub - $diskonNominal;

            $subtotalAll += $totalBarisTrx;

            $namaBrg = $trx->nama_barang ?? optional($trx->barang)->nama_barang ?? 'Barang';
            $kemasanSuffix = !empty($trx->kemasan) ? " [" . $trx->kemasan . "]" : "";

            $strBarangWA .= ($index + 1) . ". " . $namaBrg . $kemasanSuffix . " (" . $labelQtyWA . ") - Rp " . number_format($totalBarisTrx, 0, ',', '.') . "%0A";
        }

        $ppnVal = (float) ($firstItem->ppn ?? 0);
        $grandTotal = $subtotalAll + $ppnVal;

        // --- WHATSAPP FORMATTING ---
        $noWaRaw = $firstItem->no_wa ?? '';
        $noWa = preg_replace('/[^0-9]/', '', $noWaRaw);
        if (substr($noWa, 0, 1) == '0') {
            $noWa = '62' . substr($noWa, 1);
        }

        $teksPesan  = "Halo *" . ($firstItem->nama_penerima ?? 'Pelanggan') . "*,%0A";
        $teksPesan .= "Terima kasih telah berbelanja di *GERBANG PANGAN NUSANTARA*. Berikut rincian nota transaksi Anda:%0A%0A";
        $teksPesan .= "📄 *No Invoice:* " . ($firstItem->kode_transaksi ?? '-') . "%0A";
        $teksPesan .= "📅 *Tanggal:* " . (isset($firstItem->tanggal_transaksi) ? \Carbon\Carbon::parse($firstItem->tanggal_transaksi)->format('d F Y') : date('d F Y')) . "%0A%0A";
        $teksPesan .= "*Daftar Belanjaan:*%0A" . $strBarangWA . "%0A";
        $teksPesan .= "-----------------------------------%0A";
        $teksPesan .= "Subtotal: Rp " . number_format($subtotalAll, 0, ',', '.') . "%0A";
        if($ppnVal > 0) {
            $teksPesan .= "PPN/Biaya Logistik: Rp " . number_format($ppnVal, 0, ',', '.') . "%0A";
        }
        $teksPesan .= "*TOTAL PEMBAYARAN: Rp " . number_format($grandTotal, 0, ',', '.') . "*%0A%0A";
        $teksPesan .= "🔗 Cek nota digital lengkap: " . url('/nota/' . ($firstItem->kode_transaksi ?? '')) . "%0A%0A";
        $teksPesan .= "_Pesan otomatis sistem Gerbang Pangan Nusantara_";
    @endphp

    <!-- Tombol Aksi -->
    <div class="btn-container">
        @if(!empty($noWa))
            <a href="https://wa.me/{{ $noWa }}?text={{ $teksPesan }}" target="_blank" class="btn-action btn-wa">
                <i class="bi bi-whatsapp"></i> Kirim ke WA
            </a>
        @endif
        <button class="btn-action btn-print" onclick="window.print()">
            <i class="bi bi-printer-fill"></i> Cetak / Simpan Nota
        </button>
    </div>

    <div class="nota-container">
        
        <!-- Header Banner Logistik -->
        <div class="top-banner">
            <div class="brand-title">
                <h1>GERBANG PANGAN NUSANTARA BORNEO</h1>
                <p>COLD STORAGE & FROZEN FOOD LOGISTICS</p>
            </div>
            <div class="badge-cold">
                <i class="bi bi-snow2" style="font-size: 14px;"></i>
                <strong>COLD CHAIN LOGISTICS</strong>
                -18°C CONTROLLED | HACCP COMPLIANT
            </div>
        </div>

        <!-- Invoice Title & Meta Box -->
        <div class="invoice-header">
            <div>
                <h2 class="invoice-title">NOTA / INVOICE</h2>
            </div>
            <div class="invoice-meta-box">
                <div class="meta-row">
                    <div class="meta-label">NO. INVOICE:</div>
                    <div class="meta-val">{{ $firstItem->kode_transaksi ?? '-' }}</div>
                </div>
                <div class="meta-row">
                    <div class="meta-label">TANGGAL:</div>
                    <div class="meta-val">{{ isset($firstItem->tanggal_transaksi) ? \Carbon\Carbon::parse($firstItem->tanggal_transaksi)->translatedFormat('d F Y') : date('d F Y') }}</div>
                </div>
                <div class="meta-row">
                    <div class="meta-label">JATUH TEMPO:</div>
                    <div class="meta-val">
                        @if(!empty($firstItem->jatuh_tempo))
                            {{ \Carbon\Carbon::parse($firstItem->jatuh_tempo)->translatedFormat('d F Y') }}
                        @else
                            <span style="color: #16a34a;">Lunas (Cash)</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Pengirim & Pelanggan -->
        <div class="parties-grid">
            <div class="party-card">
                <div class="party-title">DARI / PENGIRIM:</div>
                <div class="party-name">GERBANG PANGAN NUSANTARA - BORNEO</div>
                <div class="party-desc">
                    Jl. Industri Cold Chain No. 88, Balikpapan, Kalimantan Timur 76114<br>
                    NPWP: 1000.0000.0830.018<br>
                    Telepon: 081952520756<br>
                    Email: operasi@gerbangpanganborneo.co.id
                </div>
            </div>
            <div class="party-card customer">
                <div class="party-title">KEPADA / PELANGGAN:</div>
                <div class="party-name">{{ $firstItem->nama_penerima ?? 'Pelanggan Umum' }}</div>
                <div class="party-desc">
                    Borneo Paradiso / Pasar Sepinggan<br>
                    Telepon / No. WA: {{ $firstItem->no_wa ?? '-' }}
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Pesanan -->
        <div class="table-title">RINCIAN PESANAN / ITEM DETAILS</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="34%">Nama Barang</th>
                    <th width="18%">Qty / Neto</th>
                    <th width="20%">Harga Satuan (Rp)</th>
                    <th width="20%">Total Harga (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $index => $trx)
                @php
                    $hargaJual = $trx->harga_satuan > 0 ? (float) $trx->harga_satuan : (float) (optional($trx->barang)->harga_jual ?? 0);
                    $qtyPcs = (float) ($trx->jumlah ?? 0);
                    $netoKg = (float) ($trx->neto ?? 0);
                    $jenisKemasan = strtolower(trim((string) ($trx->kemasan ?? '')));

                    if ($jenisKemasan === 'karung') {
                        $pengali = $netoKg > 0 ? $netoKg : ($qtyPcs > 0 ? $qtyPcs : 1);
                        $tampilQty = number_format($pengali, 2, ',', '.') . ' Kg';
                    } else {
                        $pengali = $qtyPcs > 0 ? $qtyPcs : ($netoKg > 0 ? $netoKg : 1);
                        $satuanLabel = $jenisKemasan === 'box' ? 'Box' : 'Pcs';
                        $tampilQty = number_format($pengali, 0, ',', '.') . ' ' . $satuanLabel;
                    }

                    $sub = $pengali * $hargaJual;
                    $diskonNominal = $sub * (((float) ($trx->diskon ?? 0)) / 100);
                    $totalBaris = $sub - $diskonNominal;
                    $namaBrg = $trx->nama_barang ?? optional($trx->barang)->nama_barang ?? 'Barang';
                @endphp
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td style="font-weight: 600;">
                        {{ $namaBrg }}
                        @if(!empty($trx->kemasan))
                            <small style="color: #64748b; font-weight: 500;">({{ $trx->kemasan }})</small>
                        @endif
                    </td>
                    <td align="center">{{ $tampilQty }}</td>
                    <td align="right">Rp {{ number_format($hargaJual, 0, ',', '.') }}</td>
                    <td align="right" style="font-weight: 700;">Rp {{ number_format($totalBaris, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Bottom Grid: Catatan & Totals -->
        <div class="bottom-grid">
            <div>
                <!-- Keterangan / Catatan -->
                <div class="info-box">
                    <div class="info-box-title">KETERANGAN / CATATAN:</div>
                    <ul>
                        <li>Semua produk disimpan & didistribusikan pada suhu -18°C sesuai standar cold chain.</li>
                        <li>Pembayaran harap diselesaikan sesuai tanggal jatuh tempo yang tertera.</li>
                        <li>Harga sudah termasuk biaya cold chain & penanganan beku.</li>
                    </ul>
                </div>

                <!-- Metode Pembayaran -->
                <div class="info-box">
                    <div class="info-box-title">METODE PEMBAYARAN:</div>
                    <div style="font-size: 11px; color: #0f172a; line-height: 1.4;">
                        <strong>Bank Mandiri — 1480012345678</strong><br>
                        Atas Nama: GERBANG PANGAN NUSANTARA BORNEO TBS TECH
                    </div>
                </div>
            </div>

            <div>
                <!-- Rincian Total Ringkas -->
                <table class="totals-table">
                    <tr>
                        <td class="label">Subtotal:</td>
                        <td class="val">Rp {{ number_format($subtotalAll, 0, ',', '.') }}</td>
                    </tr>
                    @if($ppnVal > 0)
                    <tr>
                        <td class="label">Biaya Cold Chain / PPN (11%):</td>
                        <td class="val">Rp {{ number_format($ppnVal, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr class="grand-total">
                        <td class="label">TOTAL PEMBAYARAN:</td>
                        <td class="val">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                    </tr>
                </table>

                <!-- Tanda Tangan Hormat Kami -->
                <div class="signature-section">
                    <div style="font-size: 11px; color: #475569;">Hormat Kami,</div>
                    <div class="signature-space"></div>
                    <div class="signature-name">Manajer Operasional</div>
                    <div style="font-size: 10px; color: #64748b;">GERBANG PANGAN NUSANTARA BORNEO TBS TECH</div>
                </div>
            </div>
        </div>

        <!-- Footer Text -->
        <div class="footer-bar">
            Terima kasih atas kepercayaan Anda • Layanan Logistik Rantai Dingin Terpercaya • www.gerbangpanganborneo.co.id • Telp: +62 542 1234 5678
        </div>

    </div>

</body>
</html>