{{-- Filtri LATO SERVER: link con query string. Richiede $param, $opzioni [valore => etichetta], $attivo, $ancora, $label. Opzionali: $classe, $titolo --}}
<nav class="{{ $classe ?? 'chips' }}" aria-label="{{ $label }}">
    @isset($titolo)
        <span>{{ $titolo }}</span>
    @endisset
    @foreach ($opzioni as $valore => $etichetta)
        <a class="chip"
            href="{{ request()->fullUrlWithQuery([$param => $valore === 'all' ? null : $valore]) }}#{{ $ancora }}"
            @if ($attivo === (string) $valore) aria-current="true" @endif>{{ $etichetta }}</a>
    @endforeach
</nav>
