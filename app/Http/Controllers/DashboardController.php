<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->isKasir()) {
            $transaksiHariIni = Transaksi::whereDate('created_at', Carbon::today())
                ->where('user_id', $user->id)
                ->count();

            $pendapatanHariIni = Transaksi::whereDate('created_at', Carbon::today())
                ->where('user_id', $user->id)
                ->where('status', 'selesai')
                ->sum('total');

            $transaksiTerbaru = Transaksi::with('user')
                ->where('user_id', $user->id)
                ->latest()
                ->take(8)
                ->get();

            return view('dashboard_kasir', compact(
                'transaksiHariIni',
                'pendapatanHariIni',
                'transaksiTerbaru'
            ));
        }

        // Statistik utama
        $totalProduk      = Produk::where('status', 'aktif')->count();
        $transaksiHariIni = Transaksi::whereDate('created_at', Carbon::today())->count();
        $pendapatanHariIni = Transaksi::whereDate('created_at', Carbon::today())
            ->where('status', 'selesai')
            ->sum('total');
        $stokRendah = Produk::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->count();
        $stokHabis  = Produk::where('stok', 0)->count();

        // Total Pendapatan Hari Ini vs Kemarin (untuk persentase)
        $pendapatanKemarin = Transaksi::whereDate('created_at', Carbon::yesterday())
            ->where('status', 'selesai')
            ->sum('total');
        $persentasePendapatan = $pendapatanKemarin > 0
            ? round((($pendapatanHariIni - $pendapatanKemarin) / $pendapatanKemarin) * 100, 1)
            : 0;

        // Performa mingguan (7 hari terakhir)
        $performaMingguan = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $performaMingguan[] = [
                'hari'   => $tanggal->isoFormat('ddd'),
                'total'  => Transaksi::whereDate('created_at', $tanggal)
                    ->where('status', 'selesai')
                    ->sum('total'),
            ];
        }

        // Transaksi terbaru
        $transaksiTerbaru = Transaksi::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Total nilai inventaris
        $nilaiInventaris = Produk::where('status', 'aktif')
            ->selectRaw('SUM(harga * stok) as total')
            ->value('total') ?? 0;

        return view('dashboard', compact(
            'totalProduk',
            'transaksiHariIni',
            'pendapatanHariIni',
            'stokRendah',
            'stokHabis',
            'performaMingguan',
            'transaksiTerbaru',
            'nilaiInventaris',
            'persentasePendapatan'
        ));
    }
}
