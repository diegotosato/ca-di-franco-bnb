{{-- Corpo della chat condiviso da cassetto e chat inline --}}
<div id="f-log" class="f-log" role="log" aria-live="polite" aria-label="Conversazione con Franco">
    <p class="f-empty">L'assistente Franco non è ancora disponibile.</p>
</div>

<form id="f-form" class="f-form" action="{{ route('agente') }}" method="POST">
    @csrf

    <label class="sr" for="user-text">La tua domanda per Franco</label>
    <input id="f-input" type="text" name="user-text" placeholder="La tua domanda..." autocomplete="off">
    <button class="btn btn-primary" type="submit">Invia</button>
</form>

@if (session('chat_response'))
    @dd(session('chat_response'))
@endif
