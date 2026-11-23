
@extends('layouts.app')

@section('title', 'Névlista')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">MAGYAR KERESZTNEVEK</div>
            <h1>Névlista</h1>
        </div>
    </div>

    <section class="panel">
        <form action="{{ route('names.direct') }}" method="get" class="filters">
            <label class="grow">
                <span>Keresés pontos névre</span>
                <input type="text" name="name" placeholder="Például: Anna" required>
            </label>
            <button class="btn primary" type="submit">Név keresése</button>
        </form>
    </section>

    <section class="panel">
        <div class="table-heading"><h2>Szűrők</h2></div>
        <form action="{{ route('names.index') }}" method="get" class="filters">
            <label>
                <span>Név</span>
                <input type="text" name="search" value="{{ request('search') }}">
            </label>
            <label>
                <span>Kezdőbetű</span>
                <input type="text" name="firstLetter" maxlength="2" value="{{ request('firstLetter') }}">
            </label>
            <label>
                <span>Nem</span>
                <select name="sex">
                    <option value="">Mindegyik</option>
                    <option value="1" @selected(request('sex') === '1')>Férfi</option>
                    <option value="2" @selected(request('sex') === '2')>Női</option>
                    <option value="3" @selected(request('sex') === '3')>Uniszex</option>
                </select>
            </label>
            <label>
                <span>Anyakönyvezhető</span>
                <select name="certificate">
                    <option value="">Mindegyik</option>
                    <option value="true" @selected(request('certificate') === 'true')>Igen</option>
                    <option value="false" @selected(request('certificate') === 'false')>Nem</option>
                </select>
            </label>
            <label>
                <span>Eredetcsoport</span>
                <select name="group">
                    <option value="">Mindegyik</option>
                    @foreach (['0', '1', '2', '3', '4', '100', '200'] as $csoport)
                        <option value="{{ $csoport }}" @selected(request('group') === $csoport)>{{ $csoport }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Keresés helye</span>
                <select name="searchIn">
                    <option value="name" @selected(request('searchIn', 'name') === 'name')>Névben</option>
                    <option value="all" @selected(request('searchIn') === 'all')>Mindenhol</option>
                </select>
            </label>
            <label>
                <span>Oldalanként</span>
                <select name="limit">
                    @foreach ([5, 10, 15, 20] as $darab)
                        <option value="{{ $darab }}" @selected(request('limit', '20') == $darab)>{{ $darab }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Mezők</span>
                <input type="text" name="fields" value="{{ request('fields', '*') }}">
            </label>
            <div class="filter-actions">
                <button class="btn primary" type="submit">Szűrés</button>
                <a class="btn ghost" href="{{ route('names.index') }}">Visszaállítás</a>
            </div>
        </form>
    </section>

    <section class="panel table-panel">
        @include('partials.name-list')
    </section>
@endsection
