<article class="room room--landscape" id="{{ $camera->slug }}">
    <x-photo-slot :src="isset($fotoCamere[$camera->slug]) ? asset('storage/' . $fotoCamere[$camera->slug]) : null" :alt="$camera->nome" :caption="'Foto: ' . $camera->nome" :tone="$tone ?? null" />
    <div class="info">
        <h3>{{ $camera->nome }}</h3>
        <ul class="meta">
            <li><i class="fa-solid fa-user-group" aria-hidden="true"></i>Fino a {{ $camera->capienza_max }} ospiti</li>
            @if ($camera->metri_quadri !== null)
                <li><i class="fa-solid fa-ruler-combined" aria-hidden="true"></i>{{ $camera->metri_quadri }} m²</li>
            @endif
            @if ($camera->adatta_famiglie)
                <li class="tag"><i class="fa-solid fa-users" aria-hidden="true"></i>Adatta a famiglie</li>
            @endif
        </ul>
        <p class="desc">{{ $camera->descrizione }}</p>
        @if ($completa && $camera->caratteristiche)
            <ul class="feat">
                @foreach (array_filter(array_map('trim', explode(',', $camera->caratteristiche))) as $dotazione)
                    <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ $dotazione }}</li>
                @endforeach
            </ul>
        @endif
        <p class="price">{{ number_format((float) $camera->prezzo_notte, 2, ',', '.') }} € <small>/
                notte{{ $completa ? ' · colazione inclusa' : '' }}</small></p>
        @if ($completa)
            <a class="btn btn-primary" href="{{ route('contatti', ['camera' => $camera->slug]) }}">Recapiti per
                disponibilità<span class="sr">: {{ $camera->nome }}</span></a>
        @else
            <a class="link" href="{{ route('camere') }}#{{ $camera->slug }}">Dettagli camera<span class="sr">:
                    {{ $camera->nome }}</span></a>
        @endif
    </div>
</article>
