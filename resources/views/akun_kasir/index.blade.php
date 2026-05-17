@extends('layouts.app')

@section('title', 'Akun Kasir')
@section('page-title', 'Manajemen Akun Kasir')
@section('page-sub', 'Tambah dan kelola akun kasir.')

@section('topbar-actions')
    <a href="{{ route('akun-kasir.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Kasir Baru
    </a>
@endsection

@section('content')

{{-- Filter --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px;">
        <form method="GET" action="{{ route('akun-kasir.index') }}">
            <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                <div class="search-bar" style="flex:1;min-width:220px;">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / email kasir...">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->filled('cari'))
                    <a href="{{ route('akun-kasir.index') }}" class="btn btn-secondary"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kasir</th>
                    <th>Email</th>
                    <th>Password (Plain)</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kasir as $u)
                <tr>
                    <td style="color:var(--gray);">{{ $loop->iteration + (($kasir->currentPage() - 1) * $kasir->perPage()) }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:10px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:13px;font-weight:800;">
                                {{ strtoupper(substr($u->name, 0, 2)) }}
                            </div>
                            <strong>{{ $u->name }}</strong>
                        </div>
                    </td>
                    <td style="color:var(--gray);font-size:13px;">{{ $u->email }}</td>
                    <td style="font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, \"Liberation Mono\", \"Courier New\", monospace;font-size:12.5px;">
                        {{ $u->password }}
                    </td>
                    <td style="color:var(--gray);font-size:13px;">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('akun-kasir.edit', $u->id) }}" class="btn btn-secondary btn-sm btn-icon" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('akun-kasir.destroy', $u->id) }}" method="POST"
                                onsubmit="return confirm('Hapus akun kasir {{ addslashes($u->name) }}?')">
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
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-users" style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-light);"></i>
                        Belum ada akun kasir. <a href="{{ route('akun-kasir.create') }}" class="auth-link">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kasir->hasPages())
    <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:center;">
        {{ $kasir->links() }}
    </div>
    @endif
</div>

@endsection

