@extends('layouts.admin')

@section('title', 'Edit Link')

@section('content')

    <h2 style="font-size:1.1rem; margin-bottom:16px;">Edit Link</h2>

    <form class="admin-form" method="POST" action="{{ route('admin.links.update', $link) }}" style="max-width:420px;">
        @csrf
        @method('PUT')

        <label>Judul</label>
        <input type="text" name="title" value="{{ old('title', $link->title) }}" required>

        <label>URL</label>
        <input type="url" name="url" value="{{ old('url', $link->url) }}" required>

        <label>Urutan (angka kecil tampil duluan)</label>
        <input type="number" name="order" value="{{ old('order', $link->order) }}">

        <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="is_active" value="1" {{ $link->is_active ? 'checked' : '' }} style="width:auto; margin:0;"> Aktif
        </label>

        <div style="margin-top:16px; display:flex; gap:8px;">
            <button type="submit" class="btn">Update</button>
            <a href="{{ route('admin.links.index') }}" class="btn">Batal</a>
        </div>
    </form>

@endsection
