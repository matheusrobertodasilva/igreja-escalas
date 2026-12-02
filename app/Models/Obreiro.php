<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Obreiro extends Model
{
    use HasFactory;

    protected $table = 'obreiros';

     protected $fillable = [
        'nome',
        'data_nascimento',
        'cargo_eclesiastico',
    ];

    protected $casts = [
         'data_nascimento' => 'date:d-m-Y',
    ];
}
