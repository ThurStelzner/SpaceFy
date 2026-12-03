<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Espaco extends Model
{
    protected $table = 'espaco';

    protected $fillable = [
        'name',
        'capacidade',
        'image',
        'preco',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
        ];
    }
}
