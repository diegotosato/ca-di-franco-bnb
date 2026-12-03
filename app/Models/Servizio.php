<?php

namespace App\Models;

use Database\Factories\ServizioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servizio extends Model
{
    /** @use HasFactory<ServizioFactory> */
    use HasFactory;

    protected $table = 'servizi';

    protected function casts(): array
    {
        return [
            'incluso' => 'boolean',
            'costo_extra' => 'decimal:2',
        ];
    }
}
