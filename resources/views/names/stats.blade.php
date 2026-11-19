@extends('layouts.app')

@section('title', 'Népszerűségi statisztikák')

@section('content')
    <section class="section-intro">
        <span class="eyebrow">/STATS</span>
        <h1>Névstatisztikák</h1>
        <p>Nézd meg egy vagy több név előfordulását adott években, és hasonlíts össze időszakokat.</p>
    </section>

    <section class="card search-panel">
        <form method="get" action="{{ route('names.stats') }}" class="form-grid">
            <label class="span-2">Nevek (vesszővel elválasztva)
                <input type="text" name="name" value="{{ request('name') }}" placeholder="Pl. Anna,Péter">
            </label>
            <label>Év vagy időszak
                <input type="text" name="year" value="{{ request('year') }}" placeholder="2023 vagy 2015-2023">
            </label>
            <label>Összehasonlítandó évek
                <input type="text" name="compare" value="{{ request('compare') }}" placeholder="2020,2021,2022">
            </label>
            <label>Nem
                <select name="sex">
                    <option value="">Mindegyik</option>
                    <option value="1" @selected(request('sex') === '1')>Férfi</option>
                    <option value="2" @selected(request('sex') === '2')>Női</option>
                    <option value="3" @selected(request('sex') === '3')>Uniszex</option>
                </select>
            </label>
            <label>Maximum találat
                <select name="limit">
                    @foreach (['5', '10', '15', '20'] as $darab)
                        <option value="{{ $darab }}" @selected((string)request('limit', '20') === $darab)>{{ $darab }}</option>
                    @endforeach
                </select>
            </label>
            <div class="form-actions span-full">
                <button type="submit" class="btn btn-primary">Statisztikák lekérése →</button>
                <a class="btn btn-outline" href="{{ route('names.stats') }}">Törlés</a>
            </div>
        </form>
    </section>

    <section class="card results-card roomy">
        <div class="result-heading">
            <div><h2>Statisztikai adatok</h2><p>Forrás: magyarnevek.hu – GET /stats</p></div>
        </div>
        @if ($hiba)
            <div class="alert alert-error">{{ $hiba }}</div>
        @elseif (!$vanKereses)
            <div class="empty-state">Adj meg egy nevet vagy egy évet a statisztikák lekéréséhez.</div>
        @elseif (count($adatok ?? []) === 0)
            <div class="empty-state">Nincs statisztikai adat a megadott feltételekhez.</div>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>Név</th><th>Év</th><th>Első utónév</th><th>Második utónév</th><th>Nem</th></tr></thead>
                    <tbody>
                        @foreach ($adatok as $adat)
                            <tr>
                                <td><a class="table-link" href="{{ route('names.detail', ['name' => $adat['name'] ?? '']) }}">{{ $adat['name'] ?? '–' }}</a></td>
                                <td>{{ $adat['year'] ?? '–' }}</td>
                                <td>{{ $adat['first'] ?? '–' }}</td>
                                <td>{{ $adat['middle'] ?? '–' }}</td>
                                <td>{{ ['1' => 'Férfi', '2' => 'Női', '3' => 'Uniszex'][(string)($adat['sex'] ?? '')] ?? '–' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="table-footer">{{ count($adatok) }} sor érkezett az API-tól. A /stats végpont egy kérésben legfeljebb 20 sort ad vissza.</p>
        @endif
    </section>
@endsection
