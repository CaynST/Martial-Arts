<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peleadores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80);
            $table->string('alias', 80);
            $table->string('universo', 80);
            $table->string('raza', 60);
            $table->unsignedSmallInteger('edad');
            $table->string('categoria', 40);
            $table->string('nivel', 20)->default('basico');
            $table->string('estado', 20)->default('activo');
            $table->timestamps();

            $table->index(['estado', 'categoria']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peleadores');
    }
};
