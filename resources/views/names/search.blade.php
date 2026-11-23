
@extends('layouts.app')

@section('title', 'Keresés')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">MAGYAR KERESZTNEVEK</div>
            <h1>Részletes keresés</h1>
        </div>
    </div>

    <section class="panel form-panel">
        <form action="{{ route('names.search') }}" method="get">
            <div class="form-grid">
                <label><span>Keresés</span><input type="text" name="q" value="{{ request('q') }}"></label>
                <label><span>Nem</span>
                    <select name="sex">
                        <option value="">Mindegyik</option>
                        <option value="1" @selected(request('sex') === '1')>Férfi</option>
                        <option value="2" @selected(request('sex') === '2')>Női</option>
                        <option value="3" @selected(request('sex') === '3')>Uniszex</option>
                    </select>
                </label>
                <label><span>Anyakönyvezhető</span>
                    <select name="certificate">
                        <option value="">Mindegyik</option>
                        <option value="true" @selected(request('certificate') === 'true')>Igen</option>
                        <option value="false" @selected(request('certificate') === 'false')>Nem</option>
                    </select>
                </label>
                <label><span>Eredetcsoport</span><input type="number" min="0" name="group" value="{{ request('group') }}"></label>
                <label><span>Név eleje</span><input type="text" name="nameStart" value="{{ request('nameStart') }}"></label>
                <label><span>Név vége</span><input type="text" name="nameEnd" value="{{ request('nameEnd') }}"></label>
                <label><span>Leírás tartalmazza</span><input type="text" name="descContains" value="{{ request('descContains') }}"></label>
                <label><span>Magánhangzók</span><input type="text" name="containVowels" value="{{ request('containVowels') }}"></label>
                <label><span>Mássalhangzók</span><input type="text" name="containConsonants" value="{{ request('containConsonants') }}"></label>
                <label><span>Minimum szótag</span><input type="number" min="1" max="50" name="syllableMin" value="{{ request('syllableMin') }}"></label>
                <label><span>Maximum szótag</span><input type="number" min="1" max="50" name="syllableMax" value="{{ request('syllableMax') }}"></label>
                <label><span>Névnap ettől</span><input type="text" name="namedayFrom" value="{{ request('namedayFrom') }}" placeholder="3-15"></label>
                <label><span>Névnap eddig</span><input type="text" name="namedayTo" value="{{ request('namedayTo') }}" placeholder="8-20"></label>
                <label><span>Oldalanként</span>
                    <select name="limit">
                        @foreach ([5, 10, 15, 20] as $darab)
                            <option value="{{ $darab }}" @selected(request('limit', '20') == $darab)>{{ $darab }}</option>
                        @endforeach
                    </select>
                </label>
                <label><span>Mezők</span><input type="text" name="fields" value="{{ request('fields', '*') }}"></label>
            </div>

            <div class="checkboxes">
                <label><input type="checkbox" name="vhLow" value="true" @checked(request('vhLow') === 'true')> Mély hangrend</label>
                <label><input type="checkbox" name="vhMixed" value="true" @checked(request('vhMixed') === 'true')> Vegyes hangrend</label>
                <label><input type="checkbox" name="vhHigh" value="true" @checked(request('vhHigh') === 'true')> Magas hangrend</label>
                <label><input type="checkbox" name="containVowelsOnly" value="true" @checked(request('containVowelsOnly') === 'true')> Csak ezek a magánhangzók</label>
                <label><input type="checkbox" name="containConsonantsOnly" value="true" @checked(request('containConsonantsOnly') === 'true')> Csak ezek a mássalhangzók</label>
            </div>

            <div class="form-actions">
                <a class="btn ghost" href="{{ route('names.search') }}">Visszaállítás</a>
                <button class="btn primary" type="submit">Keresés</button>
            </div>
        </form>
    </section>

    @if ($vanKereses)
        <section class="panel table-panel">
            @include('partials.name-list')
        </section>
    @endif
@endsection
