<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — The Kacrut')</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=EB+Garamond&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body" style="background-color: var(--bg); color: var(--text);">
    <div class="admin-wrapper">
        <div class="admin-header">
            <div>
                <div class="brand" style="font-size:1.1rem;">The Kacrut — Admin</div>
                <nav style="margin-top:8px; display:flex; gap:16px; font-size:0.85rem;">
                    <a href="{{ route('admin.links.index') }}">Links</a>
                    <a href="{{ route('admin.schedules.index') }}">Schedule</a>
                    <a href="{{ route('admin.subscribers.index') }}">Subscribers</a>
                    <a href="{{ route('home') }}" target="_blank">Lihat Situs &rarr;</a>
                </nav>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Logout</button>
            </form>
        </div>

        @if (session('success'))
            <div style="color: var(--accent); margin-bottom: 16px; font-size: 0.9rem;">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
