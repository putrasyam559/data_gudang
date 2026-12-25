<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InventoryController extends Controller
{
    private function hitungPengaliKemasan($kemasan, $neto, $jumlah): float
    {
        $jenisKemasan = strtolower(trim((string) $kemasan));
        $netoVal = (float) ($neto ?? 0);
        $jumlahVal = (float) ($jumlah ?? 0);

        if ($jenisKemasan === 'karung') {
            return $netoVal > 0 ? $netoVal : $jumlahVal;
        }

        return $jumlahVal > 0 ? $jumlahVal : $netoVal;
    }

    public function index(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $barangs = Barang::where(function ($query) {
            $query->where('stok_saat_ini', '>', 0)
                  ->orWhere('stok', '>', 0);
        })->get();

        $bulanIni = date('m');

        $transaksiMasuk = Transaksi::where('jenis_transaksi', 'masuk')
            ->whereMonth('tanggal_transaksi', $bulanIni)
            ->sum('jumlah');

        $transaksiKeluar = Transaksi::where('jenis_transaksi', 'keluar')
            ->whereMonth('tanggal_transaksi', $bulanIni)
            ->sum('jumlah');

        $transaksiKeluarBulanIni = Transaksi::where('jenis_transaksi', 'keluar')
            ->whereMonth('tanggal_transaksi', $bulanIni)
            ->with('barang')
            ->get()
            ->groupBy(function ($item) {
                return $item->kode_transaksi ?: $item->id;
            });

        $totalOmzet = 0;
        $totalKeuntungan = 0;

        foreach ($transaksiKeluarBulanIni as $kodeTrx => $items) {
            $subtotalTrx = 0;
            $modalTrx = 0;

            foreach ($items as $tk) {
                $hargaJualMaster = $tk->barang ? (float) $tk->barang->harga_jual : 0;
                $hargaModalMaster = $tk->barang ? (float) $tk->barang->harga_modal : 0;
                $hargaSatuanTrx = ((float) $tk->harga_satuan) > 0 ? (float) $tk->harga_satuan : $hargaJualMaster;
                $multiplier = $this->hitungPengaliKemasan($tk->kemasan, $tk->neto, $tk->jumlah);

                $sub = $multiplier * $hargaSatuanTrx;
                $pot = $sub * (((float) ($tk->diskon ?? 0)) / 100);
                $subtotalTrx += ($sub - $pot);
                $modalTrx += ($multiplier * $hargaModalMaster);
            }

            $ppnNominal = (float) ($items->first()->ppn ?? 0);
            $omzetTrx = $subtotalTrx + $ppnNominal;
            $totalOmzet += $omzetTrx;
            $totalKeuntungan += ($omzetTrx - $modalTrx);
        }

        $topBarang = Transaksi::where('jenis_transaksi', 'keluar')
            ->whereMonth('tanggal_transaksi', $bulanIni)
            ->selectRaw('barang_id, SUM(CASE WHEN neto > 0 THEN neto ELSE jumlah END) as total_keluar')
            ->groupBy('barang_id')
            ->orderBy('total_keluar', 'desc')
            ->take(5)
            ->with('barang')
            ->get();

        $chartLabels = [];
        $chartData = [];

        foreach ($topBarang as $item) {
            $chartLabels[] = $item->barang ? $item->barang->nama_barang : ($item->nama_barang ?: 'Dihapus');
            $chartData[] = $item->total_keluar;
        }

        $searchTanggal = $request->input('tanggal');
        $tanggalAktif = $searchTanggal ?: date('Y-m-d');
        $transaksis = Transaksi::with('barang')
            ->whereDate('tanggal_transaksi', $tanggalAktif)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact(
            'barangs',
            'transaksiMasuk',
            'transaksiKeluar',
            'transaksis',
            'searchTanggal',
            'tanggalAktif',
            'chartLabels',
            'chartData',
            'totalOmzet',
            'totalKeuntungan'
        ));
    }

    public function masuk()
    {
        $barangs = Barang::all();
        return view('masuk', compact('barangs'));
    }

    public function createMasuk()
    {
        return $this->masuk();
    }

    public function keluar()
    {
        $barangs = Barang::where(function ($query) {
            $query->where('stok_saat_ini', '>', 0)
                  ->orWhere('stok', '>', 0);
        })->get();

        return view('keluar', compact('barangs'));
    }

    public function createKeluar()
    {
        $barangs = Barang::where(function ($query) {
            $query->where('stok_saat_ini', '>', 0)
                  ->orWhere('stok', '>', 0);
        })->orderBy('nama_barang', 'asc')->get();

        return view('keluar', compact('barangs'));
    }

    public function storeMasuk(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'jumlah' => 'required|numeric|min:0',
            'neto' => 'required|numeric|min:0',
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $namaInput = trim($request->nama_barang);
        $jumlah = (float) $request->jumlah;
        $neto = (float) $request->neto;

        DB::transaction(function () use ($request, $namaInput, $jumlah, $neto) {
            $barang = Barang::whereRaw('LOWER(TRIM(nama_barang)) = ?', [strtolower($namaInput)])
                ->lockForUpdate()
                ->first();

            if ($barang) {
                $barang->stok_saat_ini = round(((float) ($barang->stok_saat_ini ?? 0)) + $neto, 3);
                $barang->stok = round(((float) ($barang->stok ?? 0)) + $jumlah, 3);
                $barang->harga_modal = $request->harga_modal;
                $barang->harga_jual = $request->harga_jual;
                $barang->save();
            } else {
                $barang = Barang::create([
                    'nama_barang' => $namaInput,
                    'stok' => round($jumlah, 3),
                    'stok_saat_ini' => round($neto, 3),
                    'harga_modal' => $request->harga_modal,
                    'harga_jual' => $request->harga_jual,
                ]);
            }

            Transaksi::create([
                'kode_transaksi'    => 'TRX-IN-' . date('YmdHis'),
                'barang_id'         => $barang->id,
                'nama_barang'       => $barang->nama_barang,
                'jumlah'            => $jumlah,
                'neto'              => $neto,
                'harga_satuan'      => $request->harga_modal,
                'nama_penerima'     => $request->supplier ?? 'Supplier Gudang',
                'tanggal_transaksi' => $request->tanggal_transaksi ?? now(),
                'jenis_transaksi'   => 'masuk',
            ]);
        });

        return redirect('/')->with('success', 'Stok berat (Kg) dan jumlah berhasil ditambahkan!');
    }

    public function storeKeluar(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required|exists:barangs,id',
            'jumlah' => 'required|array',
            'harga_satuan' => 'required|array',
        ]);

        $kodeTrx = 'TRX-OUT-' . date('YmdHis');
        $tanggal = $request->tanggal_transaksi ?? now();
        $jatuhTempo = $request->jatuh_tempo ?? null;
        $isPpn = $request->is_ppn == 1 ? 0.11 : 0;

        try {
            DB::transaction(function () use ($request, $kodeTrx, $tanggal, $jatuhTempo, $isPpn) {
                foreach ($request->barang_id as $i => $barangId) {
                    $barang = Barang::where('id', $barangId)->lockForUpdate()->firstOrFail();

                    $jumlah = (float) ($request->jumlah[$i] ?? 0);
                    $neto = (float) ($request->neto[$i] ?? 0);
                    $hargaSatuan = (float) ($request->harga_satuan[$i] ?? 0);
                    $kemasan = $request->kemasan[$i] ?? null;

                    $stokKgTersedia = (float) ($barang->stok_saat_ini ?? 0);
                    $stokPcsTersedia = (float) ($barang->stok ?? 0);

                    if ($neto > 0) {
                        if ($stokKgTersedia < $neto) {
                            throw new \RuntimeException("Stok Kg untuk barang '{$barang->nama_barang}' tidak mencukupi! Sisa stok: {$stokKgTersedia} Kg");
                        }
                        $barang->stok_saat_ini = round(max(0, $stokKgTersedia - $neto), 3);
                    }

                    if ($jumlah > 0) {
                        if ($stokPcsTersedia < $jumlah) {
                            throw new \RuntimeException("Stok Pcs untuk barang '{$barang->nama_barang}' tidak mencukupi! Sisa stok: {$stokPcsTersedia} Pcs");
                        }
                        $barang->stok = round(max(0, $stokPcsTersedia - $jumlah), 3);
                    }

                    $barang->save();

                    $pengali = $this->hitungPengaliKemasan($kemasan, $neto, $jumlah);
                    $subtotalItem = $pengali * $hargaSatuan;
                    $ppnItem = $subtotalItem * $isPpn;

                    Transaksi::create([
                        'kode_transaksi'    => $kodeTrx,
                        'barang_id'         => $barangId,
                        'nama_barang'       => $barang->nama_barang,
                        'jumlah'            => $jumlah,
                        'neto'              => $neto,
                        'kemasan'           => $kemasan,
                        'harga_satuan'      => $hargaSatuan,
                        'diskon'            => 0,
                        'ppn'               => $ppnItem,
                        'nama_penerima'     => $request->nama_penerima,
                        'no_wa'             => $request->no_wa ?? '-',
                        'tanggal_transaksi' => $tanggal,
                        'jatuh_tempo'       => $jatuhTempo,
                        'jenis_transaksi'   => 'keluar',
                    ]);
                }
            });

            return redirect('/nota/' . $kodeTrx)->with('success', 'Transaksi keluar berhasil dicatat!');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function cetakNota($id)
    {
        $transaksis = Transaksi::with('barang')
            ->where('kode_transaksi', $id)
            ->orWhere('id', $id)
            ->get();

        if ($transaksis->isEmpty()) {
            abort(404, 'Nota tidak ditemukan');
        }

        return view('nota', compact('transaksis'));
    }

    public function nota($id)
    {
        return $this->cetakNota($id);
    }

    public function cekPelanggan(Request $request)
    {
        $noWa = $request->input('no_wa');
        $pelanggan = Transaksi::where('no_wa', $noWa)
            ->whereNotNull('nama_penerima')
            ->latest()
            ->first();

        if ($pelanggan) {
            return response()->json([
                'status' => 'success',
                'nama_penerima' => $pelanggan->nama_penerima,
            ]);
        }

        return response()->json(['status' => 'not_found']);
    }

    public function editBarang($id)
    {
        $barang = Barang::findOrFail($id);
        return view('edit-barang', compact('barang'));
    }

    public function updateBarang(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'stok' => 'required|numeric|min:0',
            'stok_saat_ini' => 'required|numeric|min:0',
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => trim($request->nama_barang),
            'stok' => round((float) $request->stok, 3),
            'stok_saat_ini' => round((float) $request->stok_saat_ini, 3),
            'harga_modal' => $request->harga_modal,
            'harga_jual' => $request->harga_jual,
        ]);

        return redirect('/')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function hapusBarang(Request $request, $id)
    {
        $wasLoggedIn = Auth::check();

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return redirect('/')->with('error', 'Login admin gagal! Email atau password salah, data tidak dihapus.');
        }

        try {
            DB::transaction(function () use ($id) {
                $barang = Barang::where('id', $id)->lockForUpdate()->firstOrFail();
                $barang->delete();
            });

            if (!$wasLoggedIn) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect('/')->with('success', 'Login berhasil, data barang berhasil dihapus!');
        } catch (\Throwable $e) {
            if (!$wasLoggedIn) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect('/')->with('error', 'Barang gagal dihapus: ' . $e->getMessage());
        }
    }
}