<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user');

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nomor_transaksi', 'like', "%{$cari}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $transaksi          = $query->latest()->paginate(10)->withQueryString();
        $totalHariIni       = Transaksi::whereDate('created_at', today())->where('status', 'selesai')->sum('total');
        $totalStrukhariIni  = Transaksi::whereDate('created_at', today())->count();
        $totalDikembalikan  = Transaksi::whereDate('created_at', today())->where('status', 'dikembalikan')->count();

        return view('transaksi.index', compact('transaksi', 'totalHariIni', 'totalStrukhariIni', 'totalDikembalikan'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('detail.produk', 'user');
        return view('transaksi.show', compact('transaksi'));
    }

    public function batalkan(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'selesai') {
            return back()->with('error', 'Hanya transaksi dengan status selesai yang dapat dibatalkan.');
        }

        foreach ($transaksi->detail as $detail) {
            if ($detail->produk) {
                $detail->produk->increment('stok', $detail->jumlah);
            }
        }

        $transaksi->update(['status' => 'dikembalikan']);

        return back()->with('success', 'Transaksi berhasil dikembalikan dan stok sudah dipulihkan.');
    }
}
