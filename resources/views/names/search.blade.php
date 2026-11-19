@extends('layouts.app')

@section('title', 'Összetett keresés')

@section('content')
    <section class="section-intro">
        <span class="eyebrow">/SEARCH</span>
        <h1>Összetett névkeresés</h1>
        <p>Szűrj a név eleje, vége, magánhangzók, mássalhangzók, szótagok és névnapok szerint is.</p>
    </section>

    <section class="card search-panel">
        <form method="get" action="{{ route('names.search') }}">
            <h2>Alap szűrők</h2>
            <div class="form-grid">
                <label class="span-2">Keresési szöveg (névben és leírásban)
                    <input type="text" name="q" maxlength="100" value="{{ request('q') }}" placeholder="Pl. virág, Anna...">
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
                        <option value="true" @selected(request('certificate') === 'true')>Igen</option>
                        <option value="false" @selected(request('certificate') === 'false')>Nem</option>
                    </select>
                </label>
                <label>Eredetcsoport azonosítója
                    <input type="number" name="group" min="0" value="{{ request('group') }}" placeholder="Pl. 1">
                </label>
                <label>Leírás tartalmazza
                    <input type="text" name="descContains" value="{{ request('descContains') }}" placeholder="Pl. magyar">
                </label>
                <label>Név ezzel kezdődik
                    <input type="text" name="nameStart" value="{{ request('nameStart') }}" placeholder="Pl. An">
                </label>
                <label>Név erre végződik
                    <input type="text" name="nameEnd" value="{{ request('nameEnd') }}" placeholder="Pl. na">
                </label>
            </div>

            <div class="form-divider"></div>
            <h2>Hangok és szótagok</h2>
            <p class="helper-text">Jelöld be, mely hangrendi csoportokat kéred, vagy add meg a kötelező magán- és mássalhangzókat.</p>
            <div class="checkbox-grid">
                <label><input type="checkbox" name="vhLow" value="true" @checked(request('vhLow') === 'true')> Mély hangrend</label>
                <label><input type="checkbox" name="vhMixed" value="true" @checked(request('vhMixed') === 'true')> Vegyes hangrend</label>
                <label><input type="checkbox" name="vhHigh" value="true" @checked(request('vhHigh') === 'true')> Magas hangrend</label>
            </div>
            <div class="form-grid">
                <label>Magánhangzókat tartalmaz
                    <input type="text" name="containVowels" value="{{ request('containVowels') }}" placeholder="Pl. a,e">
                </label>
                <label>Mássalhangzókat tartalmaz
                    <input type="text" name="containConsonants" value="{{ request('containConsonants') }}" placeholder="Pl. cs,r">
                </label>
            </div>
            <div class="checkbox-grid extra-checks">
                <label><input type="checkbox" name="containVowelsOnly" value="true" @checked(request('containVowelsOnly') === 'true')> Csak a felsorolt magánhangzókat</label>
                <label><input type="checkbox" name="containConsonantsOnly" value="true" @checked(request('containConsonantsOnly') === 'true')> Csak a felsorolt mássalhangzókat</label>
            </div>
            <div class="form-grid">
                <label>Minimum szótagszám
                    <input type="number" min="1" max="50" name="syllableMin" value="{{ request('syllableMin') }}" placeholder="Pl. 2">
                </label>
                <label>Maximum szótagszám
                    <input type="number" min="1" max="50" name="syllableMax" value="{{ request('syllableMax') }}" placeholder="Pl. 4">
                </label>
            </div>

            <div class="form-divider"></div>
            <h2>Névnap és megjelenítés</h2>
            <div class="form-grid">
                <label>Névnap ettől (hónap-nap)
                    <input type="text" name="namedayFrom" value="{{ request('namedayFrom') }}" placeholder="3-15">
                </label>
                <label>Névnap eddig (hónap-nap)
                    <input type="text" name="namedayTo" value="{{ request('namedayTo') }}" placeholder="8-20">
                </label>
                <label>Találat oldalanként
                    <select name="limit">
                        @foreach (['5', '10', '15', '20'] as $darab)
                            <option value="{{ $darab }}" @selected((string)request('limit', '20') === $darab)>{{ $darab }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Visszakért mezők
                    <input type="text" name="fields" value="{{ request('fields', '*') }}" placeholder="* = minden mező">
                </label>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Keresés indítása →</button>
                <a class="btn btn-outline" href="{{ route('names.search') }}">Szűrők törlése</a>
            </div>
        </form>
    </section>

    <section class="card results-card roomy">
        @if (!$vanKereses)
            <div class="result-heading"><div><h2>Keresési találatok</h2></div></div>
            <div class="empty-state">Legalább egy szűrőt adj meg, és nyomd meg a Keresés gombot.</div>
        @else
            @include('partials.name-list')
        @endif
    </section>
@endsection
