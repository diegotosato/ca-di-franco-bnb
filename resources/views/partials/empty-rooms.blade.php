{{-- Stato vuoto dei filtri. Richiede $titolo, $etichetta, $url. Opzionale: $testo --}}
<div class="empty">
    <i class="fa-solid fa-door-closed" aria-hidden="true"></i>
    <h3>{{ $titolo }}</h3>
    @isset($testo)
        <p>{{ $testo }}</p>
    @endisset
    <a class="btn btn-secondary" href="{{ $url }}">{{ $etichetta }}</a>
</div>
