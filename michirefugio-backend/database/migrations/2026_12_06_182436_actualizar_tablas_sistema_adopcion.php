¡<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear tabla users si no existe (con rol incluido) o agregar rol si ya existe
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name', 191);
                $table->string('email', 191)->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password', 191);
                $table->enum('rol', ['admin', 'usuario'])->default('usuario');
                $table->rememberToken();
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('users', 'rol')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('rol', ['admin', 'usuario'])->default('usuario')->after('password');
            });
        }

        // 2. Agregar la relación user_id en la tabla de adoptantes
        if (!Schema::hasColumn('adoptantes', 'user_id')) {
            Schema::table('adoptantes', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->unique()->after('id')->constrained('users')->nullOnDelete();
            });
        }

        // 3. Agregar la foto/imagen en la tabla de gatos
        if (!Schema::hasColumn('gatos', 'imagen')) {
            Schema::table('gatos', function (Blueprint $table) {
                $table->string('imagen', 191)->nullable()->after('temperamento');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('adoptantes', 'user_id')) {
            Schema::table('adoptantes', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }

        if (Schema::hasColumn('gatos', 'imagen')) {
            Schema::table('gatos', function (Blueprint $table) {
                $table->dropColumn('imagen');
            });
        }

        Schema::dropIfExists('users');
    }
};
