<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones_recuperacion', function (Blueprint $table) {
            $table->id();

            $table->foreignId('alumno_id')
                ->constrained('alumnos')
                ->restrictOnDelete();

            $table->foreignId('ciclo_escolar_id')
                ->constrained('ciclos_escolares')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['alumno_id', 'ciclo_escolar_id'],
                'inscripcion_alumno_periodo_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones_recuperacion');
    }
};
