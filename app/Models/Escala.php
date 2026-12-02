<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Escala extends Model
{
    use HasFactory;

    protected $table = 'escalas';

     protected $fillable = [
        'data',
        'dia_semana',
        'estacionamento_1',
        'estacionamento_2',
        'portaria_1',
        'portaria_2',
        'blindex',
        'ala_esquerda_1',
        'ala_esquerda_4',
        'ala_direita_1',
        'ala_direita_4',
    ];

    protected $casts = [
         'data' => 'date:d-m-Y',
    ];
}
