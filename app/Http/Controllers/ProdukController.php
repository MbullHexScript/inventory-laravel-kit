<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        // Filter pencarian
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('sku', 'like', "%{$cari}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter status
        if ($request->filled('status')) {
            if ($request->status === 'stok_rendah') {
                $query->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0);
            } elseif ($request->status === 'habis') {
                $query->where('stok', 0);
            } else {
                $query->where('status', $request->status);
            }
        }

        $produk    = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $kategori  = Kategori::orderBy('nama')->get();

        // Statistik inventaris
        $totalNilai    = Produk::where('status', 'aktif')->selectRaw('SUM(harga * stok) as total')->value('total') ?? 0;
        $totalStokRendah = Produk::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->count();
        $totalKategori = Kategori::count();

        return view('produk.index', compact('produk', 'kategori', 'totalNilai', 'totalStokRendah', 'totalKategori'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama')->get();
        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategori,id',
            'sku'          => 'required|string|max:100|unique:produk,sku',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'       => 'required|in:aktif,nonaktif',
        ], [
            'nama.required'        => 'Nama produk wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists'   => 'Kategori tidak ditemukan.',
            'sku.required'         => 'SKU wajib diisi.',
            'sku.unique'           => 'SKU sudah digunakan.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa angka bulat.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['nama', 'kategori_id', 'sku', 'harga', 'stok', 'stok_minimum', 'deskripsi', 'status']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori', 'detailTransaksi.transaksi');
        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama')->get();
        return view('produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama'         => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategori,id',
            'sku'          => 'required|string|max:100|unique:produk,sku,' . $produk->id,
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'       => 'required|in:aktif,nonaktif',
        ], [
            'nama.required'        => 'Nama produk wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'sku.required'         => 'SKU wajib diisi.',
            'sku.unique'           => 'SKU sudah digunakan produk lain.',
            'harga.required'       => 'Harga wajib diisi.',
            'stok.required'        => 'Stok wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.max'           => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['nama', 'kategori_id', 'sku', 'harga', 'stok', 'stok_minimum', 'deskripsi', 'status']);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->detailTransaksi()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
