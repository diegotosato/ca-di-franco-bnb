{{-- Cassetto flottante di Franco (non usato in Contatti, che ha la chat inline). Comportamento: public/js/franco.js --}}
<button class="btn btn-primary fab" type="button" data-franco-open aria-label="Chiedi a Franco"><i
        class="fa-solid fa-comments" aria-hidden="true"></i>Chiedi a Franco</button>
<aside id="franco" class="franco" role="dialog" aria-labelledby="f-title" aria-modal="false" hidden>
    <div class="f-head"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i>
        <div class="grow">
            <h2 id="f-title">Franco · Assistente del B&amp;B</h2>
            <p>Assistente in preparazione</p>
        </div>
        <button id="f-close" class="icon-btn" type="button" aria-label="Chiudi la chat con Franco"><i
                class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    @include('partials.franco-chat-body')
</aside>
