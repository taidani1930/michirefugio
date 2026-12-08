<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gatos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80);
            $table->string('color_pelaje', 60);
            $table->unsignedSmallInteger('edad_meses');
            $table->enum('temperamento', ['tranquilo', 'jugueton', 'timido', 'carinoso', 'independiente']);
            $table->boolean('esterilizado')->default(false);
            $table->boolean('vacunas_al_dia')->default(false);
            $table->enum('estado', ['disponible', 'en_proceso', 'adoptado'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gatos');
    }
};
