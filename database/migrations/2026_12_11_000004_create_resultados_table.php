<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('duelo_id')->unique()->constrained('duelos')->cascadeOnDelete();
            $table->foreignId('ganador_id')->constrained('peleadores')->restrictOnDelete();
            $table->string('tipo_victoria', 20);
            $table->unsignedSmallInteger('duracion_minutos');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};
