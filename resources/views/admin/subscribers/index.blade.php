@extends('layouts.admin')

@section('title', 'Admin — Subscribers')

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="font-size:1.1rem;">Subscribers ({{ $subscribers->count() }})</h2>
        <a href="{{ route('admin.subscribers.export') }}" class="btn">Export CSV</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Email</th>
                <th>Tanggal Daftar</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($subscribers as $subscriber)
                <tr>
                    <td>{{ $subscriber->email }}</td>
                    <td>{{ $subscriber->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}" onsubmit="return confirm('Yakin hapus subscriber ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada subscriber.</td></tr>
            @endforelse
        </tbody>
    </table>

@endsection
