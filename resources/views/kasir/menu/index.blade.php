@extends('kasir.layout', ['active' => 'menu'])

@section('title', 'Kelola Menu')
@section('heading', 'Kelola Menu')

@section('content')
<div class="panel">
    <div class="top">
        <h3 style="margin:0">Daftar Menu ({{ $menus->count() }})</h3>
        <a class="btn" href="{{ route('kasir.menu.create') }}">+ Tambah Menu</a>
    </div>

    <table style="margin-top:16px">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th class="num">Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($menus as $menu)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $menu->nama_menu }}</strong><br>
                    <small>{{ $menu->deskripsi }}</small>
                </td>
                <td>{{ $menu->kategori->nama_kategori }}</td>
                <td class="num">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>
                    <span class="tag {{ $menu->is_available ? 'ok' : 'off' }}">
                        {{ $menu->is_available ? 'Tersedia' : 'Nonaktif' }}
                    </span>
                </td>
                <td>
                    <div class="actions">
                        <a class="btn dark" href="{{ route('kasir.menu.edit', $menu) }}">Edit</a>
                        <form action="{{ route('kasir.menu.destroy', $menu) }}" method="POST"
                              onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada menu. Klik "Tambah Menu" untuk memulai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
