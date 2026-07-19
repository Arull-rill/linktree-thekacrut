@extends('layouts.app')

@section('title', 'The Kacrut — Schedule')

@section('content')

    <div class="link-list">
        @forelse($schedules as $schedule)
            <div class="link-item" style="text-align:left; cursor:default;">
                <div>{{ $schedule->event_name }}</div>
                <div style="font-family:'EB Garamond', serif; text-transform:none; color: var(--text-muted); font-size: 0.85rem; margin-top:6px;">
                    {{ $schedule->event_date->translatedFormat('d F Y') }}
                    @if($schedule->location) &middot; {{ $schedule->location }} @endif
                    @if($schedule->city) , {{ $schedule->city }} @endif
                </div>
                @if($schedule->ticket_url)
                    <a href="{{ $schedule->ticket_url }}" target="_blank" rel="noopener"
                       style="display:inline-block; margin-top:10px; font-size:0.75rem; color: var(--accent); text-transform:uppercase; letter-spacing:0.08em;">
                        Tickets &rarr;
                    </a>
                @endif
            </div>
        @empty
            <p style="color: var(--text-muted); font-size: 0.9rem;">Belum ada jadwal.</p>
        @endforelse
    </div>

@endsection
