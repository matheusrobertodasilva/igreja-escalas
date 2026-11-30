<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obreiro extends Model
{
    use HasFactory;

    // protected $table = 'escalas';

     protected $fillable = [
        'nome',
        'data_nascimento',
        'cargo_eclesiastico',
    ];

    protected $casts = [
         'data_nascimento' => 'date',
    ];
}
