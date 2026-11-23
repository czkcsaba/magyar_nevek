
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Magyar nevek') | Laravel kliens</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=10">
</head>
<body>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="logo" href="{{ route('names.index') }}">
                <span class="logo-icon">N</span>
                Magyar nevek
                <small>Laravel Client</small>
            </a>

            <nav>
                <a class="{{ request()->routeIs('names.index', 'names.detail') ? 'active' : '' }}"
                   href="{{ route('names.index') }}">Névlista</a>
                <a class="{{ request()->routeIs('names.search') ? 'active' : '' }}"
                   href="{{ route('names.search') }}">Keresés</a>
                <a class="{{ request()->routeIs('names.stats') ? 'active' : '' }}"
                   href="{{ route('names.stats') }}">Statisztika</a>
            </nav>
        </div>
    </header>

    <main class="shell main-content">
        @if ($errors->any())
            <div class="alert danger">
                <strong>Javítsd ki a hibákat:</strong>
                <ul>
                    @foreach ($errors->all() as $hiba)
                        <li>{{ $hiba }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
