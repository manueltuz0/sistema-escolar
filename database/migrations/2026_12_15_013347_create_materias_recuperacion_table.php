<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materias_recuperacion', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inscripcion_recuperacion_id')
                ->constrained('inscripciones_recuperacion')
                ->cascadeOnDelete();

            $table->foreignId('asignacion_materia_id')
                ->constrained('asignaciones_materias')
                ->restrictOnDelete();

            // Primera oportunidad: Recuperación
            $table->date('fecha_recuperacion')->nullable();
            $table->decimal('calificacion_recuperacion', 5, 2)->nullable();

            // Segunda oportunidad: Ordinario
            $table->date('fecha_ordinario')->nullable();
            $table->decimal('calificacion_ordinario', 5, 2)->nullable();

            $table->enum('estado', [
                'pendiente',
                'aprobada_recuperacion',
                'pendiente_ordinario',
                'aprobada_ordinario',
                'reprobada'
            ])->default('pendiente');

            $table->timestamps();

            $table->unique(
                ['inscripcion_recuperacion_id', 'asignacion_materia_id'],
                'inscripcion_asignacion_recuperacion_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias_recuperacion');
    }
};
