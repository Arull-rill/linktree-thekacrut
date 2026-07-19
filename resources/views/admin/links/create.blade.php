@extends('layouts.admin')

@section('title', 'Tambah Link')

@section('content')

    <h2 style="font-size:1.1rem; margin-bottom:16px;">Tambah Link</h2>

    <form class="admin-form" method="POST" action="{{ route('admin.links.store') }}" style="max-width:420px;">
        @csrf

        <label>Judul</label>
        <input type="text" name="title" value="{{ old('title') }}" required>

        <label>URL</label>
        <input type="url" name="url" value="{{ old('url') }}" required placeholder="https://...">

        <label>Urutan (angka kecil tampil duluan)</label>
        <input type="number" name="order" value="{{ old('order', 0) }}">

        <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="is_active" value="1" checked style="width:auto; margin:0;"> Aktif
        </label>

        <div style="margin-top:16px; display:flex; gap:8px;">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.links.index') }}" class="btn">Batal</a>
        </div>
    </form>

@endsection
