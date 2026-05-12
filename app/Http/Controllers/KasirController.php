<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::orderBy('nama')->get();
        $query    = Produk::with('kategori')->where('status', 'aktif')->where('stok', '>', 0);

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('sku', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori_id') && $request->kategori_id !== 'semua') {
            $query->where('kategori_id', $request->kategori_id);
        }

        $produk = $query->orderBy('nama')->get();

        return view('kasir.index', compact('produk', 'kategori'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.produk_id'  => 'required|exists:produk,id',
            'items.*.jumlah'     => 'required|integer|min:1',
            'metode_pembayaran'  => 'required|in:tunai,transfer,kartu_debit,kartu_kredit,qris',
            'bayar'              => 'required|numeric|min:0',
            'nama_pelanggan'     => 'nullable|string|max:255',
        ], [
            'items.required'        => 'Keranjang belanja kosong.',
            'items.min'             => 'Minimal 1 produk harus dipilih.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'bayar.required'        => 'Jumlah bayar wajib diisi.',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $items    = [];

            foreach ($request->items as $item) {
                $produk = Produk::lockForUpdate()->findOrFail($item['produk_id']);

                if ($produk->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$produk->nama} tidak mencukupi. Stok tersedia: {$produk->stok}");
                }

                $itemSubtotal = $produk->harga * $item['jumlah'];
                $subtotal    += $itemSubtotal;

                $items[] = [
                    'produk'       => $produk,
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $produk->harga,
                    'subtotal'     => $itemSubtotal,
                ];
            }

            $pajakPersen = 0; // Bisa disesuaikan
            $pajak       = $subtotal * ($pajakPersen / 100);
            $diskon      = 0;
            $total       = $subtotal + $pajak - $diskon;
            $bayar       = $request->bayar;
            $kembalian   = $bayar - $total;

            if ($kembalian < 0) {
                throw new \Exception('Jumlah bayar kurang dari total transaksi.');
            }

            $transaksi = Transaksi::create([
                'user_id'           => Auth::id(),
                'nomor_transaksi'   => Transaksi::generateNomor(),
                'nama_pelanggan'    => $request->nama_pelanggan,
                'subtotal'          => $subtotal,
                'pajak'             => $pajak,
                'diskon'            => $diskon,
                'total'             => $total,
                'bayar'             => $bayar,
                'kembalian'         => $kembalian,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status'            => 'selesai',
                'catatan'           => $request->catatan,
            ]);

            foreach ($items as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $item['produk']->id,
                    'nama_produk'  => $item['produk']->nama,
                    'harga_satuan' => $item['harga_satuan'],
                    'jumlah'       => $item['jumlah'],
                    'subtotal'     => $item['subtotal'],
                ]);

                // Kurangi stok
                $item['produk']->decrement('stok', $item['jumlah']);
            }

            DB::commit();

            return redirect()->route('kasir.struk', $transaksi->id)->with('success', 'Transaksi berhasil diproses!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function struk(Transaksi $transaksi)
    {
        $transaksi->load('detail.produk', 'user');
        return view('kasir.struk', compact('transaksi'));
    }
}
