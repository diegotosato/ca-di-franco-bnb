@extends('layouts.app')

@section('title', "Camere e servizi · Ca' di Franco")
@section('description',
    "Le tre camere di Ca' di Franco e i servizi inclusi: colazione, parcheggio, Wi-Fi, deposito
    bici, piccoli animali, check-in flessibile.")

    @push('styles')
        @vite(['resources/css/pages/camere.css', 'resources/css/components/rooms.css'])
    @endpush
    @push('scripts')
        @vite('resources/js/pages/camere.js')
    @endpush

@section('content')
    <section class="page-head wrap" aria-labelledby="h1">
        <h1 id="h1"><span class="line"><span>Camere e servizi</span></span> <span class="line"><span>di
                    casa</span></span></h1>
        <p>Spazi intimi, materassi comodi, colazione inclusa e servizi chiari fin dall'inizio.</p>
        <x-photo-slot class="banner" tone="sage" :src="asset('storage/images/bnb_internal_courtyard.webp')" alt="Corte interna del B&B" />

        <div class="filters" id="filtri">
            @include('partials.filter-chips', [
                'param' => 'ospiti',
                'attivo' => $ospiti,
                'ancora' => 'filtri',
                'label' => 'Filtra per ospiti',
                'classe' => 'fgroup',
                'titolo' => 'Ospiti',
                'opzioni' => ['all' => 'Tutti', '2' => '2 ospiti', '3-4' => '3–4 ospiti'],
            ])
            @include('partials.filter-chips', [
                'param' => 'caratteristica',
                'attivo' => $caratteristica,
                'ancora' => 'filtri',
                'label' => 'Filtra per caratteristiche',
                'classe' => 'fgroup',
                'titolo' => 'Caratteristiche',
                'opzioni' => [
                    'all' => 'Tutti',
                    'famiglie' => 'Adatto a famiglie',
                    'esterno' => 'Balcone / Giardino',
                ],
            ])
        </div>

        @if ($camere->isEmpty())
            @include('partials.empty-rooms', [
                'titolo' => 'Non ci sono camere con questa combinazione di filtri.',
                'etichetta' => 'Mostra tutte le camere',
                'url' => route('camere') . '#filtri',
            ])
        @else
            <div class="rooms">
                @foreach ($camere as $camera)
                    @include('partials.room-card', [
                        'camera' => $camera,
                        'completa' => true,
                        'tone' => [null, 'sage', 'cotto'][$loop->index % 3],
                    ])
                @endforeach
            </div>
        @endif
    </section>

    <section class="services" id="servizi" aria-labelledby="svc-h">
        <div class="wrap">
            <h2 id="svc-h">Servizi del B&amp;B</h2>
            <p class="intro">Quello che trovi in ogni soggiorno, e quello che si aggiunge su richiesta.</p>
            <ul class="svc">
                @foreach ($servizi as $servizio)
                    <li><i class="fa-solid {{ $servizio->icona ?: 'fa-check' }}" aria-hidden="true"></i>
                        <h3>{{ $servizio->nome }}</h3>
                        <p>{{ $servizio->descrizione }}</p>
                        <p class="st"><b>{{ $servizio->incluso ? 'Incluso' : 'Non incluso' }}</b>
                            @if (!$servizio->incluso && $servizio->costo_extra !== null && (float) $servizio->costo_extra > 0)
                                , +{{ number_format((float) $servizio->costo_extra, 2, ',', '.') }} €
                            @endif
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
