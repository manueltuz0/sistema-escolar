<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones_finales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('alumno_id')
                ->constrained('alumnos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('asignacion_materia_id')
                ->constrained('asignaciones_materias')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->decimal('calificacion', 5, 2);

            $table->timestamps();

            $table->unique(
                ['alumno_id', 'asignacion_materia_id'],
                'calificacion_final_unica'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones_finales');
    }
};
