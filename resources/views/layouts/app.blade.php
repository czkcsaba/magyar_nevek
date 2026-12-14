<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Magyar nevek')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=11">
</head>

<body>

    <header class="site-header">
        <div class="shell header-inner">

            <a class="logo" href="{{ route('names.index') }}">
                <span class="logo-icon">N</span>
                Magyar nevek
            </a>

            <nav>
                <a href="{{ route('names.index') }}"
                   class="{{ request()->routeIs('names.index', 'names.detail') ? 'active' : '' }}">
                    Névlista
                </a>

                <a href="{{ route('names.search') }}"
                   class="{{ request()->routeIs('names.search') ? 'active' : '' }}">
                    Keresés
                </a>

                <a href="{{ route('names.stats') }}"
                   class="{{ request()->routeIs('names.stats') ? 'active' : '' }}">
                    Statisztika
                </a>
            </nav>

        </div>
    </header>

    <main class="shell main-content">

        @if ($errors->any())
            <div class="alert danger">
                <strong>Hibás adatok!</strong>

                <ul>
                    @foreach ($errors->all() as $hiba)
                        <li>{{ $hiba }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        Magyar nevek | Laravel API kliens
    </footer>

</body>
</html>