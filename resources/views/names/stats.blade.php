
@extends('layouts.app')

@section('title', 'Statisztika')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">MAGYAR KERESZTNEVEK</div>
            <h1>Statisztika</h1>
        </div>
    </div>

    <section class="panel">
        <form method="get" action="{{ route('names.stats') }}" class="filters">
            <label><span>Nevek</span><input type="text" name="name" value="{{ request('name') }}" placeholder="Anna,Péter"></label>
            <label><span>Év</span><input type="text" name="year" value="{{ request('year') }}"></label>
            <label><span>Összehasonlítás</span><input type="text" name="compare" value="{{ request('compare') }}"></label>
            <label><span>Nem</span>
                <select name="sex">
                    <option value="">Mindegyik</option>
                    <option value="1" @selected(request('sex') === '1')>Férfi</option>
                    <option value="2" @selected(request('sex') === '2')>Női</option>
                    <option value="3" @selected(request('sex') === '3')>Uniszex</option>
                </select>
            </label>
            <label><span>Maximum találat</span>
                <select name="limit">
                    @foreach ([5, 10, 15, 20] as $darab)
                        <option value="{{ $darab }}" @selected(request('limit', '20') == $darab)>{{ $darab }}</option>
                    @endforeach
                </select>
            </label>
            <div class="filter-actions">
                <button class="btn primary" type="submit">Lekérés</button>
                <a class="btn ghost" href="{{ route('names.stats') }}">Visszaállítás</a>
            </div>
        </form>
    </section>

    @if ($vanKereses)
        <section class="panel table-panel">
            <div class="table-heading"><h2>Eredmények</h2></div>
            @if ($hiba)
                <div class="alert danger list-alert">{{ $hiba }}</div>
            @elseif (empty($adatok))
                <p class="empty">Nincs adat.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Név</th><th>Év</th><th>Első utónév</th><th>Második utónév</th><th>Nem</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($adatok as $adat)
                                <tr>
                                    <td class="name-cell">
                                        <a href="{{ route('names.detail', ['name' => $adat['name'] ?? '']) }}">{{ $adat['name'] ?? '—' }}</a>
                                    </td>
                                    <td>{{ $adat['year'] ?? '—' }}</td>
                                    <td>{{ $adat['first'] ?? '—' }}</td>
                                    <td>{{ $adat['middle'] ?? '—' }}</td>
                                    <td>{{ ['1' => 'Férfi', '2' => 'Női', '3' => 'Uniszex'][(string)($adat['sex'] ?? '')] ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
@endsection
