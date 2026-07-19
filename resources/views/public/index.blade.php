@extends('layouts.app')

@section('title', 'The Kacrut — Links')

@section('content')

    <div class="link-list">
        @forelse($links as $link)
            <a class="link-item" href="{{ $link->url }}" target="_blank" rel="noopener">
                {{ $link->title }}
            </a>
        @empty
            <p style="color: var(--text-muted); font-size: 0.9rem;">Belum ada link.</p>
        @endforelse
    </div>

    <div class="signup-box">
        <p>Sign up buat dapetin kabar terbaru, rilisan, dan info tiket.</p>

        <form class="signup-form" method="POST" action="{{ route('subscribe') }}">
            @csrf
            <input type="email" name="email" placeholder="email kamu" required value="{{ old('email') }}">
            <button type="submit">Sign Up</button>
        </form>

        @if (session('success'))
            <div class="form-success">{{ session('success') }}</div>
        @endif

        @error('email')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

@endsection
