@extends('layouts.admin')

@section('title', 'Admin — Links')

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="font-size:1.1rem;">Links</h2>
        <a href="{{ route('admin.links.create') }}" class="btn">+ Tambah Link</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Judul</th>
                <th>URL</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($links as $link)
                <tr>
                    <td>{{ $link->order }}</td>
                    <td>{{ $link->title }}</td>
                    <td><a href="{{ $link->url }}" target="_blank" style="color:var(--accent);">{{ \Illuminate\Support\Str::limit($link->url, 40) }}</a></td>
                    <td>{{ $link->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td style="display:flex; gap:8px;">
                        <a href="{{ route('admin.links.edit', $link) }}" class="btn">Edit</a>
                        <form method="POST" action="{{ route('admin.links.destroy', $link) }}" onsubmit="return confirm('Yakin hapus link ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada link.</td></tr>
            @endforelse
        </tbody>
    </table>

@endsection
