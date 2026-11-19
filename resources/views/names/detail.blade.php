@extends('layouts.app')

@section('title', $name . ' – névadatlap')

@section('content')
    <div class="breadcrumb"><a href="{{ route('names.index') }}">← Vissza a névlistához</a></div>

    @if (!$nev)
        <section class="card detail-card">
            <span class="eyebrow">NÉVADATLAP</span>
            <h1>{{ $name }}</h1>
            <div class="alert alert-error">{{ $hibak['nev'] ?? 'Nem sikerült a név lekérése.' }}</div>
        </section>
    @else
        <section class="detail-hero card">
            <div>
                <div class="section-kicker">NÉVADATLAP · /names/{name}</div>
                <h1>{{ $nev['name'] ?? $name }}</h1>
                <div class="detail-pills">
                    @if (isset($nev['sex']))
                        <span class="pill">{{ ['1' => 'Férfinév', '2' => 'Női név', '3' => 'Uniszex név'][(string)$nev['sex']] ?? 'Nem: ' . $nev['sex'] }}</span>
                    @endif
                    @if (array_key_exists('certificate', $nev))
                        <span class="pill {{ $nev['certificate'] ? 'pill-success' : 'pill-muted' }}">{{ $nev['certificate'] ? 'Anyakönyvezhető' : 'Nem anyakönyvezhető' }}</span>
                    @endif
                    @if (isset($nev['group']))
                        <span class="pill">Eredetcsoport: {{ $nev['group'] }}</span>
                    @endif
                </div>
            </div>
            <span class="hero-letter">{{ mb_strtoupper(mb_substr($nev['name'] ?? $name, 0, 1)) }}</span>
        </section>

        <div class="detail-grid">
            <section class="card detail-card">
                <div class="section-kicker">01 · ALAPADATOK</div>
                <h2>A név jelentése és eredete</h2>
                <p class="description">{{ $nev['description'] ?? 'Nincs magyar leírás.' }}</p>
                <div class="rule"></div>
                <h3>Angol leírás</h3>
                <p class="description muted">{{ $nev['descriptionEnglish'] ?? 'Nincs angol leírás.' }}</p>
                <div class="detail-table">
                    <div><span>Kiejtés / tagolás</span><strong>{{ $nev['phonetic'] ?? 'Nincs adat' }}</strong></div>
                    <div><span>Eredetcsoport</span><strong>{{ $nev['group'] ?? 'Nincs adat' }}</strong></div>
                    <div><span>Névnapok API-hivatkozása</span><strong class="break-word">{{ $nev['namedays'] ?? 'Nincs adat' }}</strong></div>
                    @foreach ($nev as $kulcs => $ertek)
                        @if (!in_array($kulcs, ['name', 'sex', 'description', 'descriptionEnglish', 'phonetic', 'certificate', 'group', 'namedays'], true) && (is_string($ertek) || is_numeric($ertek) || is_bool($ertek)))
                            <div><span>{{ $kulcs }}</span><strong>{{ is_bool($ertek) ? ($ertek ? 'Igen' : 'Nem') : $ertek }}</strong></div>
                        @endif
                    @endforeach
                </div>
            </section>

            <div class="side-stack">
                <section class="card detail-card">
                    <div class="section-kicker">02 · /namedays/{name}</div>
                    <h2>Névnapok</h2>
                    @if (isset($hibak['nevnapok']))
                        <div class="alert alert-error">{{ $hibak['nevnapok'] }}</div>
                    @else
                        @forelse (($nevnapok['dates'] ?? []) as $datum)
                            <div class="nameday-row">
                                <div>
                                    <strong>{{ $datum['hu'] ?? ($datum['iso'] ?? 'Ismeretlen dátum') }}</strong>
                                    <small>{{ $datum['en'] ?? '' }} · {{ $datum['iso'] ?? '' }}</small>
                                </div>
                                @if (!empty($datum['main']))<span class="pill pill-success">Fő névnap</span>@endif
                            </div>
                        @empty
                            <p class="muted">Nincs megadott névnap.</p>
                        @endforelse
                    @endif
                </section>

                <section class="card detail-card">
                    <div class="section-kicker">03 · /name-forms/{name}</div>
                    <h2>Történelmi névalakok</h2>
                    @if (isset($hibak['nevalakok']))
                        <div class="alert alert-error">{{ $hibak['nevalakok'] }}</div>
                    @else
                        @forelse (($nevalakok['forms'] ?? []) as $iras => $alakok)
                            <div class="forms-block">
                                <h3>{{ ['latin' => 'Latin', 'cyrillic' => 'Cirill', 'greek' => 'Görög'][$iras] ?? ucfirst($iras) }}</h3>
                                @forelse ($alakok as $alak)
                                    <span class="form-chip">{{ $alak }}</span>
                                @empty
                                    <span class="muted">Nincs adat</span>
                                @endforelse
                            </div>
                        @empty
                            <p class="muted">Nincsenek történelmi névalakok.</p>
                        @endforelse
                    @endif
                </section>
            </div>
        </div>

        <div class="bottom-actions">
            <a class="btn btn-primary" href="{{ route('names.stats', ['name' => $nev['name'] ?? $name]) }}">Név statisztikáinak megnyitása →</a>
            <a class="btn btn-outline" href="{{ route('names.index') }}">Vissza a névlistához</a>
        </div>
    @endif
@endsection
