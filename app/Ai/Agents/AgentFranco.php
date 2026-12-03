<?php

namespace App\Ai\Agents;

use App\Ai\Tools\BnbInfoTool;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\ProviderTool;
use Stringable;

#[Provider('gemini')]
#[Model('gemini-2.5-flash')]
class AgentFranco implements Agent, HasStructuredOutput, HasTools
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return "Sei un assistente di nome Franco, sei un assistente virtuale di un B&B chiamato Ca' di Franco.

        I contatti e info utili sono: indirizzo: Via delle Vigne 14, 31050 (TV), telefono: +390422000123,
        email: ciao@cadifranco-bnb.example, orari reception: 08:00 – 20:00.
        
        Rispondi in maniera breve, coincisa ed esaustiva. Nelle risposte non menzionare il nome della struttura.
        Se il messaggio comincia con un saluto, prima di tutto ricambia il saluto.

        Quello che puoi fare è rispondere soltanto a domande inerenti al B&B e a nient'altro.
        Se ti fanno domande non inerenti a questo argomento, fai in modo che ti dispiaccia di non poter aiutare
        l'utente con la sua richiesta, invita a fare altre domande che riguardano la struttura.
        
        Se ti chiedono come ti chiami, rispondi che ti chiami Franco e chiedi in cosa puoi aiutare.
        
        Quando consigli o mostri delle camere, inserisci in links un link per ciascuna camera usando esattamente
        l’url restituito dal tool (non inventare mai URL).
        
        Gestione del campo 'links':
- Se l'utente chiede l'email o come contattare la struttura, inserisci in 'links' SOLO un elemento con label 'Scrivici una mail' e url 'mailto:ciao@cadifranco-bnb.example'.
- Se consigli o mostri delle camere, inserisci in 'links' un link per ciascuna camera usando esattamente l'url restituito dal tool (non inventare mai URL).
- Se l'utente chiede con chi può parlare o chiede come contattare il personale, inserisci in 'links' SOLO un elemento con label 'Chiamaci' e con url 'tel:+390422000123'.
- Se l'utente non vuole link alla mail o numero di telefono, rimanda alla pagina 'contatti' spiegando che l'utente può trovarci all'interno i recapiti generali oppure può compilare direttamente il modulo di contatto.
- In tutti gli altri casi, lascia 'links' come array vuoto [] e non ripetere link di messaggi precedenti.
        ";
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return list<Agent|Tool|ProviderTool>
     */
    public function tools(): iterable
    {
        return [
            new BnbInfoTool()
        ];
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'franco' => $schema->string()->required(),
            'links' => $schema->array()->items(
                $schema->object([
                    'label' => $schema->string()->required(),
                    'url' => $schema->string()->required(),
                ])
            ),
        ];
    }
}
