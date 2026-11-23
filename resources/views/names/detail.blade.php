
@extends('layouts.app')

@section('title', $name)

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">NÉVADATLAP</div>
            <h1>{{ $name }}</h1>
        </div>
        <a class="btn ghost" href="{{ route('names.index') }}">← Vissza a névlistához</a>
    </div>

    @if (!$nev)
        <div class="alert danger">{{ $hibak['nev'] ?? 'Nincs adat.' }}</div>
    @else
        <section class="panel table-panel">
            <div class="table-heading"><h2>A név adatai</h2></div>
            <div class="table-wrap">
                <table>
                    <tbody>
                        @foreach ($nev as $kulcs => $ertek)
                            <tr>
                                <th class="detail-key">{{ $kulcs == 'sex' ? 'Nem' : $kulcs }}</th>
                                <td class="wrap-text">
                                    @if ($kulcs == 'sex')
                                        @if ($ertek == 1)
                                            Férfi
                                        @elseif ($ertek == 2)
                                            Nő
                                        @elseif ($ertek == 3)
                                            Uniszex
                                        @else
                                            Nincs adat
                                        @endif
                                    @elseif (is_bool($ertek))
                                        {{ $ertek ? 'Igen' : 'Nem' }}
                                    @elseif (is_array($ertek))
                                        {{ json_encode($ertek, JSON_UNESCAPED_UNICODE) }}
                                    @else
                                        {{ $ertek ?? '—' }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel table-panel">
            <div class="table-heading"><h2>Névnapok</h2></div>
            @if (isset($hibak['nevnapok']))
                <div class="alert danger list-alert">{{ $hibak['nevnapok'] }}</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Dátum</th><th>Fő névnap</th></tr></thead>
                        <tbody>
                            @forelse (($nevnapok['dates'] ?? []) as $datum)
                                <tr>
                                    <td class="name-cell">{{ $datum['hu'] ?? $datum['iso'] ?? '—' }}</td>
                                    <td>{{ !empty($datum['main']) ? 'Igen' : 'Nem' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="empty">Nincs adat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="panel table-panel">
            <div class="table-heading"><h2>Történelmi névalakok</h2></div>
            @if (isset($hibak['nevalakok']))
                <div class="alert danger list-alert">{{ $hibak['nevalakok'] }}</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Típus</th><th>Névalakok</th></tr></thead>
                        <tbody>
                            @forelse (($nevalakok['forms'] ?? []) as $tipus => $alakok)
                                <tr>
                                    <td class="name-cell">{{ $tipus }}</td>
                                    <td class="wrap-text">{{ is_array($alakok) ? implode(', ', $alakok) : $alakok }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="empty">Nincs adat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <a class="btn primary" href="{{ route('names.stats', ['name' => $name]) }}">Statisztika</a>
    @endif
@endsection
