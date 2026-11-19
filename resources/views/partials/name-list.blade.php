@if ($hiba)
    <div class="alert alert-error">{{ $hiba }}</div>
@endif

@if (is_array($elemek))
    <div class="result-heading">
        <div>
            <h2>Találatok</h2>
            <p>Az elemekre kattintva megnyílik a teljes névadatlap.</p>
        </div>
        <span class="page-count">{{ $oldal }}. oldal · {{ count($elemek) }} találat ezen az oldalon</span>
    </div>

    @forelse ($elemek as $elem)
        @php
            $nev = is_array($elem) ? ($elem['name'] ?? '') : (is_string($elem) ? $elem : '');
            $nem = is_array($elem) ? ($elem['sex'] ?? null) : null;
        @endphp
        @if ($nev !== '')
            <a class="name-item" href="{{ route('names.detail', ['name' => $nev]) }}">
                <span class="name-icon">{{ mb_strtoupper(mb_substr($nev, 0, 1)) }}</span>
                <span class="name-item-main">
                    <strong>{{ $nev }}</strong>
                    <small>
                        @if ($nem == 1) Férfinév
                        @elseif ($nem == 2) Női név
                        @elseif ($nem == 3) Uniszex név
                        @else Név részletei
                        @endif
                    </small>
                </span>
                @if (is_array($elem) && array_key_exists('certificate', $elem))
                    <span class="pill {{ $elem['certificate'] ? 'pill-success' : 'pill-muted' }}">
                        {{ $elem['certificate'] ? 'Anyakönyvezhető' : 'Nem anyakönyvezhető' }}
                    </span>
                @endif
                <span class="item-arrow">→</span>
            </a>
        @endif
    @empty
        <div class="empty-state">Nem érkezett találat ezekkel a feltételekkel.</div>
    @endforelse

    @if (count($elemek) > 0)
        <div class="pagination">
            @if ($oldal > 1)
                <a class="btn btn-outline" href="{{ request()->fullUrlWithQuery(['page' => $oldal - 1]) }}">← Előző oldal</a>
            @else
                <span class="btn btn-disabled">← Előző oldal</span>
            @endif
            <span class="current-page">{{ $oldal }}. oldal</span>
            @if ($vanKovetkezo)
                <a class="btn btn-primary" href="{{ request()->fullUrlWithQuery(['page' => $oldal + 1]) }}">Következő oldal →</a>
            @else
                <span class="btn btn-disabled">Következő oldal →</span>
            @endif
        </div>
    @endif
@endif
