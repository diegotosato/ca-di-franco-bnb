<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Schema as FacadesSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class BnbInfoTool implements Tool
{
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Recupera informazioni aggiornate dal database del B&B
        (es. camere disponibili, prezzi, orari check-in/colazione e servizi).
        Usala quando la risposta dipende dai dati salvati nel database.';
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'topic' => $schema->string()
                ->enum(['rooms', 'services'])
                ->required(),
            'guests' => $schema->integer()->min(1),
        ];
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $topic = $request['topic'];
        $guests = $request['guests'] ?? null;

        // Esempio concreto: adatta i modelli/colonne alle tabelle del tuo progetto
        if ($topic === 'rooms' && FacadesSchema::hasTable('camere')) {
            $query = \App\Models\Camera::query()->where('attiva', true);

            if ($guests) {
                $query->where('capienza_max', '>=', $guests);
            }

            $rooms = $query->get(['id', 'nome', 'slug', 'descrizione', 'capienza_max', 'prezzo_notte', 'caratteristiche', 'adatta_famiglie'])
                ->map(function ($camera) {
                    return [
                        'nome' => $camera->nome,
                        'capienza_max' => $camera->capienza_max,
                        'prezzo_notte' => $camera->prezzo_notte,
                        'descrizione' => $camera->descrizione,
                        'url' => url('/camere') . '#' . $camera->slug,
                    ];
                });

            if ($rooms->isEmpty()) {
                return 'Nessuna camera trovata con i criteri richiesti.';
            }

            return $rooms->toJson(JSON_UNESCAPED_UNICODE);
        }

        if ($topic === 'services' && FacadesSchema::hasTable('servizi')) {
            return \App\Models\Servizio::query()
                ->get(['nome', 'descrizione', 'incluso'])
                ->toJson(JSON_UNESCAPED_UNICODE);
        }

        return 'Informazione non trovata nelle tabelle disponibili del B&B.';
    }
}
