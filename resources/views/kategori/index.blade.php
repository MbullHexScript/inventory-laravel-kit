@extends('layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')
@section('page-sub', 'Kelola kategori produk toko Anda.')

@section('topbar-actions')
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Kategori Baru
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $kat)
                <tr>
                    <td style="color:var(--gray);">{{ $loop->iteration }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:14px;">
                                <i class="fas fa-tag"></i>
                            </div>
                            <strong>{{ $kat->nama }}</strong>
                        </div>
                    </td>
                    <td style="color:var(--gray);max-width:300px;">{{ $kat->deskripsi ?: '—' }}</td>
                    <td>
                        <span class="badge badge-in">{{ $kat->produk_count }} Produk</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('kategori.edit', $kat->id) }}" class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST"
                                onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-tags" style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-light);"></i>
                        Belum ada kategori. <a href="{{ route('kategori.create') }}" class="auth-link">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kategori->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:center;">
        {{ $kategori->links() }}
    </div>
    @endif
</div>
@endsection
