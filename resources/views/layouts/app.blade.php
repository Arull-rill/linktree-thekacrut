<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Kacrut')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=EB+Garamond:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="brand">The Kacrut</div>
        <div class="tagline">out now: "before"</div>

        <nav class="top-nav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('schedule') }}">Schedule</a>
        </nav>

        @yield('content')

        <footer>&copy; {{ date('Y') }} The Kacrut</footer>
    </div>
</body>
</html>
