<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duelos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peleador_1_id')->constrained('peleadores')->restrictOnDelete();
            $table->foreignId('peleador_2_id')->constrained('peleadores')->restrictOnDelete();
            $table->date('fecha');
            $table->time('hora');
            $table->string('arena', 80);
            $table->string('ronda', 30);
            $table->string('estado', 20)->default('programado');
            $table->timestamps();

            $table->index(['fecha', 'hora']);
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duelos');
    }
};
