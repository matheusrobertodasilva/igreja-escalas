<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('escalas', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->enum('dia_semana', ['Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado', 'Domingo']);
            $table->string('estacionamento_1');
            $table->string('estacionamento_2');
            $table->string('portaria_1');
            $table->string('portaria_2');
            $table->string('blindex');
            $table->string('ala_esquerda_1');
            $table->string('ala_esquerda_4');
            $table->string('ala_direita_1');
            $table->string('ala_direita_4');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escalas');
    }
};
