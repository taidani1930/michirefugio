<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluaciones_hogar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adoptante_id')
                ->unique()
                ->constrained('adoptantes')
                ->cascadeOnDelete();
            $table->enum('tipo_vivienda', ['casa', 'departamento', 'otro']);
            $table->boolean('tiene_mallas_proteccion')->default(false);
            $table->boolean('tiene_otras_mascotas')->default(false);
            $table->unsignedTinyInteger('horas_solo_al_dia');
            $table->boolean('aprobado')->default(false);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluaciones_hogar');
    }
};
