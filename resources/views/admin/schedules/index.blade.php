@extends('layouts.admin')

@section('title', 'Admin — Schedule')

@section('content')

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="font-size:1.1rem;">Schedule</h2>
        <a href="{{ route('admin.schedules.create') }}" class="btn">+ Tambah Jadwal</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Event</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules as $schedule)
                <tr>
                    <td>{{ $schedule->event_date->format('d/m/Y') }}</td>
                    <td>{{ $schedule->event_name }}</td>
                    <td>{{ $schedule->location }} {{ $schedule->city ? ', '.$schedule->city : '' }}</td>
                    <td>{{ $schedule->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td style="display:flex; gap:8px;">
                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn">Edit</a>
                        <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" onsubmit="return confirm('Yakin hapus jadwal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada jadwal.</td></tr>
            @endforelse
        </tbody>
    </table>

@endsection
