@extends('layouts.app')

@section('title', "Contatti e assistente Franco · Ca' di Franco")
@section('description', "Contatti e assistente di Ca' di Franco.")

@push('styles')
    @vite('resources/css/pages/contatti.css')
@endpush
@push('scripts')
    @vite('resources/js/pages/contatti.js')
@endpush

@section('content')
    <section class="page-head wrap" aria-labelledby="h1">
        <h1 id="h1">
            <span class="line">Contatti</span>
        </h1>
    </section>

    <div class="wrap contact-grid">
        <div class="side">

            <section class="req" aria-labelledby="req-h">

                <h2 id="req-h">Scrivici una richiesta</h2>

                <p>Lasciaci un messaggio diretto con la tua richiesta</p>

                <form id="req-form" action="{{ route('email') }}" method="POST">
                    @csrf

                    @if (session('success'))
                        <div class="email-send-success">
                            Email inviata con successo! Ti risponderemo quanto prima
                        </div>
                    @endif

                    <fieldset>
                        <div id="req-msg" tabindex="-1"></div>

                        <div class="field">
                            <label for="nome">Nome e cognome</label>
                            <input id="nome" name="nome" type="text" required aria-required="true">
                        </div>

                        <div class="field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" required aria-required="true">
                        </div>

                        <div class="field">
                            <label for="data_arrivo">Data arrivo prevista</label>
                            <input id="data_arrivo" name="data_arrivo" type="date" aria-describedby="d-hint">
                            <span id="d-hint" class="hint">Facoltativa: ci aiuta a verificare la disponibilità.</span>
                        </div>

                        <div class="field">
                            <label for="messaggio">Messaggio</label>
                            <textarea id="messaggio" name="messaggio" aria-required="true"></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Invia richiesta</button>
                    </fieldset>
                </form>
            </section>

        </div>
        <section class="rec" aria-labelledby="rec-h">
            <h2 id="rec-h">Recapiti</h2>
            <ul>
                <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Via delle Vigne 14, 31050
                        (TV)</span></li>
                <li><i class="fa-solid fa-phone" aria-hidden="true"></i><a href="tel:+390422000123">+39 0422 000 123</a>
                </li>
                <li><i class="fa-solid fa-envelope" aria-hidden="true"></i><a
                        href="mailto:ciao@cadifranco-bnb.example">ciao@cadifranco-bnb.example</a></li>
                <li><i class="fa-solid fa-clock" aria-hidden="true"></i><span>Reception: 08:00 – 20:00</span></li>
            </ul>
        </section>
    </div>
@endsection
