<?php

use Livewire\Component;
use Laravel\Ai\Messages\Message;
use App\Ai\Agents\AgentFranco;

new class extends Component {
    public string $user_message = '';
    public bool $isOpen = false;

    public function submit_form()
    {
        $validated = $this->validate(
            [
                'user_message' => 'required|string|max:1000',
            ],
            [
                'user_message.required' => 'Fai una domanda a Franco!',
            ],
        );

        $currentPrompt = $this->user_message;
        $this->user_message = '';

        // 1. Recupera lo storico dalla sessione
        // Cerca la chiave 'chat_messages' nella sessione dell'utente.
        // Se non esiste ancora (es. al primo messaggio), restituisce un array vuoto [] come fallback
        // per evitare che $messages sia null e mandi in errore il successivo array_map()
        $messages = session()->get('chat_messages', []);

        // 2. Mappa lo storico in oggetti Message per Laravel AI
        /*
         * Trasforma lo storico dei messaggi recuperato dalla sessione ($messages) in un array
         * di oggetti Message compatibili con Laravel AI ($previousMessages).
         *
         * - array_map() cicla ogni singolo elemento ($item) dell'array $messages.
         * - Per ogni elemento estrae i valori delle chiavi 'role' e 'content' (scartando eventuali dati extra
         *   come 'links' che servono solo a Blade) e li passa come argomenti al costruttore di Message.
         * - Restituisce il nuovo array pronto per essere passato all'agente tramite ->withMessages().
         */
        $previousMessages = array_map(fn(array $item) => new Message($item['role'], $item['content']), $messages);

        // 3. Interroga AgentFranco passando lo storico
        $agent = new AgentFranco();
        $response = $agent->withMessages($previousMessages)->prompt($currentPrompt);

        // 4. Aggiunge il nuovo scambio all'array
        $messages[] = [
            'role' => 'user',
            'content' => (string) $currentPrompt,
        ];

        $messages[] = [
            'role' => 'assistant',
            'content' => (string) ($response['franco'] ?? ''),
            'links' => is_array($response['links'] ?? null) ? $response['links'] : [],
        ];

        // 5. Salva in sessione mantenendo solo gli ultimi 20 messaggi per non appesantirla
        session()->put('chat_messages', array_slice($messages, -20));
    }

    #[On('open_franco')]
    public function open(): void
    {
        $this->isOpen = true;
    }

    public function close()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        $messages = session()->get('chat_messages', []);

        return $this->view(['messages' => $messages]);
    }
};
?>

<div>
    <button id="btn-large-view" class="btn btn-primary fab" type="button" aria-label="Chiedi a Franco" wire:click="open">
        <i class="fa-solid fa-comments" aria-hidden="true"></i>
        Chiedi a Franco
    </button>

    <button id="btn-mobile-view" class="btn btn-primary fab" type="button" aria-label="Chiedi a Franco" wire:click="open">
        <i class="fa-solid fa-comments" aria-hidden="true"></i>
    </button>

    <aside id="franco" @class(['franco', 'is-open' => $isOpen]) role="dialog" aria-labelledby="f-title" aria-modal="false"
        @if (!$isOpen) hidden @endif>

        <div class="f-head">
            <i class="fa-solid fa-mug-hot" aria-hidden="true"></i>

            <div class="grow">
                <h2 id="f-title">Franco · Assistente del B&amp;B</h2>
                <p>Informazioni su camere e servizi</p>
            </div>

            <button id="f-close" class="icon-btn" type="button" aria-label="Chiudi la chat con Franco"
                wire:click="close">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div id="f-log" class="f-log" role="log" aria-live="polite" aria-label="Conversazione con Franco">
            @foreach ($messages as $msg)
                <div wire:key="chat-msg-{{ $loop->index }}" @class([
                    'msg',
                    'msg--you' => $msg['role'] === 'user',
                    'msg--franco' => $msg['role'] === 'assistant',
                ])>
                    <p>{{ $msg['content'] }}</p>

                    @if (!empty($msg['links']) && is_array($msg['links']))
                        <div class="msg__actions">
                            @foreach ($msg['links'] as $link)
                                @php
                                    $url = $link['url'] ?? '';
                                    $isSafe =
                                        str_starts_with($url, 'mailto:') ||
                                        str_starts_with($url, 'https://') ||
                                        str_starts_with($url, 'http://') ||
                                        str_starts_with($url, 'tel:') ||
                                        str_starts_with($url, '/');
                                @endphp

                                @if ($isSafe && !empty($link['label']))
                                    <a href="{{ $url }}" class="chat-link">
                                        {{ $link['label'] }}
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <form id="f-form" class="f-form" wire:submit="submit_form">
            <div class="input-chat">
                <label class="sr" for="f-input">La tua domanda per Franco</label>
                <input id="f-input" type="text" placeholder="La tua domanda..." wire:model="user_message">

                <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">Invia</button>
            </div>

            @error('user_message')
                <small class="error-message">
                    {{ $message }}
                </small>
            @enderror
        </form>
    </aside>
</div>
