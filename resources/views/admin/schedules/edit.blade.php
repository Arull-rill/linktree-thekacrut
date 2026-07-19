@extends('layouts.admin')

@section('title', 'Edit Jadwal')

@section('content')

    <h2 style="font-size:1.1rem; margin-bottom:16px;">Edit Jadwal</h2>

    <form class="admin-form" method="POST" action="{{ route('admin.schedules.update', $schedule) }}" style="max-width:420px;">
        @csrf
        @method('PUT')

        <label>Nama Event</label>
        <input type="text" name="event_name" value="{{ old('event_name', $schedule->event_name) }}" required>

        <label>Tanggal</label>
        <input type="date" name="event_date" value="{{ old('event_date', $schedule->event_date->format('Y-m-d')) }}" required>

        <label>Lokasi (venue)</label>
        <input type="text" name="location" value="{{ old('location', $schedule->location) }}">

        <label>Kota</label>
        <input type="text" name="city" value="{{ old('city', $schedule->city) }}">

        <label>Link Tiket</label>
        <input type="url" name="ticket_url" value="{{ old('ticket_url', $schedule->ticket_url) }}">

        <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="is_active" value="1" {{ $schedule->is_active ? 'checked' : '' }} style="width:auto; margin:0;"> Aktif
        </label>

        <div style="margin-top:16px; display:flex; gap:8px;">
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('admin.schedules.index') }}" class="btn">Batal</a>
        </div>
    </form>

@endsection
