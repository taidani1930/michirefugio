<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adopciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adoptante_id')
                ->constrained('adoptantes')
                ->cascadeOnDelete();
            $table->foreignId('gato_id')
                ->constrained('gatos')
                ->cascadeOnDelete();
            $table->date('fecha_solicitud');
            $table->date('fecha_entrega')->nullable();
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada', 'completada'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adopciones');
    }
};
