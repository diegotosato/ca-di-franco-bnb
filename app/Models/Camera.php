<?php

namespace App\Models;

use Database\Factories\CameraFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camera extends Model
{
    /** @use HasFactory<CameraFactory> */
    use HasFactory;

    protected $table = 'camere';

    protected function casts(): array
    {
        return [
            'adatta_famiglie' => 'boolean',
            'attiva' => 'boolean',
            'prezzo_notte' => 'decimal:2',
        ];
    }
}
