<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Magyar utónevek keresése, névnapok, névalakok és statisztikák">
    <title>@yield('title', 'Magyar nevek') | NévTár</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('names.index') }}">
                <span class="brand-symbol">N<span>.</span></span>
                <span>Név<span class="brand-light">Tár</span><small>magyarnevek.hu API kliens</small></span>
            </a>
            <nav class="navigation" aria-label="Főmenü">
                <a class="{{ request()->routeIs('names.index') || request()->routeIs('names.detail') ? 'active' : '' }}" href="{{ route('names.index') }}">Névlista</a>
                <a class="{{ request()->routeIs('names.search') ? 'active' : '' }}" href="{{ route('names.search') }}">Összetett keresés</a>
                <a class="{{ request()->routeIs('names.stats') ? 'active' : '' }}" href="{{ route('names.stats') }}">Statisztikák</a>
            </nav>
        </div>
    </header>

    <main class="container page-main">
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Hibás szűrőbeállítás:</strong>
                <ul>
                    @foreach ($errors->all() as $hiba)
                        <li>{{ $hiba }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>NévTár · Laravel API kliens · Iskolai projekt</span>
            <a href="https://magyarnevek.hu/api-dokumentacio" target="_blank" rel="noopener noreferrer">Hivatalos API-dokumentáció ↗</a>
        </div>
    </footer>
</body>
</html>
