@extends('layouts.app')

@section('title', "Ca' di Franco · B&B di campagna")
@section('description',
    "Ca' di Franco: piccolo Bed & Breakfast di campagna con colazione fatta in casa, camere
    curate e consigli sinceri.")

    @push('styles')
        @vite(['resources/css/pages/homepage.css', 'resources/css/components/rooms.css'])
    @endpush
    @push('scripts')
        @vite('resources/js/pages/homepage.js')
    @endpush

@section('content')
    {{-- Dal controller: $camere (già filtrate lato server) e $ospiti ('all' | '2' | '3-4' | '5plus') --}}

    <section class="hero" aria-labelledby="h1">
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">B&amp;B di campagna · Accoglienza autentica</p>
                <h1 id="h1"><span class="line"><span>Un risveglio lento tra luce,</span></span> <span
                        class="line"><span>colazioni fatte in casa</span></span> <span class="line"><span>e silenzio
                            vero.</span></span></h1>
                <p class="lead">Ca' di Franco è il nostro piccolo Bed &amp; Breakfast pensato per chi cerca riposo, camere
                    curate nei dettagli e consigli sinceri su cosa vivere nei dintorni.</p>
                <div class="cta">
                    <a class="btn btn-primary" href="{{ route('camere') }}">Scopri le camere</a>
                </div>
            </div>
            <div class="hero-visual">
                <x-photo-slot class="hero-frame" loading="eager" :src="asset('storage/images/bnb_facade.webp')" alt="Facciata e giardino del B&B">
                    <span class="shutter shutter--l" aria-hidden="true"></span><span class="shutter shutter--r"
                        aria-hidden="true"></span>
                </x-photo-slot>
                <x-photo-slot class="hero-detail" tone="cotto" :src="asset('storage/images/bnb_breakfast_detail.webp')" alt="Tavola della colazione" />
            </div>
        </div>
        <span class="cue" aria-hidden="true"></span>
    </section>

    @php
        $momenti = [
            [
                'fa-mug-hot',
                'Mattina',
                null,
                'Colazione del mattino',
                'Torte appena sfornate, pane croccante, confetture locali, frutta di stagione e caffetteria preparata al momento (07:30–10:00).',
                'images/bnb_breakfast.webp',
                'Tavola della colazione',
            ],
            [
                'fa-sun',
                'Giorno',
                'sage',
                'Consigli senza filtri',
                "Ti indichiamo trattorie dove andiamo davvero noi, passeggiate all'ombra e itinerari in bici senza stress.",
                'images/bnb_path_between_the_rows.webp',
                'Sentiero tra i filari',
            ],
            [
                'fa-moon',
                'Sera',
                'cotto',
                'Ritmi liberi',
                'Check-in flessibile su accordo, parcheggio privato gratuito e spazi pensati per leggere o staccare del tutto.',
                'images/bnb_reading_corner.webp',
                'Angolo lettura in giardino',
            ],
        ];
    @endphp
    <section class="story" aria-labelledby="story-h">
        <div class="light light--morning" aria-hidden="true"></div>
        <div class="light light--dusk" aria-hidden="true"></div>
        <div class="wrap">
            <h2 id="story-h">Poche camere, molta cura</h2>
            <div class="rail" aria-hidden="true"><span class="rail-fill"></span></div>
            <div class="beats">
                @foreach ($momenti as [$icona, $quando, $tone, $titoloMomento, $testoMomento, $foto, $alt])
                    <article class="beat">
                        <x-photo-slot :tone="$tone" :src="asset('storage/' . $foto)" :alt="$alt" />
                        <div class="beat-text">
                            <p class="when"><i class="fa-solid {{ $icona }}"
                                    aria-hidden="true"></i>{{ $quando }}</p>
                            <h3>{{ $titoloMomento }}</h3>
                            <p>{{ $testoMomento }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="rooms-sec" id="camere" aria-labelledby="rooms-h">
        <div class="wrap">
            <div class="sec-head">
                <div>
                    <h2 id="rooms-h">Le nostre camere</h2>
                    <p>Ogni stanza ha il suo carattere, luce naturale e tutto l'essenziale per dormire bene.</p>
                </div>
                @include('partials.filter-chips', [
                    'param' => 'ospiti',
                    'attivo' => $ospiti,
                    'ancora' => 'camere',
                    'label' => 'Filtra le camere per numero di ospiti',
                    'opzioni' => [
                        'all' => 'Tutti',
                        '2' => '2 ospiti',
                        '3-4' => '3–4 ospiti',
                        '5plus' => '5+ ospiti',
                    ],
                ])
            </div>
            @if ($camere->isEmpty())
                @include('partials.empty-rooms', [
                    'titolo' => 'Nessuna camera corrisponde a questo filtro',
                    'testo' => 'Prova ad allargare il numero di ospiti.',
                    'etichetta' => 'Reimposta filtri',
                    'url' => route('home') . '#camere',
                ])
            @else
                <div class="rooms">
                    @foreach ($camere as $camera)
                        @include('partials.room-card', [
                            'camera' => $camera,
                            'completa' => false,
                            'tone' => [null, 'sage', 'cotto'][$loop->index % 3],
                        ])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="franco-sec" aria-labelledby="fr-h">
        <div class="wrap franco-grid">
            <div>
                <h2 id="fr-h">Hai una domanda al volo? Chiedi a Franco</h2>
                <p class="sub">Chiedi a Franco informazioni sulle camere e sui servizi.</p>
                <button class="btn btn-secondary" type="button" data-franco-open>Chiedi a Franco</button>
            </div>
            <div class="notebook" aria-hidden="true">{{-- esempio decorativo di conversazione --}}
                <p class="msg msg--you">A che ora è la colazione?</p>
                <p class="msg msg--franco msg--typing">Franco sta scrivendo<span class="dots"><i></i><i></i><i></i></span>
                </p>
                <p class="msg msg--franco">Dalle 07:30 alle 10:00: torte appena sfornate, pane croccante e caffè fatto
                    al momento.</p>
            </div>
        </div>
    </section>
@endsection
