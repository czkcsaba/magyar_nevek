
@if ($hiba)
    <div class="alert danger list-alert">{{ $hiba }}</div>
@endif

<div class="table-heading">
    <h2>Találatok</h2>
    @if (is_array($elemek))
        <span>{{ count($elemek) }} név · {{ $oldal }}. oldal</span>
    @endif
</div>

@if (is_array($elemek))
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Név</th>
                    <th>Nem</th>
                    <th>Anyakönyvezhető</th>
                    <th class="actions">Művelet</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($elemek as $elem)
                    @php
                        $nev = is_array($elem) ? ($elem['name'] ?? '') : $elem;
                        $nem = is_array($elem) ? ($elem['sex'] ?? null) : null;
                        $anyakonyvezheto = is_array($elem) ? ($elem['certificate'] ?? null) : null;
                    @endphp
                    @if (is_string($nev) && $nev !== '')
                        <tr>
                            <td class="name-cell">{{ $nev }}</td>
                            <td>{{ ['1' => 'Férfi', '2' => 'Női', '3' => 'Uniszex'][(string)$nem] ?? '—' }}</td>
                            <td>
                                @if ($anyakonyvezheto === null)
                                    —
                                @else
                                    {{ $anyakonyvezheto ? 'Igen' : 'Nem' }}
                                @endif
                            </td>
                            <td class="actions">
                                <a class="btn small" href="{{ route('names.detail', ['name' => $nev]) }}">Megnyitás</a>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr><td colspan="4" class="empty">Nincs találat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (count($elemek) > 0)
        <div class="pagination">
            @if ($oldal > 1)
                <a href="{{ request()->fullUrlWithQuery(['page' => $oldal - 1]) }}">← Előző</a>
            @endif
            <span class="current-page">{{ $oldal }}. oldal</span>
            @if ($vanKovetkezo)
                <a href="{{ request()->fullUrlWithQuery(['page' => $oldal + 1]) }}">Következő →</a>
            @endif
        </div>
    @endif
@endif
