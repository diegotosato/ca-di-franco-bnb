<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use App\Models\Servizio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomePageController
{
    private const FOTO_CAMERE = [
        'camera-del-granaio' => 'images/bnb_granary_room.webp',
        'stanza-del-cortile' => 'images/bnb_courtyard_room.webp',
        'camera-della-vite' => 'images/bnb_lives_room.webp',
    ];

    public function homepage(Request $request): View
    {
        return view('homepage', $this->camereFiltrate($request));
    }

    public function rooms(Request $request): View
    {
        return view('camere', [
            ...$this->camereFiltrate($request),
            'servizi' => Servizio::query()->orderBy('id')->get(),
        ]);
    }

    private function camereFiltrate(Request $request): array
    {
        $filtri = $request->validate([
            'ospiti' => ['nullable', 'string', Rule::in(['all', '2', '3-4', '5plus'])],
            'caratteristica' => ['nullable', 'string', Rule::in(['all', 'famiglie', 'esterno'])],
        ]);

        $ospiti = $filtri['ospiti'] ?? 'all';
        $caratteristica = $filtri['caratteristica'] ?? 'all';

        $capienzaMinima = match ($ospiti) {
            '2' => 2,
            '3-4' => 3,
            '5plus' => 5,
            default => null,
        };

        $camere = Camera::query()
            ->where('attiva', true)
            ->when($capienzaMinima !== null, fn (Builder $query) => $query->where('capienza_max', '>=', $capienzaMinima))
            ->when($caratteristica === 'famiglie', fn (Builder $query) => $query->where('adatta_famiglie', true))
            ->when($caratteristica === 'esterno', function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->whereRaw('LOWER(caratteristiche) LIKE ?', ['%balcon%'])
                        ->orWhereRaw('LOWER(caratteristiche) LIKE ?', ['%giardino%']);
                });
            })
            ->orderBy('id')
            ->get();

        return [
            'camere' => $camere,
            'ospiti' => $ospiti,
            'caratteristica' => $caratteristica,
            'fotoCamere' => self::FOTO_CAMERE,
        ];
    }
}
