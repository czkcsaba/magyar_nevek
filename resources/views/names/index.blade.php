@extends('layouts.app')

@section('title', 'Névlista')

@section('content')
    <section class="hero">
        <span class="eyebrow">MAGYAR KERESZTNEVEK TÁRA</span>
        <h1>Fedezd fel a <em>nevek</em> világát.</h1>
        <p>Keress a magyar keresztnevek között, szűrj kedved szerint, és nézd meg egy név minden adatát, névnapját és történelmi alakját.</p>
        <form class="hero-search" action="{{ route('names.direct') }}" method="get">
            <label class="sr-only" for="keresettNev">Pontos név keresése</label>
            <input id="keresettNev" name="name" placeholder="Írj be egy pontos nevet, pl. István..." required>
            <button class="btn btn-primary" type="submit">Név adatlapja →</button>
        </form>
        <div class="hero-badges"><span>6 API-végpont</span><span>Részletes névadatok</span><span>Névnapok és statisztikák</span></div>
    </section>

    <div class="two-column">
        <aside class="card filters-card">
            <div class="section-kicker">BÖNGÉSZÉS</div>
            <h2>Névlista szűrőkkel</h2>
            <p>Állítsd be a kívánt feltételeket.</p>

            <form method="get" action="{{ route('names.index') }}" class="filter-form">
                <label>Név keresése
                    <input type="text" name="search" maxlength="100" value="{{ request('search') }}" placeholder="Pl. Anna">
                </label>
                <label>Kezdőbetű
                    <input type="text" name="firstLetter" maxlength="2" value="{{ request('firstLetter') }}" placeholder="Pl. Á">
                </label>
                <label>Nem
                    <select name="sex">
                        <option value="">Mindegyik</option>
                        <option value="1" @selected(request('sex') === '1')>Férfi</option>
                        <option value="2" @selected(request('sex') === '2')>Női</option>
                        <option value="3" @selected(request('sex') === '3')>Uniszex</option>
                    </select>
                </label>
                <label>Anyakönyvezhetőség
                    <select name="certificate">
                        <option value="">Mindegyik</option>
                        <option value="true" @selected(request('certificate') === 'true')>Anyakönyvezhető</option>
                        <option value="false" @selected(request('certificate') === 'false')>Nem anyakönyvezhető</option>
                    </select>
                </label>
                <label>Eredetcsoport azonosítója
                    <select name="group">
                        <option value="">Mindegyik</option>
                        @foreach (['0', '1', '2', '3', '4', '100', '200'] as $csoport)
                            <option value="{{ $csoport }}" @selected(request('group') === $csoport)>Csoport {{ $csoport }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Keresés helye
                    <select name="searchIn">
                        <option value="name" @selected(request('searchIn', 'name') === 'name')>Csak a névben</option>
                        <option value="all" @selected(request('searchIn') === 'all')>Névben és leírásban</option>
                    </select>
                </label>
                <label>Találat oldalanként
                    <select name="limit">
                        @foreach (['5', '10', '15', '20'] as $darab)
                            <option value="{{ $darab }}" @selected((string)request('limit', '20') === $darab)>{{ $darab }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Visszakért API-mezők
                    <input type="text" name="fields" value="{{ request('fields', '*') }}" placeholder="* vagy sex,description">
                    <small>* = minden elérhető mező</small>
                </label>
                <button class="btn btn-primary full" type="submit">Szűrés alkalmazása →</button>
                <a class="btn btn-link full" href="{{ route('names.index') }}">Szűrők törlése</a>
            </form>
        </aside>

        <section class="card results-card">
            @include('partials.name-list')
        </section>
    </div>
@endsection
